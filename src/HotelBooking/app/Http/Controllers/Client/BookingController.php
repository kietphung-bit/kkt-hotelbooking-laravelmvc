<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreBookingRequest;
use App\Services\BookingService;
use App\Services\RoomService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class BookingController extends Controller
{
    use AuthorizesRequests;

    protected $bookingService;
    protected $roomService;

    public function __construct(BookingService $bookingService, RoomService $roomService)
    {
        // // Protect all methods with auth and customer role middleware
        // $this->middleware(['auth', function ($request, $next) {
        //     $user = Auth::user();
        //     if (!$user->role || $user->role->RoleCode !== 'CUS') {
        //         abort(403, 'Chỉ khách hàng mới có thể thực hiện chức năng này.');
        //     }
        //     return $next($request);
        // }]);
        
        $this->bookingService = $bookingService;
        $this->roomService = $roomService;
    }

    /**
     * Lưu đặt phòng mới
     */
    public function store(StoreBookingRequest $request)
    {
        try {
            $bookingData = $request->getBookingData();
            $user = Auth::user();

            // Nghiệp vụ: sử dụng BookingService để tạo đặt phòng cho khách hàng
            $booking = $this->bookingService->createClientBooking($user, $bookingData);

            return redirect()->route('client.booking-history')
                ->with('success', 'Đặt phòng thành công! Mã đặt phòng: ' . $booking->BookingCode);
                
        } catch (\Exception $e) {
            return back()->withInput()
                ->withErrors(['booking' => $e->getMessage()]);
        }
    }

    /**
     * Hiển thị lịch sử đặt phòng cho khách hàng đã xác thực
     */
    public function history()
    {
        $user = Auth::user();
        
        try {
            $bookings = $this->bookingService->getBookingsWithFilters([
                'user_id' => $user->UserID
            ]);

            return view('client.booking-history', compact('bookings'));
            
        } catch (\Exception $e) {
            return view('client.booking-history', ['bookings' => collect()])
                ->withErrors(['error' => 'Không thể tải lịch sử đặt phòng.']);
        }
    }

    /**
     * Hiển thị chi tiết đặt phòng
     */
    public function show($id)
    {
        // Xác thực ID là số
        if (!is_numeric($id) || $id <= 0) {
            return redirect()->route('client.booking-history')
                ->withErrors(['error' => 'ID đặt phòng không hợp lệ.']);
        }
        
        try {
            // Đầu tiên, lấy thông tin đặt phòng mà không lọc theo người dùng
            $booking = $this->bookingService->getBookingById($id);

            if (!$booking) {
                return redirect()->route('client.booking-history')
                    ->withErrors(['error' => 'Không tìm thấy thông tin đặt phòng.']);
            }

            // Kiểm tra quyền truy cập sử dụng policy (bảo vệ IDOR)
            $this->authorize('view', $booking);

            return view('client.booking-details', compact('booking'));
            
        } catch (\Illuminate\Auth\Access\AuthorizationException $e) {
            return redirect()->route('client.booking-history')
                ->withErrors(['error' => 'Bạn không có quyền xem đặt phòng này.']);
        } catch (\Exception $e) {
            \Log::error('Error viewing booking details', [
                'booking_id' => $id,
                'user_id' => auth()->id(),
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return redirect()->route('client.booking-history')
                ->withErrors(['error' => 'Không thể tải thông tin đặt phòng. Lỗi: ' . $e->getMessage()]);
        }
    }
    public function cancel($id)
    {
        // Xác thực ID là số
        if (!is_numeric($id) || $id <= 0) {
            return redirect()->route('client.booking-history')
                ->withErrors(['error' => 'ID đặt phòng không hợp lệ.']);
        }
        
        try {
            // Đầu tiên, lấy thông tin đặt phòng mà không lọc theo người dùng
            $booking = $this->bookingService->getBookingById($id);

            if (!$booking) {
                return redirect()->route('client.booking-history')
                    ->withErrors(['error' => 'Không tìm thấy thông tin đặt phòng.']);
            }

            // Kiểm tra quyền truy cập sử dụng policy (bảo vệ IDOR)
            $this->authorize('cancel', $booking);

            // Hủy đặt phòng với kiểm tra nghiệp vụ
            $this->bookingService->cancelBooking($booking);

            \Log::info('Booking cancelled successfully', [
                'booking_id' => $booking->BookingID,
                'booking_code' => $booking->BookingCode,
                'user_id' => auth()->id()
            ]);

            return redirect()->route('client.booking-history')
                ->with('success', 'Hủy đặt phòng thành công.');
            
        } catch (\Illuminate\Auth\Access\AuthorizationException $e) {
            \Log::warning('Unauthorized booking cancellation attempt', [
                'booking_id' => $id,
                'user_id' => auth()->id()
            ]);
            return redirect()->route('client.booking-history')
                ->withErrors(['error' => 'Bạn không có quyền hủy đặt phòng này.']);
        } catch (\Exception $e) {
            \Log::error('Error cancelling booking', [
                'booking_id' => $id,
                'user_id' => auth()->id(),
                'error' => $e->getMessage()
            ]);
            return redirect()->route('client.booking-history')
                ->withErrors(['error' => $e->getMessage()]);
        }
    }
}