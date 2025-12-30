<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $primaryKey = 'UserID';
    protected $table = 'users';
    
    // Ràng buộc giá trị giới tính
    const GENDER_MALE = 'Nam';
    const GENDER_FEMALE = 'Nữ';
    const GENDER_OTHER = 'Khác';

    public function getRouteKeyName()
    {
        return 'UserID';
    }

    public function getAuthIdentifierName()
    {
        return 'UserID'; // Sử dụng khóa chính làm định danh xác thực
    }
    
    public function getAuthPassword()
    {
        return $this->UserPassword;
    }
    
    public function getAuthPasswordName()
    {
        return 'UserPassword';
    }

    protected $fillable = [
        'UserCode',
        'UserName',
        'UserGender', 
        'UserBirthDate',
        'UserAddress',
        'UserPhone',
        'UserEmail',
        'UserPassword',
        'AvatarURL',
        'RoleID',
        'Avatar',
        'google_id',
        'is_google_user',
        'password_changed'
    ];

    protected $hidden = [
        'UserPassword',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'EmailVerifiedAt' => 'datetime',
            'UserPassword' => 'hashed',
            'UserBirthDate' => 'date',
            'is_google_user' => 'boolean',
            'password_changed' => 'boolean'
        ];
    }

    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class, 'RoleID');
    }
    
    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class, 'UserID');
    }
    
    public static function generateUserCode($roleCode): string
    {
        $prefix = match($roleCode) {
            'ADM' => 'AD', // Quản trị viên sử dụng tiền tố ADM
            'EMP' => 'NV', // Nhân viên sử dụng tiền tố NV
            'CUS' => 'KH', // Khách hàng sử dụng tiền tố KH
            default => 'KH'
        };
        
        $randomNumber = str_pad(mt_rand(0, 99999999), 8, '0', STR_PAD_LEFT);
        return $prefix . $randomNumber;
    }
}
