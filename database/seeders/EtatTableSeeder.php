<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EtatTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Insertion de données pour table état

        $etats = [
            '1' => 'ouvert',
            '2' => 'fermé',
            '3' => 'suspendu'
        ];

        foreach ($etats as $key => $value) {
            # code...
            DB::table('etats')->insert([
                'libelle' => $value
            ]);
        }
    }
}
