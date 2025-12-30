<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Image extends Model
{
    protected $table = 'images';
    protected $primaryKey = 'ImageID';
    
    protected $fillable = [
        'ImageURL',
        'RoomID'
    ];

    /**
     * Trả về phòng sở hữu hình ảnh
     */
    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class, 'RoomID', 'RoomID');
    }
}
