<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\User;
use App\Services\BookingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class BookingProcessingController extends Controller
{
    protected $bookingService;

    public function __construct(BookingService $bookingService)
    {
        $this->bookingService = $bookingService;
    }

    /**
     * Hiển thị trang tìm kiếm và quản lý đặt phòng
     */
    public function index(Request $request)
    {
        $bookings = collect();
        $searchTerm = $request->get('search');
        
        if ($searchTerm) {
            // Tìm kiếm theo Mã đặt phòng hoặc Số điện thoại người dùng
            $bookings = Booking::with(['user', 'bookingDetails.room.roomType'])
                ->where(function ($query) use ($searchTerm) {
                    $query->where('BookingCode', 'LIKE', "%{$searchTerm}%")
                          ->orWhereHas('user', function ($q) use ($searchTerm) {
                              $q->where('UserPhone', 'LIKE', "%{$searchTerm}%");
                          });
                })
                ->orderBy('BookingDate', 'desc')
                ->get();
        } else {
            // Hiển thị các đặt phòng gần đây theo mặc định
            $bookings = Booking::with(['user', 'bookingDetails.room.roomType'])
                ->orderBy('BookingDate', 'desc')
                ->limit(20)
                ->get();
        }
        
        return view('employee.booking-processing', compact('bookings', 'searchTerm'));
    }

    /**
     * Hiển thị chi tiết đặt phòng cụ thể
     */
    public function show($id)
    {
        $booking = Booking::with(['user', 'bookingDetails.room.roomType'])->findOrFail($id);
        
        return view('employee.booking-detail', compact('booking'));
    }

    /**
     * Xử lý check-in
     */
    public function checkin(Request $request, $id)
    {
        try {
            $booking = Booking::with(['bookingDetails.room'])->findOrFail($id);
            
            // Xác thực trạng thái đặt phòng có thể check-in
            if ($booking->BookingStatus !== 'Đã đặt') {
                return back()->withErrors(['error' => 'Đặt phòng này không thể check-in. Trạng thái hiện tại: ' . $booking->BookingStatus]);
            }
            
            DB::transaction(function () use ($booking) {
                // Cập nhật trạng thái đặt phòng thành đã nhận phòng (sử dụng trạng thái hiện tại)
                // Lưu ý: Chúng ta có thể thêm trạng thái "Đã nhận phòng" vào enum nếu cần
                $booking->update([
                    'BookingStatus' => 'Đã đặt', // Giữ nguyên là đã đặt hiện tại
                    // Có thể thêm trường CheckInDate riêng hoặc sử dụng trạng thái khác
                ]);
                
                // Đảm bảo các phòng được đánh dấu là đã đặt
                foreach ($booking->bookingDetails as $detail) {
                    $detail->room->update([
                        'RoomStatus' => 'Đã đặt'
                    ]);
                }
            });
            
            return back()->with('success', 'Check-in thành công cho đặt phòng: ' . $booking->BookingCode);
            
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Có lỗi xảy ra khi check-in: ' . $e->getMessage()]);
        }
    }

    /**
     * Xử lý check-out
     */
    public function checkout(Request $request, $id)
    {
        $request->validate([
            'extra_charges' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string|max:500'
        ], [
            'extra_charges.numeric' => 'Phí phát sinh phải là số.',
            'extra_charges.min' => 'Phí phát sinh không được âm.',
            'notes.max' => 'Ghi chú không được quá 500 ký tự.'
        ]);
        
        try {
            $booking = Booking::with(['bookingDetails.room'])->findOrFail($id);
            
            // Xác thực đặt phòng có thể check-out
            if ($booking->BookingStatus === 'Đã thanh toán') {
                return back()->withErrors(['error' => 'Đặt phòng này đã được thanh toán và check-out rồi.']);
            }
            
            DB::transaction(function () use ($booking, $request) {
                $extraCharges = $request->get('extra_charges', 0);
                $originalTotal = $booking->TotalPrice;
                $newTotal = $originalTotal + $extraCharges;
                
                // Cập nhật trạng thái đặt phòng thành đã thanh toán và đặt ngày thanh toán
                $booking->update([
                    'BookingStatus' => 'Đã thanh toán',
                    'PaymentDate' => now()->toDateString(),
                    'TotalPrice' => $newTotal
                ]);
                
                // Cập nhật tất cả các phòng trở lại trạng thái sẵn sàng
                foreach ($booking->bookingDetails as $detail) {
                    $detail->room->update([
                        'RoomStatus' => 'Sẵn sàng'
                    ]);
                }
            });
            
            return back()->with('success', 'Check-out thành công cho đặt phòng: ' . $booking->BookingCode . 
                               ($request->get('extra_charges') > 0 ? 
                               '. Đã cộng thêm phí phát sinh: ' . number_format($request->get('extra_charges'), 0, ',', '.') . 'đ' : ''));
            
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Có lỗi xảy ra khi check-out: ' . $e->getMessage()]);
        }
    }

    /**
     * Cập nhật trạng thái đặt phòng (cho các thay đổi trạng thái chung)
     */
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:Đã đặt,Đã thanh toán',
        ], [
            'status.required' => 'Vui lòng chọn trạng thái.',
            'status.in' => 'Trạng thái không hợp lệ.'
        ]);
        
        try {
            $booking = Booking::findOrFail($id);
            
            $success = $this->bookingService->changeBookingStatus($booking, $request->status);
            
            if ($success) {
                return back()->with('success', 'Cập nhật trạng thái thành công.');
            } else {
                return back()->withErrors(['error' => 'Không thể cập nhật trạng thái.']);
            }
            
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Có lỗi xảy ra: ' . $e->getMessage()]);
        }
    }
}