<?php

namespace Tests\Feature;

use App\Models\Attendee;
use App\Models\Event;
use App\Models\EventRegistration;
use App\Models\EventSpeaker;
use App\Models\EventSyllabus;
use App\Models\Speaker;
use App\Models\TicketBenefit;
use App\Models\TicketTier;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

/**
 * Memakai DatabaseTransactions (bukan RefreshDatabase) supaya data di database
 * yang sedang dipakai tidak terhapus: semua perubahan dibatalkan setelah tiap test.
 */
class EventAccessTest extends TestCase
{
    use DatabaseTransactions;

    private User $admin;
    private User $staff;
    private User $other;
    private array $mine;
    private array $theirs;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create(['role' => 'Admin']);
        $this->staff = User::factory()->create(['role' => 'Staff']);
        $this->other = User::factory()->create(['role' => 'Staff']);
        $this->mine = $this->makeEventTree($this->staff, 'MINE');
        $this->theirs = $this->makeEventTree($this->other, 'THEIRS');
    }

    private function eventData(string $code): array
    {
        return [
            'event_code' => 'T-' . $code . '-' . substr(uniqid(), -6),
            'title' => "Judul {$code}",
            'category' => 'Bisnis',
            'description' => 'x',
            'session_duration' => 60,
            'total_sessions' => 1,
        ];
    }

    /** Membuat event beserta satu baris di setiap tabel turunannya. */
    private function makeEventTree(User $owner, string $code): array
    {
        $event = Event::create($this->eventData($code) + ['user_id' => $owner->id]);
        $syllabus = EventSyllabus::create(['event_id' => $event->id, 'module_number' => 1, 'title' => "Silabus {$code}", 'duration' => 60]);
        $tier = TicketTier::create(['event_id' => $event->id, 'tier_name' => "Tiket {$code}", 'price' => 1000, 'quota' => 5, 'available_seats' => 5]);
        $benefit = TicketBenefit::create(['ticket_tier_id' => $tier->id, 'benefit' => "Benefit {$code}"]);
        $speaker = Speaker::create(['name' => "Speaker {$code}", 'email' => uniqid() . '@test.id', 'expertise' => 'x', 'institution' => 'x']);
        $attendee = Attendee::create(['full_name' => "Peserta {$code}", 'email' => uniqid() . '@test.id']);
        $eventSpeaker = EventSpeaker::create(['event_id' => $event->id, 'speaker_id' => $speaker->id, 'syllabus_id' => $syllabus->id, 'role_topic' => "Topik {$code}"]);
        $registration = EventRegistration::create([
            'event_id' => $event->id, 'ticket_tier_id' => $tier->id, 'attendee_id' => $attendee->id,
            'registration_code' => "REG-{$code}-" . uniqid(), 'qr_code_hash' => 'x',
        ]);

        return [
            'events' => $event,
            'event-syllabuses' => $syllabus,
            'ticket-tiers' => $tier,
            'ticket-benefits' => $benefit,
            'event-speakers' => $eventSpeaker,
            'event-registrations' => $registration,
            'speakers' => $speaker,
            'attendees' => $attendee,
        ];
    }

    private function ownedResources(): array
    {
        return array_diff_key($this->mine, ['speakers' => 1, 'attendees' => 1]);
    }

    public function test_guest_is_rejected_on_web_and_api(): void
    {
        foreach ($this->mine as $resource => $record) {
            $this->get("/{$resource}")->assertRedirect('/login');
            $this->get("/{$resource}/{$record->id}/edit")->assertRedirect('/login');
        }

        foreach (['events', 'event', 'speakers', 'attendees', 'ticket-tiers', 'event-syllabuses', 'event-registrations'] as $path) {
            $this->get("/api/{$path}")->assertUnauthorized();
            $this->post("/api/{$path}")->assertUnauthorized();
            $this->get("/api/{$path}/1")->assertUnauthorized();
            $this->put("/api/{$path}/1")->assertUnauthorized();
            $this->delete("/api/{$path}/1")->assertUnauthorized();
        }
    }

    public function test_staff_only_reaches_own_event_data_on_web(): void
    {
        $this->actingAs($this->staff);

        foreach ($this->ownedResources() as $resource => $record) {
            $ids = collect($this->getJson("/{$resource}")->assertOk()->json('data'))->pluck('id');
            $this->assertSame([$record->id], $ids->all(), $resource);

            $this->get("/{$resource}")->assertOk()->assertDontSee('THEIRS');
            $this->get("/{$resource}/create")->assertOk()->assertDontSee('Judul THEIRS');
            $this->get("/{$resource}/{$record->id}/edit")->assertOk()->assertDontSee('Judul THEIRS');

            $foreign = $this->theirs[$resource]->id;
            $this->get("/{$resource}/{$foreign}/edit")->assertNotFound();
            $this->put("/{$resource}/{$foreign}", ['title' => 'diretas'])->assertNotFound();
            $this->delete("/{$resource}/{$foreign}")->assertStatus(404);
            $this->delete("/{$resource}/{$record->id}")->assertForbidden();
        }
    }

    public function test_admin_reaches_all_data_on_web(): void
    {
        $orphan = Event::create($this->eventData('ORPHAN'));
        $this->actingAs($this->admin);

        $this->get("/events/{$orphan->id}/edit")->assertOk()->assertSee('Pemilik Event');

        foreach ([$this->mine, $this->theirs] as $tree) {
            foreach ($tree as $resource => $record) {
                $this->get("/{$resource}")->assertOk();
                $this->get("/{$resource}/create")->assertOk();
                $this->get("/{$resource}/{$record->id}/edit")->assertOk();
            }
        }

        // Urutan anak ke induk, karena menghapus induk ikut menghapus anaknya (cascade)
        foreach (['event-registrations', 'event-speakers', 'ticket-benefits', 'ticket-tiers', 'event-syllabuses', 'attendees', 'speakers', 'events'] as $resource) {
            $this->delete("/{$resource}/{$this->theirs[$resource]->id}")->assertRedirect("/{$resource}");
        }
        $this->assertDatabaseMissing('events', ['id' => $this->theirs['events']->id]);
    }

    public function test_staff_cannot_attach_or_move_data_to_foreign_event(): void
    {
        $this->actingAs($this->staff);
        $foreignEvent = $this->theirs['events']->id;
        $foreignTier = $this->theirs['ticket-tiers']->id;

        foreach (['event-syllabuses', 'ticket-tiers', 'event-speakers', 'event-registrations'] as $resource) {
            $this->postJson("/{$resource}", ['event_id' => $foreignEvent])->assertJsonValidationErrors('event_id');
            $this->putJson("/{$resource}/{$this->mine[$resource]->id}", ['event_id' => $foreignEvent])->assertJsonValidationErrors('event_id');
        }
        $this->postJson('/ticket-benefits', ['ticket_tier_id' => $foreignTier, 'benefit' => 'x'])->assertJsonValidationErrors('ticket_tier_id');
        $this->putJson("/ticket-benefits/{$this->mine['ticket-benefits']->id}", ['ticket_tier_id' => $foreignTier])->assertJsonValidationErrors('ticket_tier_id');

        Sanctum::actingAs($this->staff);
        foreach (['event-syllabuses', 'ticket-tiers', 'event-registrations'] as $resource) {
            $this->postJson("/api/{$resource}", ['event_id' => $foreignEvent])->assertJsonValidationErrors('event_id');
            $this->putJson("/api/{$resource}/{$this->mine[$resource]->id}", ['event_id' => $foreignEvent])->assertJsonValidationErrors('event_id');
        }
    }

    public function test_owner_is_set_automatically_and_only_admin_can_change_it(): void
    {
        $this->actingAs($this->staff);
        $data = $this->eventData('NEW');
        $this->post('/events', $data + ['user_id' => $this->other->id])->assertRedirect('/events');
        $event = Event::where('event_code', $data['event_code'])->firstOrFail();
        $this->assertSame($this->staff->id, $event->user_id);

        $this->put("/events/{$event->id}", ['title' => 'Baru', 'user_id' => $this->other->id])->assertRedirect('/events');
        $this->assertSame($this->staff->id, $event->fresh()->user_id);
        $this->assertSame('Baru', $event->fresh()->title);

        $this->actingAs($this->admin);
        $this->put("/events/{$event->id}", ['user_id' => $this->other->id])->assertRedirect('/events');
        $this->assertSame($this->other->id, $event->fresh()->user_id);
    }

    public function test_shared_records_do_not_leak_foreign_event_relations(): void
    {
        $this->actingAs($this->staff);
        $this->getJson('/speakers')->assertOk()->assertDontSee('Judul THEIRS');
        $this->getJson('/attendees')->assertOk()->assertDontSee('Judul THEIRS')->assertDontSee('REG-THEIRS');

        Sanctum::actingAs($this->staff);
        $this->getJson("/api/speakers/{$this->theirs['speakers']->id}")->assertOk()->assertDontSee('Judul THEIRS')->assertDontSee('Silabus THEIRS');
        $this->getJson("/api/attendees/{$this->theirs['attendees']->id}")->assertOk()->assertDontSee('REG-THEIRS');
    }

    public function test_api_token_login_and_access_per_role(): void
    {
        $this->postJson('/api/login', ['email' => $this->staff->email, 'password' => 'salah'])->assertUnauthorized();

        $token = $this->postJson('/api/login', ['email' => $this->staff->email, 'password' => 'password'])->assertOk()->json('data.token');
        $this->withToken($token);

        $events = $this->getJson('/api/events')->assertOk()->json('data');
        $this->assertSame([$this->mine['events']->id], array_column($events, 'id'));
        foreach (['events', 'ticket-tiers', 'event-syllabuses', 'event-registrations'] as $resource) {
            $this->getJson("/api/{$resource}/{$this->mine[$resource]->id}")->assertOk();
            $this->getJson("/api/{$resource}/{$this->theirs[$resource]->id}")->assertNotFound();
            $this->putJson("/api/{$resource}/{$this->theirs[$resource]->id}", [])->assertNotFound();
            $this->deleteJson("/api/{$resource}/{$this->mine[$resource]->id}")->assertForbidden();
        }

        $this->postJson('/api/logout')->assertOk();
        $this->app['auth']->forgetGuards();
        $this->getJson('/api/events')->assertUnauthorized();

        Sanctum::actingAs($this->admin);
        foreach (['event-registrations', 'event-syllabuses', 'ticket-tiers', 'events'] as $resource) {
            $this->getJson("/api/{$resource}/{$this->theirs[$resource]->id}")->assertOk();
            $this->deleteJson("/api/{$resource}/{$this->theirs[$resource]->id}")->assertOk();
        }
    }

    public function test_public_registration_always_creates_staff(): void
    {
        $email = uniqid() . '@test.id';
        $this->get('/register')->assertOk();
        $this->post('/register', [
            'name' => 'Baru', 'email' => $email, 'role' => 'Admin',
            'password' => 'password123', 'password_confirmation' => 'password123',
        ])->assertRedirect('/events');

        $this->assertSame('Staff', User::where('email', $email)->value('role'));
    }
}
