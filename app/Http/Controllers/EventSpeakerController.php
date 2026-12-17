<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\EventSpeaker;
use App\Models\EventSyllabus;
use App\Models\Speaker;
use App\Rules\AccessibleRecord;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class EventSpeakerController extends Controller
{
    public function index(Request $request)
    {
        $query = EventSpeaker::with(['event', 'speaker', 'syllabus']);

        if ($request->filled('event_id')) {
            $query->where('event_id', $request->integer('event_id'));
        }
        if ($request->filled('speaker_id')) {
            $query->where('speaker_id', $request->integer('speaker_id'));
        }

        $eventSpeakers = $query->paginate(20);

        if ($request->wantsJson()) {
            return response()->json($eventSpeakers);
        }

        return view('event-speakers.index', ['eventSpeakers' => $eventSpeakers, 'events' => Event::orderBy('title')->get(['id', 'title'])]);
    }

    public function create()
    {
        $events = Event::all();
        $speakers = Speaker::all();
        $syllabuses = EventSyllabus::all();

        return view('event-speakers.create', compact('events', 'speakers', 'syllabuses'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'event_id' => ['required', 'integer', new AccessibleRecord(Event::class, 'Event')],
            'speaker_id' => ['required', 'integer', 'exists:speakers,id'],
            'syllabus_id' => [
                'nullable', 'integer',
                Rule::exists('event_syllabuses', 'id')->where(fn ($query) => $query->where('event_id', $request->input('event_id'))),
            ],
            'role_topic' => ['nullable', 'string', 'max:150'],
        ], [
            'syllabus_id.exists' => 'Silabus yang dipilih tidak sesuai dengan event yang dipilih.',
        ]);

        $duplicate = EventSpeaker::where('event_id', $data['event_id'])
            ->where('speaker_id', $data['speaker_id'])
            ->where('syllabus_id', $data['syllabus_id'] ?? null)
            ->exists();

        if ($duplicate) {
            if ($request->wantsJson()) {
                return response()->json(['message' => 'Speaker sudah terdaftar pada event dan silabus tersebut.'], 422);
            }
            return back()->withErrors(['speaker_id' => 'Speaker sudah terdaftar pada event dan silabus tersebut.'])->withInput();
        }

        $speakerRel = EventSpeaker::create($data);

        if ($request->wantsJson()) {
            return response()->json($speakerRel->load(['event', 'speaker', 'syllabus']), 201);
        }

        return redirect()->route('event-speakers.index')->with('success', 'Event Speaker berhasil ditambahkan.');
    }

    public function show(Request $request, EventSpeaker $eventSpeaker)
    {
        $loaded = $eventSpeaker->load(['event', 'speaker', 'syllabus']);

        if ($request->wantsJson()) {
            return response()->json($loaded);
        }

        $events = Event::all();
        $speakers = Speaker::all();
        $syllabuses = EventSyllabus::all();

        return view('event-speakers.edit', ['eventSpeaker' => $loaded, 'events' => $events, 'speakers' => $speakers, 'syllabuses' => $syllabuses]);
    }

    public function edit(EventSpeaker $eventSpeaker)
    {
        $events = Event::all();
        $speakers = Speaker::all();
        $syllabuses = EventSyllabus::all();

        return view('event-speakers.edit', compact('eventSpeaker', 'events', 'speakers', 'syllabuses'));
    }

    public function update(Request $request, EventSpeaker $eventSpeaker)
    {
        $effectiveEventId = $request->input('event_id', $eventSpeaker->event_id);

        $data = $request->validate([
            'event_id' => ['sometimes', 'required', 'integer', new AccessibleRecord(Event::class, 'Event')],
            'speaker_id' => ['sometimes', 'required', 'integer', 'exists:speakers,id'],
            'syllabus_id' => [
                'sometimes', 'nullable', 'integer',
                Rule::exists('event_syllabuses', 'id')->where(fn ($query) => $query->where('event_id', $effectiveEventId)),
            ],
            'role_topic' => ['sometimes', 'nullable', 'string', 'max:150'],
        ], [
            'syllabus_id.exists' => 'Silabus yang dipilih tidak sesuai dengan event yang dipilih.',
        ]);

        $effectiveSpeakerId = $data['speaker_id'] ?? $eventSpeaker->speaker_id;
        $effectiveSyllabusId = array_key_exists('syllabus_id', $data) ? $data['syllabus_id'] : $eventSpeaker->syllabus_id;

        if ($effectiveSyllabusId !== null) {
            $syllabusMatchesEvent = EventSyllabus::where('id', $effectiveSyllabusId)
                ->where('event_id', $effectiveEventId)
                ->exists();
            if (!$syllabusMatchesEvent) {
                if ($request->wantsJson()) {
                    return response()->json(['message' => 'Silabus tidak sesuai dengan event yang dipilih.'], 422);
                }
                return back()->withErrors(['syllabus_id' => 'Silabus tidak sesuai dengan event yang dipilih.'])->withInput();
            }
        }

        $duplicate = EventSpeaker::where('event_id', $effectiveEventId)
            ->where('speaker_id', $effectiveSpeakerId)
            ->where('syllabus_id', $effectiveSyllabusId)
            ->where('id', '!=', $eventSpeaker->id)
            ->exists();

        if ($duplicate) {
            if ($request->wantsJson()) {
                return response()->json(['message' => 'Speaker sudah terdaftar pada event dan silabus tersebut.'], 422);
            }
            return back()->withErrors(['speaker_id' => 'Speaker sudah terdaftar pada event dan silabus tersebut.'])->withInput();
        }

        $eventSpeaker->update($data);

        if ($request->wantsJson()) {
            return response()->json($eventSpeaker->fresh()->load(['event', 'speaker', 'syllabus']));
        }

        return redirect()->route('event-speakers.index')->with('success', 'Event Speaker berhasil diperbarui.');
    }

    public function destroy(Request $request, EventSpeaker $eventSpeaker)
    {
        $eventSpeaker->delete();

        if ($request->wantsJson()) {
            return response()->json(['message' => 'Relasi event-speaker berhasil dihapus.']);
        }

        return redirect()->route('event-speakers.index')->with('success', 'Event Speaker berhasil dihapus.');
    }
}
