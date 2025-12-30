<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Show employee dashboard
     */
    public function index()
    {
        $user = Auth::user();
        
        // Thống kê cơ bản cho bảng điều khiển nhân viên
        $totalBookings = \App\Models\Booking::count();
        $todayBookings = \App\Models\Booking::whereDate('BookingDate', today())->count();
        $pendingCheckIns = \App\Models\Booking::where('BookingStatus', 'Đã đặt')->count();
        $occupiedRooms = \App\Models\Room::where('RoomStatus', 'Đã cho thuê')->count();
        
        return view('employee.dashboard', compact(
            'user', 
            'totalBookings', 
            'todayBookings', 
            'pendingCheckIns', 
            'occupiedRooms'
        ));
    }
}