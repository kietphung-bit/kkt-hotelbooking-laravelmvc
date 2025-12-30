<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RoomType extends Model
{
    protected $primaryKey = 'RoomTypeID';
    
    protected $fillable = [
        'RoomTypeName',
        'BaseCapacity',
        'BasePrice'
    ];
    
    protected function casts(): array
    {
        return [
            'BasePrice' => 'decimal:2'
        ];
    }
    
    public function rooms(): HasMany
    {
        return $this->hasMany(Room::class, 'RoomTypeID');
    }
}