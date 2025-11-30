<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class Type_VoteTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $votes = [
            '1' => 'exprimé',
            '2' => 'bulletin null',
            //'3' => 'bulletin blanc'
        ];

        foreach ($votes as $key => $value) {
            # code...
            DB::table('type_votes')->insert([
                'libelle' => $value
            ]);
        }
    }
}
