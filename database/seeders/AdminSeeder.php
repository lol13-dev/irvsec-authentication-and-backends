<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('users')->insert([
            'name'=> 'admin',
            'email'=> 'admin2@irvsec.com',
            'password'=> Hash::make('ADMINGENZ0101'),
            'created_at'=> now(),
            'updated_at'=> now(),
        ]);
    }
}
