<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Room;
use App\Models\RoomType;
use App\Models\Image;

class RoomSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Lấy các room types
        $standardSingle = RoomType::where('RoomTypeName', 'Phòng Đơn Standard')->first();
        $standardDouble = RoomType::where('RoomTypeName', 'Phòng Đôi Standard')->first();
        $deluxe = RoomType::where('RoomTypeName', 'Phòng Deluxe')->first();
        $superior = RoomType::where('RoomTypeName', 'Phòng Superior')->first();
        $suite = RoomType::where('RoomTypeName', 'Phòng Suite')->first();

        // Tạo rooms cho tầng 1 (Standard rooms)
        for ($i = 1; $i <= 10; $i++) {
            $roomType = ($i % 2 == 0) ? $standardDouble : $standardSingle;
            $room = Room::create([
                'RoomCode' => $this->generateRoomCode(),
                'FloorNum' => 1,
                'CurrentPrice' => $roomType->BasePrice,
                'MaxCapacity' => $roomType->BaseCapacity,
                'RoomStatus' => Room::STATUS_AVAILABLE, // Using model constant
                'RoomTypeID' => $roomType->RoomTypeID,
            ]);
            $this->createRoomImages($room->RoomID);
        }

        // Tạo rooms cho tầng 2 (Deluxe rooms)
        for ($i = 1; $i <= 8; $i++) {
            $room = Room::create([
                'RoomCode' => $this->generateRoomCode(),
                'FloorNum' => 2,
                'CurrentPrice' => $deluxe->BasePrice,
                'MaxCapacity' => $deluxe->BaseCapacity,
                'RoomStatus' => Room::STATUS_AVAILABLE, // Using model constant
                'RoomTypeID' => $deluxe->RoomTypeID,
            ]);
            $this->createRoomImages($room->RoomID);
        }

        // Tạo rooms cho tầng 3 (Superior rooms)
        for ($i = 1; $i <= 6; $i++) {
            $room = Room::create([
                'RoomCode' => $this->generateRoomCode(),
                'FloorNum' => 3,
                'CurrentPrice' => $superior->BasePrice,
                'MaxCapacity' => $superior->BaseCapacity,
                'RoomStatus' => Room::STATUS_AVAILABLE, // Using model constant
                'RoomTypeID' => $superior->RoomTypeID,
            ]);
            $this->createRoomImages($room->RoomID);
        }

        // Tạo rooms cho tầng 4 (Suite rooms)
        for ($i = 1; $i <= 4; $i++) {
            $room = Room::create([
                'RoomCode' => $this->generateRoomCode(),
                'FloorNum' => 4,
                'CurrentPrice' => $suite->BasePrice,
                'MaxCapacity' => $suite->BaseCapacity,
                'RoomStatus' => Room::STATUS_AVAILABLE, // Using model constant
                'RoomTypeID' => $suite->RoomTypeID,
            ]);
            $this->createRoomImages($room->RoomID);
        }

        // Tạo 1 room đang bảo trì để test
        $room = Room::create([
            'RoomCode' => $this->generateRoomCode(),
            'FloorNum' => 1,
            'CurrentPrice' => $standardSingle->BasePrice,
            'MaxCapacity' => $standardSingle->BaseCapacity,
            'RoomStatus' => Room::STATUS_MAINTENANCE, // Using model constant
            'RoomTypeID' => $standardSingle->RoomTypeID,
        ]);
        $this->createRoomImages($room->RoomID);
    }

    /**
     * Khởi tạo Room Code (PH + 8 chữ số ngẫu nhiên) theo quy tắc nghiệp vụ
     * Định dạng theo mẫu: PH00000101
     */
    private function generateRoomCode(): string
    {
        do {
            $randomNumber = str_pad(mt_rand(0, 99999999), 8, '0', STR_PAD_LEFT);
            $roomCode = 'PH' . $randomNumber;
        } while (Room::where('RoomCode', $roomCode)->exists());
        
        return $roomCode;
    }

    /**
     * Tạo 4 bản ghi ảnh mặc định cho một phòng
     * Theo quy tắc nghiệp vụ: Tạo 4 ảnh cho mỗi phòng với đường dẫn mặc định
     */
    private function createRoomImages(int $roomId): void
    {
        for ($i = 1; $i <= 4; $i++) {
            Image::create([
                'ImageURL' => '/images/rooms/default.jpg',
                'RoomID' => $roomId,
            ]);
        }
    }
}