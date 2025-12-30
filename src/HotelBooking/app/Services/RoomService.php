<?php

namespace App\Services;

use App\Models\Room;
use App\Models\RoomType;
use App\Models\BookingDetail;
use App\Models\Image;
use Carbon\Carbon;

class RoomService
{
    /**
     * Tìm kiếm phòng trống dựa trên ngày nhận phòng, ngày trả phòng và sức chứa
     *
     * @param string $checkIn
     * @param string $checkOut
     * @param int $capacity
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function searchAvailableRooms($checkIn, $checkOut, $capacity)
    {
        // Phân tích ngày
        $checkInDate = Carbon::parse($checkIn);
        $checkOutDate = Carbon::parse($checkOut);

        // Lấy ID phòng không khả dụng (có đặt phòng trùng lặp)
        $unavailableRoomIds = BookingDetail::where(function ($query) use ($checkInDate, $checkOutDate) {
            $query->where(function ($q) use ($checkInDate, $checkOutDate) {
                // Nghiệp vụ: đặt phòng hiện tại trùng với ngày yêu cầu
                $q->where('CheckinDate', '<', $checkOutDate)
                  ->where('CheckoutDate', '>', $checkInDate);
            });
        })->pluck('RoomID')->toArray();

        // Truy vấn các phòng trống
        return Room::with(['roomType', 'images'])
            ->where('RoomStatus', Room::STATUS_AVAILABLE)
            ->where('MaxCapacity', '>=', $capacity)
            ->whereNotIn('RoomID', $unavailableRoomIds)
            ->orderBy('CurrentPrice', 'asc')
            ->get();
    }

    /**
     * Lấy phòng theo ID với kiểm tra khả dụng
     *
     * @param int $roomId
     * @param string|null $checkIn
     * @param string|null $checkOut
     * @return array
     */
    public function getRoomWithAvailability($roomId, $checkIn = null, $checkOut = null)
    {
        $room = Room::with('roomType')->findOrFail($roomId);
        $isAvailable = true;

        if ($checkIn && $checkOut) {
            $checkInDate = Carbon::parse($checkIn);
            $checkOutDate = Carbon::parse($checkOut);

            // Kiểm tra xem phòng có đặt phòng trùng lặp không
            $hasOverlap = BookingDetail::where('RoomID', $roomId)
                ->where(function ($query) use ($checkInDate, $checkOutDate) {
                    $query->where('CheckinDate', '<', $checkOutDate)
                          ->where('CheckoutDate', '>', $checkInDate);
                })
                ->exists();

            $isAvailable = !$hasOverlap && $room->RoomStatus === Room::STATUS_AVAILABLE;
        }

        return [
            'room' => $room,
            'available' => $isAvailable
        ];
    }

    /**
     * Tính giá phòng cho khoảng thời gian đã cho
     *
     * @param Room $room
     * @param string $checkIn
     * @param string $checkOut
     * @return array
     */
    public function calculateRoomPrice(Room $room, $checkIn, $checkOut)
    {
        $checkInDate = Carbon::parse($checkIn);
        $checkOutDate = Carbon::parse($checkOut);
        $nights = $checkInDate->diffInDays($checkOutDate);
        $totalPrice = $nights * $room->CurrentPrice;

        return [
            'nights' => $nights,
            'price_per_night' => $room->CurrentPrice,
            'total_price' => $totalPrice
        ];
    }

    /**
     * Lấy các loại phòng nổi bật với một phòng đại diện cho mỗi loại
     * Sử dụng cho giao diện mặc định trang chủ - hiển thị các loại phòng riêng biệt
     *
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getFeaturedRoomTypes()
    {
        // Lấy tất cả các loại phòng theo giá cơ bản tăng dần
        $roomTypes = RoomType::orderBy('BasePrice', 'asc')->get();
        
        // Với mỗi loại phòng, gán một phòng đại diện có sẵn
        $featuredRooms = collect();
        
        foreach ($roomTypes as $roomType) {
            $representativeRoom = Room::with(['roomType', 'images'])
                ->where('RoomTypeID', $roomType->RoomTypeID)
                ->where('RoomStatus', Room::STATUS_AVAILABLE)
                ->orderBy('CurrentPrice', 'asc')
                ->first();
            
            if ($representativeRoom) {
                $featuredRooms->push($representativeRoom);
            }
        }
        
        return $featuredRooms;
    }

    /**
     * Lấy tất cả các phòng sẵn sàng (Trạng thái = 'Sẵn sàng')
     * Sử dụng để hiển thị tất cả các phòng trên trang chủ
     *
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getAllAvailableRooms()
    {
        return Room::with(['roomType', 'images'])
            ->where('RoomStatus', Room::STATUS_AVAILABLE)
            ->orderBy('FloorNum', 'asc')
            ->orderBy('CurrentPrice', 'asc')
            ->get();
    }

    /**
     * Tạo mã phòng duy nhất (PH + 8 chữ số ngẫu nhiên)
     */
    public function generateRoomCode(): string
    {
        do {
            $randomNumber = str_pad(mt_rand(0, 99999999), 8, '0', STR_PAD_LEFT);
            $roomCode = 'PH' . $randomNumber;
        } while (Room::where('RoomCode', $roomCode)->exists());
        
        return $roomCode;
    }

    /**
     * Tạo phòng mới với mã phòng và tính giá hợp lệ
     * Quy tắc nghiệp vụ: Tự động tạo 4 bản ghi ảnh mặc định
     * 
     * @param array $data
     * @return array ['room' => Room, 'warning' => string]
     */
    public function createRoom(array $data): array
    {
        $roomType = RoomType::findOrFail($data['room_type_id']);
        
        $room = Room::create([
            'RoomCode' => $this->generateRoomCode(),
            'FloorNum' => $data['floor_num'],
            'CurrentPrice' => $data['current_price'] ?? $roomType->BasePrice,
            'MaxCapacity' => $data['max_capacity'] ?? $roomType->BaseCapacity,
            'RoomStatus' => $data['room_status'] ?? Room::STATUS_AVAILABLE,
            'RoomTypeID' => $data['room_type_id'],
        ]);

        // Tạo 4 ảnh mặc định cho phòng (Quy tắc nghiệp vụ)
        for ($i = 1; $i <= 4; $i++) {
            Image::create([
                'ImageURL' => '/images/rooms/default.jpg',
                'RoomID' => $room->RoomID,
            ]);
        }

        return [
            'room' => $room,
            'warning' => 'Phòng đã được tạo thành công. Ảnh mặc định đã được gán. Vui lòng cập nhật ảnh phòng.'
        ];
    }

    /**
     * Cập nhật thông tin phòng
     */
    public function updateRoom(Room $room, array $data): Room
    {
        $roomType = RoomType::findOrFail($data['room_type_id']);
        
        $updateData = [
            'FloorNum' => $data['floor_num'],
            'CurrentPrice' => $data['current_price'] ?? $roomType->BasePrice,
            'MaxCapacity' => $data['max_capacity'] ?? $roomType->BaseCapacity,
            'RoomStatus' => $data['room_status'],
            'RoomTypeID' => $data['room_type_id'],
        ];

        $room->update($updateData);
        
        return $room->fresh();
    }

    /**
     * Thay đổi trạng thái phòng (Sẵn sàng, Đang sử dụng, Bảo trì)
     */
    public function changeRoomStatus(Room $room, string $status): bool
    {
        $validStatuses = [
            Room::STATUS_AVAILABLE,
            Room::STATUS_OCCUPIED,
            Room::STATUS_MAINTENANCE
        ];

        if (!in_array($status, $validStatuses)) {
            return false;
        }

        $room->update(['RoomStatus' => $status]);
        
        return true;
    }

    /**
     * Lấy phòng với các bộ lọc tùy chọn: floor_num, room_status, room_type_id
     */
    public function getRoomsWithFilters(array $filters = [])
    {
        $query = Room::with('roomType');

        if (isset($filters['floor_num'])) {
            $query->where('FloorNum', $filters['floor_num']);
        }

        if (isset($filters['room_status'])) {
            $query->where('RoomStatus', $filters['room_status']);
        }

        if (isset($filters['room_type_id'])) {
            $query->where('RoomTypeID', $filters['room_type_id']);
        }

        return $query->orderBy('FloorNum', 'asc')
                    ->orderBy('RoomCode', 'asc')
                    ->get();
    }
}