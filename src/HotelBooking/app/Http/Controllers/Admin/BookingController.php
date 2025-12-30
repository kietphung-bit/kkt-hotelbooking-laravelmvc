<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\User;
use App\Services\BookingService;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    protected $bookingService;

    public function __construct(BookingService $bookingService)
    {
        $this->bookingService = $bookingService;
    }

    public function index(Request $request)
    {
        $filters = $request->only(['user_id', 'booking_status', 'booking_date_from', 'booking_date_to']);
        $bookings = $this->bookingService->getBookingsWithFilters($filters);
        $customers = User::whereHas('role', function($q) {
            $q->where('RoleCode', 'CUS');
        })->get();
        
        return view('admin.bookings.index', compact('bookings', 'customers', 'filters'));
    }

    public function show(Booking $booking)
    {
        $booking->load(['user', 'bookingDetails.room.roomType']);
        return view('admin.bookings.show', compact('booking'));
    }

    public function changeStatus(Request $request, Booking $booking)
    {
        $request->validate([
            'status' => 'required|in:' . Booking::STATUS_BOOKED . ',' . Booking::STATUS_PAID
        ]);

        try {
            $success = $this->bookingService->changeBookingStatus($booking, $request->status);
            
            if (!$success) {
                return redirect()->back()
                    ->with('error', 'Trạng thái đặt phòng không hợp lệ!');
            }
            
            $statusMessage = match($request->status) {
                Booking::STATUS_BOOKED => 'chờ thanh toán',
                Booking::STATUS_PAID => 'đã thanh toán',
                default => 'không xác định'
            };
            
            return redirect()->route('admin.bookings.index')
                ->with('success', "Cập nhật trạng thái đặt phòng thành '$statusMessage' thành công!");
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Có lỗi xảy ra khi cập nhật trạng thái.');
        }
    }

    public function cancel(Booking $booking)
    {
        try {
            // Chỉ cho phép hủy nếu chưa thanh toán
            if ($booking->BookingStatus === Booking::STATUS_PAID) {
                return redirect()->back()
                    ->with('error', 'Không thể hủy đặt phòng đã thanh toán!');
            }

            // Xóa đặt phòng và các chi tiết liên quan
            $booking->delete();
            
            return redirect()->route('admin.bookings.index')
                ->with('success', 'Hủy đặt phòng thành công!');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Có lỗi xảy ra khi hủy đặt phòng.');
        }
    }
}