<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Services\RoomService;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    protected $roomService;

    public function __construct(RoomService $roomService)
    {
        $this->roomService = $roomService;
    }

    /**
     * Hiển thị trang chủ với danh sách phòng
     * Chế độ mặc định (Không tìm kiếm): Hiển thị các loại phòng riêng biệt với MỘT phòng đại diện mỗi loại
     * Chế độ tìm kiếm (Có tham số): Hiển thị các phòng khả dụng đã lọc
     */
    public function index(Request $request)
    {
        $rooms = collect();
        $pageTitle = 'Các loại phòng nổi bật';
        $isSearchMode = false;
        
        // Kiểm tra nếu có tham số tìm kiếm
        if ($request->has(['checkin', 'checkout', 'guests'])) {
            // Xác thực tham số tìm kiếm
            $request->validate([
                'checkin' => 'required|date|after_or_equal:today',
                'checkout' => 'required|date|after:checkin',
                'guests' => 'required|integer|min:1|max:10',
            ], [
                'checkin.after_or_equal' => 'Ngày nhận phòng không thể là ngày trong quá khứ.',
                'checkout.after' => 'Ngày trả phòng phải sau ngày nhận phòng.',
                'guests.min' => 'Số lượng khách tối thiểu là 1.',
                'guests.max' => 'Số lượng khách tối đa là 10.',
            ]);

            try {
                // Chế độ tìm kiếm: Lấy các phòng khả dụng đã lọc kèm hình ảnh
                $rooms = $this->roomService->searchAvailableRooms(
                    $request->checkin,
                    $request->checkout,
                    (int) $request->guests
                );
                
                $pageTitle = 'Kết quả tìm kiếm';
                $isSearchMode = true;
            } catch (\Exception $e) {
                return back()->withErrors(['search' => 'Có lỗi xảy ra khi tìm kiếm phòng. Vui lòng thử lại.']);
            }
        } else {
            // Chế độ mặc định: Lấy các loại phòng với một phòng đại diện mỗi loại
            $rooms = $this->roomService->getFeaturedRoomTypes();
            $pageTitle = 'Các loại phòng nổi bật';
            $isSearchMode = false;
        }
        
        return view('client.home', compact('rooms', 'pageTitle', 'isSearchMode'));
    }

    /**
     * Hiển thị trang tìm kiếm với kết quả phòng khả dụng
     */
    public function search(Request $request)
    {
        $rooms = collect(); // Bắt đầu với bộ sưu tập rỗng
        
        if ($request->has(['checkin', 'checkout', 'guests'])) {
            $request->validate([
                'checkin' => 'required|date|after_or_equal:today',
                'checkout' => 'required|date|after:checkin',
                'guests' => 'required|integer|min:1|max:10',
            ], [
                'checkin.after_or_equal' => 'Ngày nhận phòng không thể là ngày trong quá khứ.',
                'checkout.after' => 'Ngày trả phòng phải sau ngày nhận phòng.',
                'guests.min' => 'Số lượng khách tối thiểu là 1.',
                'guests.max' => 'Số lượng khách tối đa là 10.',
            ]);

            try {
                $rooms = $this->roomService->searchAvailableRooms(
                    $request->checkin,
                    $request->checkout,
                    (int) $request->guests
                );
            } catch (\Exception $e) {
                return back()->withErrors(['search' => 'Có lỗi xảy ra khi tìm kiếm phòng. Vui lòng thử lại.']);
            }
        }
        
        return view('client.search', compact('rooms'));
    }

    /**
     * Hiển thị chi tiết phòng
     */
    public function showRoom($id, Request $request)
    {
        try {
            $checkIn = $request->get('checkin');
            $checkOut = $request->get('checkout');
            
            $roomData = $this->roomService->getRoomWithAvailability($id, $checkIn, $checkOut);
            $room = $roomData['room'];
            $isAvailable = $roomData['available'];
            
            $priceData = null;
            if ($checkIn && $checkOut) {
                $priceData = $this->roomService->calculateRoomPrice($room, $checkIn, $checkOut);
            }
            
            return view('client.rooms.show', compact('room', 'isAvailable', 'priceData', 'checkIn', 'checkOut'));
        } catch (\Exception $e) {
            return redirect()->route('search')->withErrors(['error' => 'Không tìm thấy phòng.']);
        }
    }

    /**
     * Hiển thị trang about/us
     */
    public function about()
    {
        return view('client.about');
    }

    /**
     * Hiển thị trang liên hệ/hỗ trợ
     */
    public function contact()
    {
        return view('client.contact');
    }
}