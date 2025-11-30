<?php

namespace Database\Seeders;

use App\Models\Event;
use App\Models\Sp;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            //EtatTableSeeder::class,
            //RoleTableSeeder::class,
            //Role_UserTableSeeder::class,
            //Type_VoteTableSeeder::class,
            //EventTableSeeder::class,
            //SpSeeder::class,
            //CandidatSeeder::class
        ]);

        /*DB::table('users')->insert([
            'name' => 'charles assi',
            'email' => "charlesassiassi@gmail.com",
            'password' => Hash::make('solAngE2'),
        ]);*/
    }
}
