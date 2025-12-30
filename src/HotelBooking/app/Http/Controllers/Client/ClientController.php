<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Room;
use App\Models\Booking;
use App\Models\BookingDetail;
use App\Services\UserService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ClientController extends Controller
{
    protected $userService;

    public function __construct(UserService $userService)
    {
        $this->userService = $userService;
    }

    /**
     * Hiển thị trang chủ
     */
    public function home()
    {
        return view('client.home');
    }

    /**
     * Hiển thị trang tìm kiếm
     */
    public function search(Request $request)
    {
        $rooms = collect(); // Start with empty collection
        
        if ($request->has(['checkin', 'checkout', 'guests'])) {
            // Logic tìm kiếm phòng cơ bản - bạn có thể nâng cao với kiểm tra tình trạng phòng thực tế
            $guests = (int) $request->guests;
            $checkin = $request->checkin;
            $checkout = $request->checkout;
            
            // Hiện tại, chỉ lấy các phòng sẵn sàng có thể chứa đủ số khách
            $rooms = Room::where('RoomStatus', 'Sẵn sàng')
                        ->where('MaxCapacity', '>=', $guests)
                        ->get();
        }
        
        return view('client.search', compact('rooms'));
    }

    /**
     * Hiển thị chi tiết phòng
     */
    public function showRoom($id)
    {
        $room = Room::findOrFail($id);
        return view('client.rooms.show', compact('room'));
    }

    /**
     * Hiển thị hồ sơ người dùng
     */
    public function profile()
    {
        $user = Auth::user();
        return view('client.profile.index', compact('user'));
    }

    /**
     * Cập nhật hồ sơ người dùng
     */
    public function updateProfile(Request $request)
    {
        $request->validate([
            'fullname' => 'required|string|max:100',
            'email' => 'required|email|unique:users,UserEmail,' . Auth::id() . ',UserID',
            'phone' => 'nullable|string|max:20',
            'gender' => 'required|in:Nam,Nữ,Khác',
            'birth_date' => 'nullable|date',
            'address' => 'nullable|string|max:255',
        ]);

        try {
            $user = Auth::user();
            
            $userData = [
                'fullname' => $request->fullname,
                'email' => $request->email,
                'phone' => $request->phone,
                'gender' => $request->gender,
                'birth_date' => $request->birth_date,
                'address' => $request->address,
                'role_id' => $user->RoleID, // Giữ vai trò hiện tại
            ];

            $this->userService->updateUser($user, $userData);

            return back()->with('success', 'Cập nhật thông tin thành công!');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Có lỗi xảy ra khi cập nhật thông tin.']);
        }
    }

    /**
     * Cập nhật ảnh đại diện người dùng
     */
    public function updateAvatar(Request $request)
    {
        $request->validate([
            'avatar' => 'required|image|mimes:jpeg,jpg,png,gif|max:2048', // Max 2MB
        ]);

        try {
            $user = Auth::user();
            $this->userService->updateAvatar($user, $request->file('avatar'));

            return back()->with('success', 'Cập nhật ảnh đại diện thành công!');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Có lỗi xảy ra khi cập nhật ảnh đại diện: ' . $e->getMessage()]);
        }
    }

    /**
     * Đặt lại ảnh đại diện người dùng về mặc định
     */
    public function resetAvatar()
    {
        try {
            $user = Auth::user();
            $this->userService->resetAvatar($user);

            return back()->with('success', 'Đã đặt lại ảnh đại diện về mặc định!');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Có lỗi xảy ra khi đặt lại ảnh đại diện.']);
        }
    }

    /**
     * Đổi mật khẩu người dùng
     */
    public function changePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password' => 'required|min:6|confirmed',
        ]);

        $user = Auth::user();

        // Kiểm tra nếu user là tài khoản Google
        if ($user->is_google_user) {
            return back()->withErrors(['error' => 'Tài khoản Google không thể thay đổi mật khẩu.']);
        }

        // Xác minh mật khẩu hiện tại
        if (!Hash::check($request->current_password, $user->UserPassword)) {
            return back()->withErrors(['current_password' => 'Mật khẩu hiện tại không chính xác.']);
        }

        try {
            $this->userService->changePassword($user, $request->password);
            
            // Cập nhật cờ password_changed
            $user->update(['password_changed' => true]);

            return back()->with('success', 'Đổi mật khẩu thành công!');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Có lỗi xảy ra khi đổi mật khẩu.']);
        }
    }

    /**
     * Hiển thị lịch sử đặt phòng
     */
    public function bookingHistory()
    {
        $user = Auth::user();
        $bookings = Booking::with(['bookingDetails.room'])
                          ->where('UserID', $user->UserID)
                          ->orderBy('created_at', 'desc')
                          ->get();

        return view('client.booking-history', compact('bookings'));
    }

    /**
     * Đặt phòng
     */
    public function bookRoom(Request $request, $roomId)
    {
        $request->validate([
            'checkin' => 'required|date|after_or_equal:today',
            'checkout' => 'required|date|after:checkin',
            'guests' => 'required|integer|min:1',
            'note' => 'nullable|string|max:500',
        ]);

        $room = Room::findOrFail($roomId);
        $user = Auth::user();

        // KKiểm tra nếu phòng có sẵn
        if ($room->RoomStatus !== 'Trống') {
            return back()->withErrors(['error' => 'Phòng này hiện không khả dụng.']);
        }

        // Kiểm tra sức chứa phòng
        if ($room->RoomCapacity < $request->guests) {
            return back()->withErrors(['error' => 'Phòng này không đủ sức chứa cho số khách yêu cầu.']);
        }

        try {
            // Tính tổng giá
            $checkin = \Carbon\Carbon::parse($request->checkin);
            $checkout = \Carbon\Carbon::parse($request->checkout);
            $nights = $checkout->diffInDays($checkin);
            $totalPrice = $room->RoomPrice * $nights;

            // Tạo đặt phòng chính
            $booking = Booking::create([
                'BookingCode' => Booking::generateBookingCode(),
                'BookingDate' => now()->toDateString(),
                'TotalPrice' => $totalPrice,
                'PaymentMethod' => 'Tại quầy', // Phương thức thanh toán mặc định
                'PaymentDate' => null, // Sẽ được đặt khi thanh toán
                'BookingStatus' => Booking::STATUS_BOOKED,
                'UserID' => $user->UserID,
            ]);

            // Tạo chi tiết đặt phòng cho phòng
            BookingDetail::create([
                'BookingID' => $booking->BookingID,
                'RoomID' => $room->RoomID,
                'CustomerNumber' => $request->guests,
                'CheckinDate' => $request->checkin,
                'CheckoutDate' => $request->checkout,
                'UnitPrice' => $room->RoomPrice,
            ]);

            // Cập nhật trạng thái phòng
            $room->update(['RoomStatus' => 'Đã đặt']);

            return redirect()->route('client.booking-history')
                           ->with('success', 'Đặt phòng thành công! Mã đặt phòng: ' . $booking->BookingCode);
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Có lỗi xảy ra khi đặt phòng. Vui lòng thử lại.']);
        }
    }
}