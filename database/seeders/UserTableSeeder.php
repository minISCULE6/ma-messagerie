<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Hashing\BcryptHasher;
use Illuminate\Support\Facades\DB;

class UserTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
         for ($i=0; $i < 10; $i++) { 
            DB::table('users')->insert([
                'name' => "JohnDoe$i",
                'email' => "JohnDoe$i@example.com",
                'password' => bcrypt('0000')
            ]);
        }
    }
}
