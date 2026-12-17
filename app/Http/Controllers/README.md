# Evencraft Controllers

Controller CRUD berbasis JSON untuk model hasil konsolidasi Evencraft.

## Controllers
- EventController
- EventSyllabusController
- SpeakerController
- AttendeeController
- EventRegistrationController
- EventSpeakerController
- TicketTierController
- TicketBenefitController

## Instalasi
Salin folder `app/Http/Controllers` ke project Laravel. Pastikan model dan migration dari paket unified sebelumnya sudah dipasang.

Tambahkan route API berikut ke `routes/api.php`:

```php
use App\Http\Controllers\EventController;
use App\Http\Controllers\EventSyllabusController;
use App\Http\Controllers\SpeakerController;
use App\Http\Controllers\AttendeeController;
use App\Http\Controllers\EventRegistrationController;
use App\Http\Controllers\EventSpeakerController;
use App\Http\Controllers\TicketTierController;
use App\Http\Controllers\TicketBenefitController;

Route::apiResource('events', EventController::class);
Route::apiResource('event-syllabuses', EventSyllabusController::class);
Route::apiResource('speakers', SpeakerController::class);
Route::apiResource('attendees', AttendeeController::class);
Route::apiResource('event-registrations', EventRegistrationController::class);
Route::apiResource('event-speakers', EventSpeakerController::class);
Route::apiResource('ticket-tiers', TicketTierController::class);
Route::apiResource('ticket-benefits', TicketBenefitController::class);
```

## Catatan
- Controller mengembalikan JSON dan menggunakan validasi Laravel.
- `Event` menggunakan trait `SoftDeletes` di model, namun endpoint DELETE pada controller menjalankan `forceDelete()` (hard delete / hapus permanen dari database).
- Setiap event punya pemilik (`events.user_id`). Admin mengakses semua data; Staff hanya event miliknya beserta silabus, tiket, benefit, event speaker, dan registrasinya. Pembatasannya ada di `app/Models/Scopes`.
- Data `speakers` dan `attendees` dipakai bersama oleh semua user yang login.
- API memakai token Sanctum: `POST /api/login` lalu kirim header `Authorization: Bearer {token}`. DELETE khusus Admin.
- Untuk validasi ID event atau tiket, pakai rule `App\Rules\AccessibleRecord`, bukan `exists`, agar kepemilikan ikut dicek.
- Belum diuji terhadap aplikasi Laravel yang berjalan.
