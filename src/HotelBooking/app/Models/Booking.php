<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Booking extends Model
{
    protected $primaryKey = 'BookingID';
    
    // Ràng buộc trạng thái đặt phòng
    const STATUS_BOOKED = 'Đã đặt';
    const STATUS_PAID = 'Đã thanh toán';
    const STATUS_CANCELLED = 'Đã hủy';
    
    const PAYMENT_CASH = 'Tại quầy';
    const PAYMENT_DEBIT = 'Thẻ ghi nợ';
    const PAYMENT_CREDIT = 'Thẻ tín dụng';
    const PAYMENT_EWALLET = 'Ví điện tử';
    
    protected $fillable = [
        'BookingCode',
        'BookingDate',
        'TotalPrice',
        'PaymentMethod',
        'PaymentDate',
        'BookingStatus',
        'UserID'
    ];
    
    protected function casts(): array
    {
        return [
            'BookingDate' => 'date',
            'PaymentDate' => 'date',
            'TotalPrice' => 'decimal:2'
        ];
    }
    
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'UserID');
    }
    
    public function bookingDetails(): HasMany
    {
        return $this->hasMany(BookingDetail::class, 'BookingID');
    }
    
    public static function generateBookingCode(): string
    {
        do {
            $randomNumber = str_pad(mt_rand(0, 99999999), 8, '0', STR_PAD_LEFT);
            $bookingCode = 'DD' . $randomNumber;
        } while (static::where('BookingCode', $bookingCode)->exists());
        
        return $bookingCode;
    }
}