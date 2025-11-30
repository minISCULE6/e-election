<?php

namespace Database\Seeders;

use App\Models\Event;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CandidatSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $event = Event::first();
        
        DB::table('candidats')->insert([
            'name' => 'Sorobango',
            'event_id' => $event->id
        ]);
    }
}
