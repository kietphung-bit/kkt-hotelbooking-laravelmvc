<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\RoomType;

class RoomTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Tạo các loại phòng với thông tin tiếng Việt
        RoomType::create([
            'RoomTypeName' => 'Phòng Đơn Standard',
            'BaseCapacity' => 1,
            'BasePrice' => 500000.00, // 500,000 VND
        ]);

        RoomType::create([
            'RoomTypeName' => 'Phòng Đôi Standard',
            'BaseCapacity' => 2,
            'BasePrice' => 800000.00, // 800,000 VND
        ]);

        RoomType::create([
            'RoomTypeName' => 'Phòng Deluxe',
            'BaseCapacity' => 2,
            'BasePrice' => 1200000.00, // 1,200,000 VND
        ]);

        RoomType::create([
            'RoomTypeName' => 'Phòng Superior',
            'BaseCapacity' => 3,
            'BasePrice' => 1500000.00, // 1,500,000 VND
        ]);

        RoomType::create([
            'RoomTypeName' => 'Phòng Suite',
            'BaseCapacity' => 4,
            'BasePrice' => 2500000.00, // 2,500,000 VND
        ]);

        RoomType::create([
            'RoomTypeName' => 'Phòng Presidential Suite',
            'BaseCapacity' => 6,
            'BasePrice' => 5000000.00, // 5,000,000 VND
        ]);
    }
}