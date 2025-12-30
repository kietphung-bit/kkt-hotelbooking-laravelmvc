<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BookingDetail extends Model
{
    protected $primaryKey = 'BDID';
    
    protected $fillable = [
        'BookingID',
        'RoomID',
        'CustomerNumber',
        'CheckinDate',
        'CheckoutDate',
        'UnitPrice'
    ];
    
    protected function casts(): array
    {
        return [
            'CheckinDate' => 'date',
            'CheckoutDate' => 'date',
            'UnitPrice' => 'decimal:2'
        ];
    }
    
    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class, 'BookingID');
    }
    
    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class, 'RoomID');
    }
    
    public function calculateTotalDays(): int
    {
        return $this->CheckinDate->diffInDays($this->CheckoutDate);
    }
    
    public function calculateTotalPrice(): float
    {
        $days = $this->calculateTotalDays();
        return $days * $this->UnitPrice;
    }
}