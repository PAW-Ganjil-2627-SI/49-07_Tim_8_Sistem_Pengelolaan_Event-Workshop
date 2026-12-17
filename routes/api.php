<?php

use App\Http\Controllers\ApiAuthController;
use App\Http\Controllers\ApiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Login untuk mendapatkan token (maksimal 10 percobaan per menit)
Route::post('/login', [ApiAuthController::class, 'login'])
    ->middleware('throttle:10,1')
    ->name('api.login');

// Semua endpoint di bawah ini wajib mengirim header Authorization: Bearer {token}.
// Admin mengakses semua data, Staff hanya event miliknya sendiri, dan DELETE khusus Admin.
Route::middleware(['auth:sanctum', 'role:Admin,Staff'])->group(function () {

    Route::post('/logout', [ApiAuthController::class, 'logout'])->name('api.logout');

    Route::get('/user', fn (Request $request) => $request->user())->name('api.user');

    // GET semua data event
    Route::get('/events', [ApiController::class, 'index'])->name('api.events.index');

    // GET detail event berdasarkan ID
    Route::get('/events/{id}', [ApiController::class, 'show'])->name('api.events.show');

    // POST tambah event baru
    Route::post('/events', [ApiController::class, 'store'])->name('api.events.store');

    // PUT perbarui event berdasarkan ID
    Route::put('/events/{id}', [ApiController::class, 'update'])->name('api.events.update');

    // DELETE hapus event berdasarkan ID
    Route::delete('/events/{id}', [ApiController::class, 'destroy'])->name('api.events.destroy')->middleware('role:Admin');


    // Alias rute tunggal /event untuk fleksibilitas pengujian Postman
    Route::get('/event', [ApiController::class, 'index']);
    Route::get('/event/{id}', [ApiController::class, 'show']);
    Route::post('/event', [ApiController::class, 'store']);
    Route::put('/event/{id}', [ApiController::class, 'update']);
    Route::delete('/event/{id}', [ApiController::class, 'destroy'])->middleware('role:Admin');


    // =========================================================================
    // 2. RESOURCE API ROUTE UNTUK MODEL LAINNYA
    // =========================================================================

    // Speakers (Pembicara)
    Route::prefix('speakers')->group(function () {
        Route::get('/', [ApiController::class, 'getSpeakers'])->name('api.speakers.index');
        Route::get('/{id}', [ApiController::class, 'getSpeakerById'])->name('api.speakers.show');
        Route::post('/', [ApiController::class, 'createSpeaker'])->name('api.speakers.store');
        Route::put('/{id}', [ApiController::class, 'updateSpeaker'])->name('api.speakers.update');
        Route::delete('/{id}', [ApiController::class, 'deleteSpeaker'])->name('api.speakers.destroy')->middleware('role:Admin');
    });

    // Attendees (Peserta)
    Route::prefix('attendees')->group(function () {
        Route::get('/', [ApiController::class, 'getAttendees'])->name('api.attendees.index');
        Route::get('/{id}', [ApiController::class, 'getAttendeeById'])->name('api.attendees.show');
        Route::post('/', [ApiController::class, 'createAttendee'])->name('api.attendees.store');
        Route::put('/{id}', [ApiController::class, 'updateAttendee'])->name('api.attendees.update');
        Route::delete('/{id}', [ApiController::class, 'deleteAttendee'])->name('api.attendees.destroy')->middleware('role:Admin');
    });

    // Ticket Tiers (Kategori Tiket)
    Route::prefix('ticket-tiers')->group(function () {
        Route::get('/', [ApiController::class, 'getTicketTiers'])->name('api.ticket-tiers.index');
        Route::get('/{id}', [ApiController::class, 'getTicketTierById'])->name('api.ticket-tiers.show');
        Route::post('/', [ApiController::class, 'createTicketTier'])->name('api.ticket-tiers.store');
        Route::put('/{id}', [ApiController::class, 'updateTicketTier'])->name('api.ticket-tiers.update');
        Route::delete('/{id}', [ApiController::class, 'deleteTicketTier'])->name('api.ticket-tiers.destroy')->middleware('role:Admin');
    });

    // Event Syllabuses (Silabus Event)
    Route::prefix('event-syllabuses')->group(function () {
        Route::get('/', [ApiController::class, 'getSyllabuses'])->name('api.event-syllabuses.index');
        Route::get('/{id}', [ApiController::class, 'getSyllabusById'])->name('api.event-syllabuses.show');
        Route::post('/', [ApiController::class, 'createSyllabus'])->name('api.event-syllabuses.store');
        Route::put('/{id}', [ApiController::class, 'updateSyllabus'])->name('api.event-syllabuses.update');
        Route::delete('/{id}', [ApiController::class, 'deleteSyllabus'])->name('api.event-syllabuses.destroy')->middleware('role:Admin');
    });

    // Event Registrations (Pendaftaran Tiket Event)
    Route::prefix('event-registrations')->group(function () {
        Route::get('/', [ApiController::class, 'getRegistrations'])->name('api.event-registrations.index');
        Route::get('/{id}', [ApiController::class, 'getRegistrationById'])->name('api.event-registrations.show');
        Route::post('/', [ApiController::class, 'createRegistration'])->name('api.event-registrations.store');
        Route::put('/{id}', [ApiController::class, 'updateRegistration'])->name('api.event-registrations.update');
        Route::delete('/{id}', [ApiController::class, 'deleteRegistration'])->name('api.event-registrations.destroy')->middleware('role:Admin');
    });

});
