<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Role;
use App\Models\Room;
use App\Models\Booking;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        // Thống kê người dùng
        $userCount = User::count();
        $adminCount = User::whereHas('role', function($q) {
            $q->where('RoleCode', 'ADM');
        })->count();
        $staffCount = User::whereHas('role', function($q) {
            $q->where('RoleCode', 'EMP');
        })->count();
        $customerCount = User::whereHas('role', function($q) {
            $q->where('RoleCode', 'CUS');
        })->count();

        // Thống kê phòng
        $totalRooms = Room::count();
        $availableRooms = Room::where('RoomStatus', 'Sẵn sàng')->count();
        $occupiedRooms = Room::where('RoomStatus', 'Đã cho thuê')->count();
        $maintenanceRooms = Room::where('RoomStatus', 'Đang bảo trì')->count();

        // Thống kê đặt phòng
        $totalBookings = Booking::count();

        // Đặt phòng gần đây (5 cái mới nhất)
        $recentBookings = Booking::with(['user', 'bookingDetails.room'])
            ->orderBy('BookingDate', 'desc')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'userCount', 
            'adminCount', 
            'staffCount', 
            'customerCount',
            'totalRooms',
            'availableRooms',
            'occupiedRooms',
            'maintenanceRooms',
            'totalBookings',
            'recentBookings'
        ));
    }
}