<?php

namespace Database\Seeders;

use App\Models\Facilities;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class FacilitiesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $facilities = [
            [
                'name' => 'WiFi',
                'icon' => 'wifi',
                'is_active' => true,
            ],
            [
                'name' => 'Air Conditioner',
                'icon' => 'snowflake',
                'is_active' => true,
            ],
            [
                'name' => 'Television',
                'icon' => 'tv',
                'is_active' => true,
            ],
            [
                'name' => 'Breakfast',
                'icon' => 'coffee',
                'is_active' => true,
            ],
            [
                'name' => 'Swimming Pool',
                'icon' => 'pool',
                'is_active' => true,
            ],
            [
                'name' => 'Gym',
                'icon' => 'dumbbell',
                'is_active' => true,
            ],
            [
                'name' => 'Parking Area',
                'icon' => 'car',
                'is_active' => true,
            ],
            [
                'name' => 'Laundry Service',
                'icon' => 'shirt',
                'is_active' => true,
            ],
            [
                'name' => 'Restaurant',
                'icon' => 'utensils',
                'is_active' => true,
            ],
            [
                'name' => 'Room Service',
                'icon' => 'bell',
                'is_active' => true,
            ],
        ];

        foreach ($facilities as $facility) {
            Facilities::create($facility);
        }
    }
}
