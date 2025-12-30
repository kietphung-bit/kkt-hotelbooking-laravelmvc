<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Role extends Model
{
    protected $primaryKey = 'RoleID';
    
    public function getRouteKeyName()
    {
        return 'RoleID';
    }
    
    protected $fillable = [
        'RoleCode',
        'RoleName'
    ];
    
    public function users(): HasMany
    {
        return $this->hasMany(User::class, 'RoleID');
    }
    
    // Helper methods cho việc kiểm tra vai trò
    public static function getAdminRole()
    {
        return static::where('RoleCode', 'ADM')->first();
    }
    
    public static function getEmployeeRole()
    {
        return static::where('RoleCode', 'EMP')->first();
    }
    
    public static function getCustomerRole()
    {
        return static::where('RoleCode', 'CUS')->first();
    }
}
