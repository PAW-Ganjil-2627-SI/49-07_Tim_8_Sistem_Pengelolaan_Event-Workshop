<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // 1. Pastikan tabel parent memiliki composite index (event_id, id) agar bisa direferensikan composite FK
        Schema::table('ticket_tiers', function (Blueprint $table) {
            $table->unique(['event_id', 'id'], 'uk_ticket_tiers_event_id_id');
        });

        Schema::table('event_syllabuses', function (Blueprint $table) {
            $table->unique(['event_id', 'id'], 'uk_event_syllabuses_event_id_id');
        });

        // 2. Perketat constraint pada event_registrations:
        //    ticket_tier_id wajib berasal dari event_id yang sama
        Schema::table('event_registrations', function (Blueprint $table) {
            $table->foreign(['event_id', 'ticket_tier_id'], 'fk_er_event_ticket_tier')
                ->references(['event_id', 'id'])
                ->on('ticket_tiers')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();
        });

        // 3. Perketat constraint pada event_speakers:
        //    syllabus_id (jika diisi) wajib berasal dari event_id yang sama & cegah duplikasi relasi identik
        Schema::table('event_speakers', function (Blueprint $table) {
            $table->unique(['event_id', 'speaker_id', 'syllabus_id'], 'uk_es_event_speaker_syllabus');
            $table->foreign(['event_id', 'syllabus_id'], 'fk_es_event_syllabus')
                ->references(['event_id', 'id'])
                ->on('event_syllabuses')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();
        });
    }

    public function down(): void
    {
        Schema::table('event_speakers', function (Blueprint $table) {
            $table->dropForeign('fk_es_event_syllabus');
            $table->dropUnique('uk_es_event_speaker_syllabus');
        });

        Schema::table('event_registrations', function (Blueprint $table) {
            $table->dropForeign('fk_er_event_ticket_tier');
        });

        Schema::table('event_syllabuses', function (Blueprint $table) {
            $table->dropUnique('uk_event_syllabuses_event_id_id');
        });

        Schema::table('ticket_tiers', function (Blueprint $table) {
            $table->dropUnique('uk_ticket_tiers_event_id_id');
        });
    }
};
