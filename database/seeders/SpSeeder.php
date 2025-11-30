<?php

namespace Database\Seeders;

use App\Models\Event;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SpSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

         $sps = [
            '1' => 'Sorobango',
            '2' => 'Tagadi'
        ];

        //
        $event = Event::first();
        foreach ($sps as $key => $value) {
            DB::table('sps')->insert([
                'intitule' => $value,
                'event_id' => $event->id
            ]);
        }
    }
}
