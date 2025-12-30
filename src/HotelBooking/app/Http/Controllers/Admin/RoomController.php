<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\RoomRequest;
use App\Models\Room;
use App\Models\RoomType;
use App\Services\RoomService;
use Illuminate\Http\Request;

class RoomController extends Controller
{
    protected $roomService;

    public function __construct(RoomService $roomService)
    {
        $this->roomService = $roomService;
    }

    public function index(Request $request)
    {
        $filters = $request->only(['floor_num', 'room_status', 'room_type_id']);
        $rooms = $this->roomService->getRoomsWithFilters($filters);
        $roomTypes = RoomType::all();
        
        return view('admin.rooms.index', compact('rooms', 'roomTypes', 'filters'));
    }

    public function create()
    {
        $roomTypes = RoomType::all();
        return view('admin.rooms.create', compact('roomTypes'));
    }

    public function store(RoomRequest $request)
    {
        try {
            $result = $this->roomService->createRoom($request->validated());
            
            return redirect()->route('admin.rooms.index')
                ->with('success', $result['warning']);
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Có lỗi xảy ra khi tạo phòng.')
                ->withInput();
        }
    }

    public function show(Room $room)
    {
        $room->load('roomType', 'images', 'bookingDetails.booking');
        return view('admin.rooms.show', compact('room'));
    }

    public function edit(Room $room)
    {
        $room->load('roomType', 'images');
        $roomTypes = RoomType::all();
        return view('admin.rooms.edit', compact('room', 'roomTypes'));
    }

    public function update(RoomRequest $request, Room $room)
    {
        try {
            $this->roomService->updateRoom($room, $request->validated());
            
            return redirect()->route('admin.rooms.index')
                ->with('success', 'Cập nhật phòng thành công!');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Có lỗi xảy ra khi cập nhật phòng.')
                ->withInput();
        }
    }

    public function destroy(Room $room)
    {
        try {
            // Kiểm tra nếu phòng có đặt phòng đang hoạt động
            $activeBookings = $room->bookingDetails()
                ->whereHas('booking', function($query) {
                    $query->where('BookingStatus', '!=', 'Đã hủy');
                })
                ->exists();

            if ($activeBookings) {
                return redirect()->back()
                    ->with('error', 'Không thể xóa phòng đang có đặt phòng!');
            }

            $room->delete();
            
            return redirect()->route('admin.rooms.index')
                ->with('success', 'Xóa phòng thành công!');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Có lỗi xảy ra khi xóa phòng.');
        }
    }

    public function changeStatus(Request $request, Room $room)
    {
        $request->validate([
            'status' => 'required|in:' . Room::STATUS_AVAILABLE . ',' . Room::STATUS_OCCUPIED . ',' . Room::STATUS_MAINTENANCE
        ]);

        try {
            $success = $this->roomService->changeRoomStatus($room, $request->status);
            
            if (!$success) {
                return redirect()->back()
                    ->with('error', 'Trạng thái phòng không hợp lệ!');
            }
            
            return redirect()->route('admin.rooms.index')
                ->with('success', 'Cập nhật trạng thái phòng thành công!');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Có lỗi xảy ra khi cập nhật trạng thái.');
        }
    }
}