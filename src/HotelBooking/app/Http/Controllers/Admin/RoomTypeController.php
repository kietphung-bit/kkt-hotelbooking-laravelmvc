<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreRoomTypeRequest;
use App\Http\Requests\UpdateRoomTypeRequest;
use App\Services\RoomTypeService;
use Illuminate\Http\Request;
use Exception;

class RoomTypeController extends Controller
{
    protected $roomTypeService;

    public function __construct(RoomTypeService $roomTypeService)
    {
        $this->roomTypeService = $roomTypeService;
    }

    /**
     * Hiển thị danh sách loại phòng
     */
    public function index()
    {
        $roomTypes = $this->roomTypeService->getRoomTypesWithRoomCount();
        
        return view('admin.room_types.index', compact('roomTypes'));
    }

    /**
     * Hiển thị form để tạo loại phòng mới
     */
    public function create()
    {
        return view('admin.room_types.create');
    }

    /**
     * Lưu loại phòng mới được tạo
     */
    public function store(StoreRoomTypeRequest $request)
    {
        try {
            $roomType = $this->roomTypeService->createRoomType($request->validated());
            
            return redirect()->route('admin.room_types.index')
                           ->with('success', 'Tạo loại phòng thành công: ' . $roomType->RoomTypeName);
                           
        } catch (Exception $e) {
            return back()->withInput()
                        ->withErrors(['error' => $e->getMessage()]);
        }
    }

    /**
     * Hiển thị loại phòng được chỉ định
     */
    public function show($id)
    {
        $roomType = $this->roomTypeService->getRoomTypeById($id);
        
        if (!$roomType) {
            return redirect()->route('admin.room_types.index')
                           ->withErrors(['error' => 'Không tìm thấy loại phòng.']);
        }
        
        return view('admin.room_types.show', compact('roomType'));
    }

    /**
     * Hiển thị form để chỉnh sửa loại phòng được chỉ định
     */
    public function edit($id)
    {
        $roomType = $this->roomTypeService->getRoomTypeById($id);
        
        if (!$roomType) {
            return redirect()->route('admin.room_types.index')
                           ->withErrors(['error' => 'Không tìm thấy loại phòng.']);
        }
        
        return view('admin.room_types.edit', compact('roomType'));
    }

    /**
     * Cập nhật loại phòng được chỉ định
     */
    public function update(UpdateRoomTypeRequest $request, $id)
    {
        try {
            $roomType = $this->roomTypeService->updateRoomType($id, $request->validated());
            
            return redirect()->route('admin.room_types.index')
                           ->with('success', 'Cập nhật loại phòng thành công: ' . $roomType->RoomTypeName);
                           
        } catch (Exception $e) {
            return back()->withInput()
                        ->withErrors(['error' => $e->getMessage()]);
        }
    }

    /**
     * Xóa loại phòng được chỉ định
     */
    public function destroy($id)
    {
        try {
            $roomType = $this->roomTypeService->getRoomTypeById($id);
            
            if (!$roomType) {
                return redirect()->route('admin.room_types.index')
                               ->withErrors(['error' => 'Không tìm thấy loại phòng.']);
            }
            
            $roomTypeName = $roomType->RoomTypeName;
            $this->roomTypeService->deleteRoomType($id);
            
            return redirect()->route('admin.room_types.index')
                           ->with('success', 'Xóa loại phòng thành công: ' . $roomTypeName);
                           
        } catch (Exception $e) {
            return redirect()->route('admin.room_types.index')
                           ->withErrors(['error' => $e->getMessage()]);
        }
    }
}