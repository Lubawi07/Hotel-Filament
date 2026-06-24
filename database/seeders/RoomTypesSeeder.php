<?php

namespace Database\Seeders;

use App\Models\room_types;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RoomTypesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        room_types::insert([
            [
                'type' => 'Standar',
                'capacity' => '2',
                'description' => 'Kamar nyaman yang dirancang untuk kebutuhan menginap sehari-hari. Dilengkapi dengan fasilitas standar seperti AC, televisi, akses Wi-Fi, kamar mandi pribadi, dan tempat tidur yang nyaman untuk menunjang kenyamanan tamu.',
                'created_at' => now(),
                'updated_at' => now()
            ],

            [
                'type' => 'Deluxe',
                'capacity' => '3',
                'description' => 'Kamar dengan ukuran lebih luas dan fasilitas yang lebih lengkap dibandingkan tipe Standard. Dilengkapi dengan furnitur premium, area duduk, meja kerja, serta fasilitas tambahan untuk memberikan pengalaman menginap yang lebih nyaman.',
                'created_at' => now(),
                'updated_at' => now()
            ],

            [
                'type' => 'Suite',
                'capacity' => '4',
                'description' => 'Tipe kamar premium yang menawarkan kenyamanan dan privasi maksimal. Memiliki area tidur dan ruang tamu terpisah, desain interior yang elegan, fasilitas eksklusif, serta ruang yang lebih luas untuk pengalaman menginap terbaik.',
                'created_at' => now(),
                'updated_at' => now()
            ]
        ]);
    }
}
