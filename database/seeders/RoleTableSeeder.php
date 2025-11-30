<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RoleTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
         $roles = [
            '1' => 'superadmin',
            '2' => 'admin',
            '3' => 'agent'
        ];

        foreach ($roles as $key => $value) {
            # code...
            DB::table('roles')->insert([
                'libelle' => $value
            ]);
        }
    }
}
