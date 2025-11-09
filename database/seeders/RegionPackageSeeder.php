<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Package;

class RegionPackageSeeder extends Seeder
{
    public function run()
    {
        Package::query()->delete(); // Hapus data lama

        // 🌴 BALI
        Package::create([
            'name' => 'Iconnet Bali Basic',
            'description' => '20 Mbps | Unlimited',
            'price' => 299000,
            'cluster' => 'Bali',
            'features' => ['Unlimited', 'Router Gratis', 'Support 24/7']
        ]);
        Package::create([
            'name' => 'Iconnet Bali Pro',
            'description' => '50 Mbps | Unlimited + Prioritas',
            'price' => 529000,
            'cluster' => 'Bali',
            'features' => ['Unlimited', 'Router Canggih', 'Install Gratis', 'Garansi 1 Tahun']
        ]);
        Package::create([
            'name' => 'Iconnet Bali Ultra',
            'description' => '100 Mbps | Dedicated Line',
            'price' => 849000,
            'cluster' => 'Bali',
            'features' => ['Unlimited', 'Dedicated Line', 'Teknisi Prioritas', 'SLA 99.9%']
        ]);

        // 🏝️ NUSA TENGGARA BARAT
        Package::create([
            'name' => 'Iconnet NTB Basic',
            'description' => '20 Mbps | Unlimited',
            'price' => 279000,
            'cluster' => 'Nusa Tenggara Barat',
            'features' => ['Unlimited', 'Router Gratis', 'Support 24/7']
        ]);
        Package::create([
            'name' => 'Iconnet NTB Pro',
            'description' => '50 Mbps | Unlimited + Prioritas',
            'price' => 499000,
            'cluster' => 'Nusa Tenggara Barat',
            'features' => ['Unlimited', 'Router Canggih', 'Install Gratis', 'Garansi 1 Tahun']
        ]);
        Package::create([
            'name' => 'Iconnet NTB Ultra',
            'description' => '100 Mbps | Dedicated Line',
            'price' => 799000,
            'cluster' => 'Nusa Tenggara Barat',
            'features' => ['Unlimited', 'Dedicated Line', 'Teknisi Prioritas', 'SLA 99.9%']
        ]);

        // 🏝️ NUSA TENGGARA TIMUR
        Package::create([
            'name' => 'Iconnet NTT Basic',
            'description' => '20 Mbps | Unlimited',
            'price' => 269000,
            'cluster' => 'Nusa Tenggara Timur',
            'features' => ['Unlimited', 'Router Gratis', 'Support 24/7']
        ]);
        Package::create([
            'name' => 'Iconnet NTT Pro',
            'description' => '50 Mbps | Unlimited + Prioritas',
            'price' => 479000,
            'cluster' => 'Nusa Tenggara Timur',
            'features' => ['Unlimited', 'Router Canggih', 'Install Gratis', 'Garansi 1 Tahun']
        ]);
        Package::create([
            'name' => 'Iconnet NTT Ultra',
            'description' => '100 Mbps | Dedicated Line',
            'price' => 769000,
            'cluster' => 'Nusa Tenggara Timur',
            'features' => ['Unlimited', 'Dedicated Line', 'Teknisi Prioritas', 'SLA 99.9%']
        ]);

        // 🏙️ JAWA
        Package::create([
            'name' => 'Iconnet Jawa Basic',
            'description' => '20 Mbps | Unlimited',
            'price' => 249000,
            'cluster' => 'Jawa',
            'features' => ['Unlimited', 'Router Gratis', 'Support 24/7']
        ]);
        Package::create([
            'name' => 'Iconnet Jawa Pro',
            'description' => '50 Mbps | Unlimited + Prioritas',
            'price' => 449000,
            'cluster' => 'Jawa',
            'features' => ['Unlimited', 'Router Canggih', 'Install Gratis', 'Garansi 1 Tahun']
        ]);
        Package::create([
            'name' => 'Iconnet Jawa Ultra',
            'description' => '100 Mbps | Dedicated Line',
            'price' => 729000,
            'cluster' => 'Jawa',
            'features' => ['Unlimited', 'Dedicated Line', 'Teknisi Prioritas', 'SLA 99.9%']
        ]);

        // 🌲 KALIMANTAN
        Package::create([
            'name' => 'Iconnet Kalimantan Basic',
            'description' => '20 Mbps | Unlimited',
            'price' => 289000,
            'cluster' => 'Kalimantan',
            'features' => ['Unlimited', 'Router Gratis', 'Support 24/7']
        ]);
        Package::create([
            'name' => 'Iconnet Kalimantan Pro',
            'description' => '50 Mbps | Unlimited + Prioritas',
            'price' => 509000,
            'cluster' => 'Kalimantan',
            'features' => ['Unlimited', 'Router Canggih', 'Install Gratis', 'Garansi 1 Tahun']
        ]);
        Package::create([
            'name' => 'Iconnet Kalimantan Ultra',
            'description' => '100 Mbps | Dedicated Line',
            'price' => 819000,
            'cluster' => 'Kalimantan',
            'features' => ['Unlimited', 'Dedicated Line', 'Teknisi Prioritas', 'SLA 99.9%']
        ]);
    }
}