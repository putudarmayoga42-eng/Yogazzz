<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Package;

class PackageSeeder extends Seeder
{
    public function run()
    {
        Package::create([
            'name' => 'Iconnet Basic',
            'description' => '20 Mbps, unlimited',
            'price' => 2509808,
            'cluster' => 'Bali'
        ]);

        Package::create([
            'name' => 'Iconnet Pro',
            'description' => '50 Mbps, unlimited',
            'price' => 67,
            'cluster' => 'Bali'
        ]);
    }
}