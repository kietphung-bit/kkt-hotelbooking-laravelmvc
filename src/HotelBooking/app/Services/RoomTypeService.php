<?php

namespace App\Services;

use App\Models\RoomType;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Exception;

class RoomTypeService
{
    /**
     * Lấy tất cả các loại phòng
     */
    public function getAllRoomTypes(): Collection
    {
        return RoomType::orderBy('RoomTypeName')->get();
    }

    /**
     * Lấy loại phòng theo ID
     */
    public function getRoomTypeById(int $id): ?RoomType
    {
        return RoomType::find($id);
    }

    /**
     * Tạo loại phòng mới
     */
    public function createRoomType(array $data): RoomType
    {
        DB::beginTransaction();
        
        try {
            // Kiểm tra xem tên loại phòng đã tồn tại chưa
            if (RoomType::where('RoomTypeName', $data['RoomTypeName'])->exists()) {
                throw new Exception('Tên loại phòng đã tồn tại.');
            }

            $roomType = RoomType::create([
                'RoomTypeName' => $data['RoomTypeName'],
                'BaseCapacity' => $data['BaseCapacity'],
                'BasePrice' => $data['BasePrice']
            ]);

            DB::commit();
            return $roomType;

        } catch (Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Cập nhật loại phòng
     */
    public function updateRoomType(int $id, array $data): RoomType
    {
        DB::beginTransaction();
        
        try {
            $roomType = RoomType::findOrFail($id);

            // Kiểm tra xem tên loại phòng đã tồn tại chưa (ngoại trừ bản ghi hiện tại)
            if (RoomType::where('RoomTypeName', $data['RoomTypeName'])
                       ->where('RoomTypeID', '!=', $id)
                       ->exists()) {
                throw new Exception('Tên loại phòng đã tồn tại.');
            }

            $roomType->update([
                'RoomTypeName' => $data['RoomTypeName'],
                'BaseCapacity' => $data['BaseCapacity'],
                'BasePrice' => $data['BasePrice']
            ]);

            DB::commit();
            return $roomType;

        } catch (Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Xóa loại phòng
     */
    public function deleteRoomType(int $id): bool
    {
        DB::beginTransaction();
        
        try {
            $roomType = RoomType::findOrFail($id);

            // Kiểm tra xem loại phòng có đang được sử dụng bởi phòng nào không
            if ($roomType->rooms()->exists()) {
                throw new Exception('Không thể xóa loại phòng này vì đang có phòng sử dụng.');
            }

            $roomType->delete();

            DB::commit();
            return true;

        } catch (Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Lấy loại phòng với số lượng phòng tương ứng
     */
    public function getRoomTypesWithRoomCount(): Collection
    {
        return RoomType::withCount('rooms')
                      ->orderBy('RoomTypeName')
                      ->get();
    }

    /**
     * Kiểm tra xem tên loại phòng có duy nhất hay không
     */
    public function isRoomTypeNameUnique(string $name, ?int $excludeId = null): bool
    {
        $query = RoomType::where('RoomTypeName', $name);
        
        if ($excludeId) {
            $query->where('RoomTypeID', '!=', $excludeId);
        }
        
        return !$query->exists();
    }
}