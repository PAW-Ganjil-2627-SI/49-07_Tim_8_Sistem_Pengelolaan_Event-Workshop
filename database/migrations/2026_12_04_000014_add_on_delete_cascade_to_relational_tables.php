<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // 1. Ubah foreign key ticket_tier_id pada event_registrations dari RESTRICT menjadi ON DELETE CASCADE
        Schema::table('event_registrations', function (Blueprint $table) {
            $table->dropForeign('event_registrations_ticket_tier_id_foreign');
            $table->foreign('ticket_tier_id', 'event_registrations_ticket_tier_id_foreign')
                ->references('id')
                ->on('ticket_tiers')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();
        });

        // 2. Ubah foreign key syllabus_id pada event_speakers dari SET NULL menjadi ON DELETE CASCADE
        Schema::table('event_speakers', function (Blueprint $table) {
            $table->dropForeign('event_speakers_syllabus_id_foreign');
            $table->foreign('syllabus_id', 'event_speakers_syllabus_id_foreign')
                ->references('id')
                ->on('event_syllabuses')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();
        });

        // 3. Lengkapi ON UPDATE CASCADE pada foreign key lain agar konsisten dengan ON DELETE CASCADE
        Schema::table('ticket_tiers', function (Blueprint $table) {
            $table->dropForeign('ticket_tiers_event_id_foreign');
            $table->foreign('event_id', 'ticket_tiers_event_id_foreign')
                ->references('id')
                ->on('events')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();
        });

        Schema::table('ticket_benefits', function (Blueprint $table) {
            $table->dropForeign('ticket_benefits_ticket_tier_id_foreign');
            $table->foreign('ticket_tier_id', 'ticket_benefits_ticket_tier_id_foreign')
                ->references('id')
                ->on('ticket_tiers')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();
        });

        Schema::table('event_speakers', function (Blueprint $table) {
            $table->dropForeign('event_speakers_event_id_foreign');
            $table->foreign('event_id', 'event_speakers_event_id_foreign')
                ->references('id')
                ->on('events')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();

            $table->dropForeign('event_speakers_speaker_id_foreign');
            $table->foreign('speaker_id', 'event_speakers_speaker_id_foreign')
                ->references('id')
                ->on('speakers')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();
        });

        Schema::table('event_registrations', function (Blueprint $table) {
            $table->dropForeign('event_registrations_event_id_foreign');
            $table->foreign('event_id', 'event_registrations_event_id_foreign')
                ->references('id')
                ->on('events')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();

            $table->dropForeign('event_registrations_attendee_id_foreign');
            $table->foreign('attendee_id', 'event_registrations_attendee_id_foreign')
                ->references('id')
                ->on('attendees')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();
        });
    }

    public function down(): void
    {
        Schema::table('event_registrations', function (Blueprint $table) {
            $table->dropForeign('event_registrations_ticket_tier_id_foreign');
            $table->foreign('ticket_tier_id', 'event_registrations_ticket_tier_id_foreign')
                ->references('id')
                ->on('ticket_tiers')
                ->restrictOnDelete();
        });

        Schema::table('event_speakers', function (Blueprint $table) {
            $table->dropForeign('event_speakers_syllabus_id_foreign');
            $table->foreign('syllabus_id', 'event_speakers_syllabus_id_foreign')
                ->references('id')
                ->on('event_syllabuses')
                ->nullOnDelete();
        });
    }
};
