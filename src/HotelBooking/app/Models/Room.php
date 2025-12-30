<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Room extends Model
{
    protected $primaryKey = 'RoomID';
    
    // Ràng buộc trạng thái phòng
    const STATUS_AVAILABLE = 'Sẵn sàng';
    const STATUS_OCCUPIED = 'Đã cho thuê';
    const STATUS_MAINTENANCE = 'Bảo trì';
    
    protected $fillable = [
        'RoomCode',
        'FloorNum',
        'CurrentPrice',
        'MaxCapacity',
        'RoomStatus',
        'RoomTypeID'
    ];
    
    protected function casts(): array
    {
        return [
            'CurrentPrice' => 'decimal:2'
        ];
    }
    
    public function roomType(): BelongsTo
    {
        return $this->belongsTo(RoomType::class, 'RoomTypeID');
    }
    
    public function bookingDetails(): HasMany
    {
        return $this->hasMany(BookingDetail::class, 'RoomID');
    }
    
    public function images(): HasMany
    {
        return $this->hasMany(Image::class, 'RoomID', 'RoomID');
    }
    
    public static function generateRoomCode(): string
    {
        do {
            $randomNumber = str_pad(mt_rand(0, 99999999), 8, '0', STR_PAD_LEFT);
            $roomCode = 'PH' . $randomNumber;
        } while (static::where('RoomCode', $roomCode)->exists());
        
        return $roomCode;
    }
}