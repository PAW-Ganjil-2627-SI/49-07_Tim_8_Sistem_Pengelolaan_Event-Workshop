<?php

namespace App\Http\Controllers;

use App\Http\Resources\ApiResource;
use App\Http\Resources\EventResource;
use App\Models\Attendee;
use App\Models\Event;
use App\Models\EventRegistration;
use App\Models\EventSpeaker;
use App\Models\EventSyllabus;
use App\Models\Speaker;
use App\Models\TicketBenefit;
use App\Models\TicketTier;
use App\Rules\AccessibleRecord;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

/**
 * ApiController
 * Controller Pusat untuk melayani RESTful API seluruh model (Event, Speaker, Attendee, Ticket, dll)
 * Sesuai panduan Tugas Tahap 1:
 * 1. GET semua data
 * 2. GET detail (by ID)
 * 3. POST (tambah data)
 * 4. PUT (update data)
 * 5. DELETE (hapus data)
 */
class ApiController extends Controller
{
    // =========================================================================
    // 1. EVENT ENDPOINTS (Model Utama Pengujian Postman Tahap 1)
    // =========================================================================

    /**
     * 1. GET Semua Data Event
     * URL: GET /api/events
     */
    public function index(Request $request)
    {
        $query = Event::with(['syllabuses', 'ticketTiers', 'speakers']);

        if ($request->has('category') && !empty($request->category)) {
            $query->where('category', $request->category);
        }

        if ($request->has('status') && !empty($request->status)) {
            $query->where('status', $request->status);
        }

        if ($request->has('page')) {
            $events = $query->paginate($request->input('per_page', 10));
        } else {
            $events = $query->latest()->get();
        }

        return new EventResource(true, 'List Data Event Berhasil Diambil', $events);
    }

    /**
     * 2. GET Detail Data Event (by ID)
     * URL: GET /api/events/{id}
     */
    public function show($id)
    {
        $event = Event::with([
            'syllabuses',
            'ticketTiers.ticketBenefits',
            'registrations.attendee',
            'registrations.ticketTier',
            'speakers'
        ])->find($id);

        if (!$event) {
            return response()->json([
                'success' => false,
                'message' => "Data Event dengan ID {$id} tidak ditemukan!",
                'data'    => null,
            ], 404);
        }

        return new EventResource(true, 'Detail Data Event Berhasil Ditemukan', $event);
    }

    /**
     * 3. POST Tambah Data Event Baru
     * URL: POST /api/events
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'event_code'       => ['required', 'string', 'max:20', 'unique:events,event_code'],
            'title'            => ['required', 'string', 'max:255'],
            'category'         => ['required', Rule::in(['Teknologi', 'Bisnis'])],
            'description'      => ['required', 'string'],
            'session_duration' => ['required', 'integer', 'min:1', 'max:65535'],
            'total_sessions'   => ['required', 'integer', 'min:1', 'max:255'],
            'status'           => ['nullable', Rule::in(['Draft', 'Published', 'Archived'])],
        ] + $this->ownerRules(), [
            'event_code.required'       => 'Kode event wajib diisi.',
            'event_code.unique'         => 'Kode event sudah digunakan.',
            'title.required'            => 'Judul event wajib diisi.',
            'category.required'         => 'Kategori event wajib diisi (Teknologi / Bisnis).',
            'description.required'      => 'Deskripsi event wajib diisi.',
            'session_duration.required' => 'Durasi sesi wajib diisi (menit).',
            'total_sessions.required'   => 'Total sesi wajib diisi.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal!',
                'errors'  => $validator->errors(),
            ], 422);
        }

        $data = $validator->validated();
        if (!isset($data['status'])) {
            $data['status'] = 'Draft';
        }

        $event = Event::create($data);

        return (new EventResource(true, 'Data Event Berhasil Ditambahkan!', $event))
            ->response()
            ->setStatusCode(201);
    }

    /**
     * 4. PUT Update Data Event
     * URL: PUT /api/events/{id}
     */
    public function update(Request $request, $id)
    {
        $event = Event::find($id);

        if (!$event) {
            return response()->json([
                'success' => false,
                'message' => "Data Event dengan ID {$id} tidak ditemukan!",
                'data'    => null,
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'event_code'       => ['sometimes', 'required', 'string', 'max:20', Rule::unique('events', 'event_code')->ignore($event->id)],
            'title'            => ['sometimes', 'required', 'string', 'max:255'],
            'category'         => ['sometimes', 'required', Rule::in(['Teknologi', 'Bisnis'])],
            'description'      => ['sometimes', 'required', 'string'],
            'session_duration' => ['sometimes', 'required', 'integer', 'min:1', 'max:65535'],
            'total_sessions'   => ['sometimes', 'required', 'integer', 'min:1', 'max:255'],
            'status'           => ['sometimes', 'required', Rule::in(['Draft', 'Published', 'Archived'])],
        ] + $this->ownerRules());

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal!',
                'errors'  => $validator->errors(),
            ], 422);
        }

        $event->update($validator->validated());

        return new EventResource(true, 'Data Event Berhasil Diperbarui!', $event->fresh()->load(['syllabuses', 'ticketTiers', 'speakers']));
    }

    /**
     * 5. DELETE Hapus Data Event (Hard Delete)
     * URL: DELETE /api/events/{id}
     */
    public function destroy($id)
    {
        $event = Event::withTrashed()->find($id);

        if (!$event) {
            return response()->json([
                'success' => false,
                'message' => "Data Event dengan ID {$id} tidak ditemukan!",
                'data'    => null,
            ], 404);
        }

        $event->forceDelete();

        return response()->json([
            'success' => true,
            'message' => 'Data Event Berhasil Dihapus Permanen!',
            'data'    => null,
        ], 200);
    }

    // =========================================================================
    // 2. SPEAKER ENDPOINTS
    // =========================================================================

    public function getSpeakers(Request $request)
    {
        $speakers = Speaker::with('events')->latest()->get();
        return new ApiResource(true, 'List Data Speaker Berhasil Diambil', $speakers);
    }

    public function getSpeakerById($id)
    {
        $speaker = Speaker::with(['events', 'eventSpeakers.syllabus'])->find($id);
        if (!$speaker) {
            return response()->json(['success' => false, 'message' => "Speaker ID {$id} tidak ditemukan!"], 404);
        }
        return new ApiResource(true, 'Detail Speaker Berhasil Ditemukan', $speaker);
    }

    public function createSpeaker(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name'        => ['required', 'string', 'max:150'],
            'email'       => ['required', 'email', 'max:150', 'unique:speakers,email'],
            'expertise'   => ['required', 'string', 'max:255'],
            'institution' => ['required', 'string', 'max:150'],
            'bio'         => ['nullable', 'string'],
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'message' => 'Validasi gagal!', 'errors' => $validator->errors()], 422);
        }

        $speaker = Speaker::create($validator->validated());
        return (new ApiResource(true, 'Speaker Berhasil Ditambahkan!', $speaker))->response()->setStatusCode(201);
    }

    public function updateSpeaker(Request $request, $id)
    {
        $speaker = Speaker::find($id);
        if (!$speaker) {
            return response()->json(['success' => false, 'message' => "Speaker ID {$id} tidak ditemukan!"], 404);
        }

        $validator = Validator::make($request->all(), [
            'name'        => ['sometimes', 'required', 'string', 'max:150'],
            'email'       => ['sometimes', 'required', 'email', 'max:150', Rule::unique('speakers', 'email')->ignore($speaker->id)],
            'expertise'   => ['sometimes', 'required', 'string', 'max:255'],
            'institution' => ['sometimes', 'required', 'string', 'max:150'],
            'bio'         => ['sometimes', 'nullable', 'string'],
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'message' => 'Validasi gagal!', 'errors' => $validator->errors()], 422);
        }

        $speaker->update($validator->validated());
        return new ApiResource(true, 'Speaker Berhasil Diperbarui!', $speaker->fresh());
    }

    public function deleteSpeaker($id)
    {
        $speaker = Speaker::find($id);
        if (!$speaker) {
            return response()->json(['success' => false, 'message' => "Speaker ID {$id} tidak ditemukan!"], 404);
        }
        $speaker->delete();
        return response()->json(['success' => true, 'message' => 'Speaker Berhasil Dihapus!'], 200);
    }

    // =========================================================================
    // 3. ATTENDEE / PESERTA ENDPOINTS
    // =========================================================================

    public function getAttendees(Request $request)
    {
        $attendees = Attendee::with('registrations.event', 'registrations.ticketTier')->latest()->get();
        return new ApiResource(true, 'List Data Peserta Berhasil Diambil', $attendees);
    }

    public function getAttendeeById($id)
    {
        $attendee = Attendee::with('registrations.event', 'registrations.ticketTier')->find($id);
        if (!$attendee) {
            return response()->json(['success' => false, 'message' => "Peserta ID {$id} tidak ditemukan!"], 404);
        }
        return new ApiResource(true, 'Detail Peserta Berhasil Ditemukan', $attendee);
    }

    public function createAttendee(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'full_name'   => ['required', 'string', 'max:150'],
            'email'       => ['required', 'email', 'max:150', 'unique:attendees,email'],
            'phone'       => ['nullable', 'string', 'max:25'],
            'institution' => ['nullable', 'string', 'max:150'],
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'message' => 'Validasi gagal!', 'errors' => $validator->errors()], 422);
        }

        $attendee = Attendee::create($validator->validated());
        return (new ApiResource(true, 'Peserta Berhasil Ditambahkan!', $attendee))->response()->setStatusCode(201);
    }

    public function updateAttendee(Request $request, $id)
    {
        $attendee = Attendee::find($id);
        if (!$attendee) {
            return response()->json(['success' => false, 'message' => "Peserta ID {$id} tidak ditemukan!"], 404);
        }

        $validator = Validator::make($request->all(), [
            'full_name'   => ['sometimes', 'required', 'string', 'max:150'],
            'email'       => ['sometimes', 'required', 'email', 'max:150', Rule::unique('attendees', 'email')->ignore($attendee->id)],
            'phone'       => ['sometimes', 'nullable', 'string', 'max:25'],
            'institution' => ['sometimes', 'nullable', 'string', 'max:150'],
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'message' => 'Validasi gagal!', 'errors' => $validator->errors()], 422);
        }

        $attendee->update($validator->validated());
        return new ApiResource(true, 'Peserta Berhasil Diperbarui!', $attendee->fresh());
    }

    public function deleteAttendee($id)
    {
        $attendee = Attendee::find($id);
        if (!$attendee) {
            return response()->json(['success' => false, 'message' => "Peserta ID {$id} tidak ditemukan!"], 404);
        }
        $attendee->delete();
        return response()->json(['success' => true, 'message' => 'Peserta Berhasil Dihapus!'], 200);
    }

    // =========================================================================
    // 4. TICKET TIER ENDPOINTS
    // =========================================================================

    public function getTicketTiers(Request $request)
    {
        $query = TicketTier::with('event', 'ticketBenefits');
        if ($request->filled('event_id')) {
            $query->where('event_id', $request->integer('event_id'));
        }
        $tiers = $query->latest()->get();
        return new ApiResource(true, 'List Data Kategori Tiket Berhasil Diambil', $tiers);
    }

    public function getTicketTierById($id)
    {
        $tier = TicketTier::with(['event', 'registrations.attendee', 'ticketBenefits'])->find($id);
        if (!$tier) {
            return response()->json(['success' => false, 'message' => "Tiket ID {$id} tidak ditemukan!"], 404);
        }
        return new ApiResource(true, 'Detail Kategori Tiket Berhasil Ditemukan', $tier);
    }

    public function createTicketTier(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'event_id'        => ['required', 'integer', new AccessibleRecord(Event::class, 'Event')],
            'tier_name'       => ['required', 'string', 'max:100'],
            'price'           => ['required', 'numeric', 'min:0'],
            'quota'           => ['required', 'integer', 'min:0'],
            'available_seats' => ['required', 'integer', 'min:0', 'lte:quota'],
            'benefits'        => ['nullable', 'array'],
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'message' => 'Validasi gagal!', 'errors' => $validator->errors()], 422);
        }

        $tier = TicketTier::create($validator->validated());
        return (new ApiResource(true, 'Kategori Tiket Berhasil Ditambahkan!', $tier->load(['event', 'ticketBenefits'])))->response()->setStatusCode(201);
    }

    public function updateTicketTier(Request $request, $id)
    {
        $tier = TicketTier::find($id);
        if (!$tier) {
            return response()->json(['success' => false, 'message' => "Tiket ID {$id} tidak ditemukan!"], 404);
        }

        $validator = Validator::make($request->all(), [
            'event_id'        => ['sometimes', 'required', 'integer', new AccessibleRecord(Event::class, 'Event')],
            'tier_name'       => ['sometimes', 'required', 'string', 'max:100'],
            'price'           => ['sometimes', 'required', 'numeric', 'min:0'],
            'quota'           => ['sometimes', 'required', 'integer', 'min:0'],
            'available_seats' => ['sometimes', 'required', 'integer', 'min:0'],
            'benefits'        => ['sometimes', 'nullable', 'array'],
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'message' => 'Validasi gagal!', 'errors' => $validator->errors()], 422);
        }

        $data = $validator->validated();
        $quota = $data['quota'] ?? $tier->quota;
        $available = $data['available_seats'] ?? $tier->available_seats;
        if ($available > $quota) {
            return response()->json(['success' => false, 'message' => 'available_seats tidak boleh melebihi quota.'], 422);
        }

        $tier->update($data);
        return new ApiResource(true, 'Kategori Tiket Berhasil Diperbarui!', $tier->fresh()->load(['event', 'ticketBenefits']));
    }

    public function deleteTicketTier($id)
    {
        $tier = TicketTier::find($id);
        if (!$tier) {
            return response()->json(['success' => false, 'message' => "Tiket ID {$id} tidak ditemukan!"], 404);
        }

        $tier->delete();
        return response()->json(['success' => true, 'message' => 'Kategori Tiket Berhasil Dihapus!'], 200);
    }

    // =========================================================================
    // 5. EVENT SYLLABUS ENDPOINTS
    // =========================================================================

    public function getSyllabuses(Request $request)
    {
        $query = EventSyllabus::with('event');
        if ($request->filled('event_id')) {
            $query->where('event_id', $request->integer('event_id'));
        }
        $syllabuses = $query->orderBy('module_number')->get();
        return new ApiResource(true, 'List Silabus Event Berhasil Diambil', $syllabuses);
    }

    public function getSyllabusById($id)
    {
        $syllabus = EventSyllabus::with('event')->find($id);
        if (!$syllabus) {
            return response()->json(['success' => false, 'message' => "Silabus ID {$id} tidak ditemukan!"], 404);
        }
        return new ApiResource(true, 'Detail Silabus Berhasil Ditemukan', $syllabus);
    }

    public function createSyllabus(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'event_id'      => ['required', 'integer', new AccessibleRecord(Event::class, 'Event')],
            'module_number' => ['required', 'integer', 'min:1'],
            'title'         => ['required', 'string', 'max:255'],
            'duration'      => ['required', 'integer', 'min:1'],
            'description'   => ['nullable', 'string'],
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'message' => 'Validasi gagal!', 'errors' => $validator->errors()], 422);
        }

        $syllabus = EventSyllabus::create($validator->validated());
        return (new ApiResource(true, 'Silabus Berhasil Ditambahkan!', $syllabus))->response()->setStatusCode(201);
    }

    public function updateSyllabus(Request $request, $id)
    {
        $syllabus = EventSyllabus::find($id);
        if (!$syllabus) {
            return response()->json(['success' => false, 'message' => "Silabus ID {$id} tidak ditemukan!"], 404);
        }

        $validator = Validator::make($request->all(), [
            'event_id'      => ['sometimes', 'required', 'integer', new AccessibleRecord(Event::class, 'Event')],
            'module_number' => ['sometimes', 'required', 'integer', 'min:1'],
            'title'         => ['sometimes', 'required', 'string', 'max:255'],
            'duration'      => ['sometimes', 'required', 'integer', 'min:1'],
            'description'   => ['sometimes', 'nullable', 'string'],
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'message' => 'Validasi gagal!', 'errors' => $validator->errors()], 422);
        }

        $syllabus->update($validator->validated());
        return new ApiResource(true, 'Silabus Berhasil Diperbarui!', $syllabus->fresh());
    }

    public function deleteSyllabus($id)
    {
        $syllabus = EventSyllabus::find($id);
        if (!$syllabus) {
            return response()->json(['success' => false, 'message' => "Silabus ID {$id} tidak ditemukan!"], 404);
        }
        $syllabus->delete();
        return response()->json(['success' => true, 'message' => 'Silabus Berhasil Dihapus!'], 200);
    }

    // =========================================================================
    // 6. EVENT REGISTRATION ENDPOINTS
    // =========================================================================

    public function getRegistrations(Request $request)
    {
        $query = EventRegistration::with(['event', 'attendee', 'ticketTier']);
        if ($request->filled('event_id')) {
            $query->where('event_id', $request->integer('event_id'));
        }
        $registrations = $query->latest()->get();
        return new ApiResource(true, 'List Data Pendaftaran Berhasil Diambil', $registrations);
    }

    public function getRegistrationById($id)
    {
        $reg = EventRegistration::with(['event', 'attendee', 'ticketTier'])->find($id);
        if (!$reg) {
            return response()->json(['success' => false, 'message' => "Pendaftaran ID {$id} tidak ditemukan!"], 404);
        }
        return new ApiResource(true, 'Detail Pendaftaran Berhasil Ditemukan', $reg);
    }

    public function createRegistration(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'event_id'          => ['required', 'integer', new AccessibleRecord(Event::class, 'Event')],
            'ticket_tier_id'    => [
                'required', 'integer',
                Rule::exists('ticket_tiers', 'id')->where(fn ($query) => $query->where('event_id', $request->input('event_id'))),
            ],
            'attendee_id'       => ['required', 'integer', 'exists:attendees,id'],
            'payment_status'    => ['nullable', Rule::in(['Pending', 'Paid', 'Cancelled'])],
            'attendance_status' => ['nullable', Rule::in(['Belum Hadir', 'Hadir'])],
        ], [
            'ticket_tier_id.exists' => 'Kategori tiket tidak sesuai dengan event yang dipilih.',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'message' => 'Validasi gagal!', 'errors' => $validator->errors()], 422);
        }

        $data = $validator->validated();
        $data['registration_code'] = 'REG-' . strtoupper(uniqid());
        $data['qr_code_hash'] = hash('sha256', $data['registration_code'] . now()->toIso8601String());

        $reg = EventRegistration::create($data);
        return (new ApiResource(true, 'Pendaftaran Berhasil Ditambahkan!', $reg->load(['event', 'attendee', 'ticketTier'])))->response()->setStatusCode(201);
    }

    public function updateRegistration(Request $request, $id)
    {
        $reg = EventRegistration::find($id);
        if (!$reg) {
            return response()->json(['success' => false, 'message' => "Pendaftaran ID {$id} tidak ditemukan!"], 404);
        }

        $effectiveEventId = $request->input('event_id', $reg->event_id);

        $validator = Validator::make($request->all(), [
            'event_id'          => ['sometimes', 'required', 'integer', new AccessibleRecord(Event::class, 'Event')],
            'ticket_tier_id'    => [
                'sometimes', 'required', 'integer',
                Rule::exists('ticket_tiers', 'id')->where(fn ($query) => $query->where('event_id', $effectiveEventId)),
            ],
            'attendee_id'       => ['sometimes', 'required', 'integer', 'exists:attendees,id'],
            'payment_status'    => ['sometimes', 'required', Rule::in(['Pending', 'Paid', 'Cancelled'])],
            'attendance_status' => ['sometimes', 'required', Rule::in(['Belum Hadir', 'Hadir'])],
        ], [
            'ticket_tier_id.exists' => 'Kategori tiket tidak sesuai dengan event yang dipilih.',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'message' => 'Validasi gagal!', 'errors' => $validator->errors()], 422);
        }

        $data = $validator->validated();
        $effectiveTierId = $data['ticket_tier_id'] ?? $reg->ticket_tier_id;
        $tierMatchesEvent = TicketTier::where('id', $effectiveTierId)
            ->where('event_id', $effectiveEventId)
            ->exists();

        if (!$tierMatchesEvent) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal!',
                'errors'  => ['ticket_tier_id' => ['Kategori tiket tidak sesuai dengan event yang dipilih.']],
            ], 422);
        }

        $reg->update($data);
        return new ApiResource(true, 'Pendaftaran Berhasil Diperbarui!', $reg->fresh()->load(['event', 'attendee', 'ticketTier']));
    }

    public function deleteRegistration($id)
    {
        $reg = EventRegistration::find($id);
        if (!$reg) {
            return response()->json(['success' => false, 'message' => "Pendaftaran ID {$id} tidak ditemukan!"], 404);
        }
        $reg->delete();
        return response()->json(['success' => true, 'message' => 'Pendaftaran Berhasil Dihapus!'], 200);
    }
}

// Alias jika dibutuhkan pemanggilan huruf kecil `apiController`
if (!class_exists('App\Http\Controllers\apiController')) {
    class_alias('App\Http\Controllers\ApiController', 'App\Http\Controllers\apiController');
}
