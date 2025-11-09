<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        User::create([
            'name' => 'Admin yoga',
            'email' => 'admin98@iconnet.id',
            'password' => Hash::make('12345678'), // ganti kalau perlu
        ]);
    }
}
