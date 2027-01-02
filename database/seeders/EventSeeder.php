<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EventSeeder extends Seeder
{
    
    public function run(): void
    {
        $events = DB::table('events')->get();
        $speakers = DB::table('speakers')->get();

        foreach ($events as $event) {
            $speaker = $speakers->random(); // Mengambil speaker secara acak untuk setiap event
            DB::table('events')->where('id', $event->id)->update([
                'main_speaker_id' => $speaker->id,
            ]);
        }
    }
}