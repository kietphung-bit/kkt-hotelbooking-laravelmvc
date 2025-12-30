@extends('admin.layout')

@section('title', 'Chi tiết loại phòng - Admin')

@section('content')
<div class="flex flex-col gap-6">
  <!-- Page Header -->
  <div class="flex items-center justify-between">
    <div>
      <h1 class="text-[#111418] dark:text-white text-[32px] font-black leading-tight tracking-[-0.033em] mb-2 flex items-center gap-3">
        <span class="material-symbols-outlined text-4xl">bed</span>
        {{ $roomType->RoomTypeName }}
      </h1>
      <div class="flex items-center gap-2 text-sm text-[#617589] dark:text-gray-400">
        <a href="{{ route('admin.dashboard') }}" class="hover:text-primary transition-colors">Dashboard</a>
        <span class="material-symbols-outlined text-base">chevron_right</span>
        <a href="{{ route('admin.room_types.index') }}" class="hover:text-primary transition-colors">Loại phòng</a>
        <span class="material-symbols-outlined text-base">chevron_right</span>
        <span class="text-gray-900 dark:text-white">{{ $roomType->RoomTypeName }}</span>
      </div>
    </div>
    <div class="flex items-center gap-3">
      <a href="{{ route('admin.room_types.edit', $roomType->RoomTypeID) }}" 
         class="inline-flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-yellow-500 to-yellow-600 text-white rounded-lg font-semibold hover:shadow-lg transition-all">
        <span class="material-symbols-outlined text-base">edit</span>
        Chỉnh sửa
      </a>
      <a href="{{ route('admin.room_types.index') }}" 
         class="inline-flex items-center gap-2 px-6 py-3 bg-gray-500 text-white rounded-lg font-semibold hover:bg-gray-600 transition-colors">
        <span class="material-symbols-outlined text-base">arrow_back</span>
        Quay lại
      </a>
      @if($roomType->rooms()->count() == 0)
        <button type="button" onclick="confirmDelete()" 
                class="inline-flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-red-500 to-red-600 text-white rounded-lg font-semibold hover:shadow-lg transition-all">
          <span class="material-symbols-outlined text-base">delete</span>
          Xóa
        </button>
      @endif
    </div>
  </div>

  <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Main Information (Left Col - 2/3) -->
    <div class="lg:col-span-2 flex flex-col gap-6">
      <!-- Room Type Information Card -->
      <div class="bg-white dark:bg-background-dark/70 rounded-xl border border-gray-200/80 dark:border-gray-700/60 shadow-lg overflow-hidden">
        <div class="bg-gradient-to-r from-primary to-blue-600 px-6 py-4">
          <h2 class="text-white text-xl font-bold flex items-center gap-2">
            <span class="material-symbols-outlined">info</span>
            Thông tin loại phòng
          </h2>
        </div>
        <div class="p-6">
          <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Left Column -->
            <div class="space-y-4">
              <div class="flex items-start gap-3">
                <span class="material-symbols-outlined text-primary text-2xl">tag</span>
                <div>
                  <p class="text-sm font-medium text-gray-500 dark:text-gray-400">ID loại phòng</p>
                  <p class="text-lg font-bold text-gray-900 dark:text-white">
                    <span class="inline-flex items-center px-3 py-1 rounded-lg bg-blue-100 dark:bg-blue-900/50 text-blue-800 dark:text-blue-300">
                      #{{ $roomType->RoomTypeID }}
                    </span>
                  </p>
                </div>
              </div>

              <div class="flex items-start gap-3">
                <span class="material-symbols-outlined text-primary text-2xl">label</span>
                <div>
                  <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Tên loại phòng</p>
                  <p class="text-xl font-black text-gray-900 dark:text-white">{{ $roomType->RoomTypeName }}</p>
                </div>
              </div>

              <div class="flex items-start gap-3">
                <span class="material-symbols-outlined text-primary text-2xl">groups</span>
                <div>
                  <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Sức chứa cơ bản</p>
                  <p class="text-lg font-bold text-gray-900 dark:text-white">
                    <span class="inline-flex items-center gap-1 px-3 py-1 rounded-lg bg-indigo-100 dark:bg-indigo-900/50 text-indigo-800 dark:text-indigo-300">
                      <span class="material-symbols-outlined text-sm">person</span>
                      {{ $roomType->BaseCapacity }} người
                    </span>
                  </p>
                </div>
              </div>

              <div class="flex items-start gap-3">
                <span class="material-symbols-outlined text-green-600 dark:text-green-400 text-2xl">payments</span>
                <div>
                  <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Giá cơ bản</p>
                  <p class="text-2xl font-black text-green-600 dark:text-green-400">{{ number_format($roomType->BasePrice, 0, ',', '.') }}đ</p>
                </div>
              </div>
            </div>

            <!-- Right Column -->
            <div class="space-y-4">
              <div class="flex items-start gap-3">
                <span class="material-symbols-outlined text-primary text-2xl">hotel</span>
                <div>
                  <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Số phòng hiện có</p>
                  <p class="text-lg font-bold text-gray-900 dark:text-white">
                    <span class="inline-flex items-center gap-1 px-3 py-1 rounded-lg {{ $roomType->rooms()->count() > 0 ? 'bg-blue-100 dark:bg-blue-900/50 text-blue-800 dark:text-blue-300' : 'bg-gray-100 dark:bg-gray-800 text-gray-600 dark:text-gray-400' }}">
                      <span class="material-symbols-outlined text-sm">door_open</span>
                      {{ $roomType->rooms()->count() }} phòng
                    </span>
                  </p>
                </div>
              </div>

              <div class="flex items-start gap-3">
                <span class="material-symbols-outlined text-primary text-2xl">schedule</span>
                <div>
                  <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Ngày tạo</p>
                  <p class="text-sm text-gray-900 dark:text-white">
                    @if($roomType->created_at)
                      {{ \Carbon\Carbon::parse($roomType->created_at)->format('d/m/Y H:i') }}
                    @else
                      <em class="text-gray-400">Không xác định</em>
                    @endif
                  </p>
                </div>
              </div>

              <div class="flex items-start gap-3">
                <span class="material-symbols-outlined text-primary text-2xl">update</span>
                <div>
                  <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Cập nhật lần cuối</p>
                  <p class="text-sm text-gray-900 dark:text-white">
                    @if($roomType->updated_at)
                      {{ \Carbon\Carbon::parse($roomType->updated_at)->format('d/m/Y H:i') }}
                    @else
                      <em class="text-gray-400">Chưa cập nhật</em>
                    @endif
                  </p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Rooms List -->
      @if($roomType->rooms()->count() > 0)
      <div class="bg-white dark:bg-background-dark/70 rounded-xl border border-gray-200/80 dark:border-gray-700/60 shadow-lg overflow-hidden">
        <div class="bg-gradient-to-r from-purple-500 to-purple-600 px-6 py-4">
          <h2 class="text-white text-xl font-bold flex items-center gap-2">
            <span class="material-symbols-outlined">door_open</span>
            Danh sách phòng thuộc loại này
          </h2>
        </div>
        <div class="p-6">
          <div class="overflow-x-auto">
            <table class="w-full text-left">
              <thead class="bg-gray-50 dark:bg-white/5 border-b border-gray-200 dark:border-gray-700">
                <tr>
                  <th class="px-4 py-3 text-xs font-semibold text-gray-500 dark:text-gray-400">Mã phòng</th>
                  <th class="px-4 py-3 text-xs font-semibold text-gray-500 dark:text-gray-400">Tầng</th>
                  <th class="px-4 py-3 text-xs font-semibold text-gray-500 dark:text-gray-400">Giá hiện tại</th>
                  <th class="px-4 py-3 text-xs font-semibold text-gray-500 dark:text-gray-400">Sức chứa</th>
                  <th class="px-4 py-3 text-xs font-semibold text-gray-500 dark:text-gray-400">Trạng thái</th>
                  <th class="px-4 py-3 text-xs font-semibold text-gray-500 dark:text-gray-400">Thao tác</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
                @foreach($roomType->rooms()->orderBy('RoomCode')->get() as $room)
                <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/50 transition-colors">
                  <td class="px-4 py-3">
                    <span class="font-mono font-semibold text-gray-900 dark:text-white">{{ $room->RoomCode }}</span>
                  </td>
                  <td class="px-4 py-3">
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-gray-300 text-xs font-medium">
                      Tầng {{ $room->FloorNum }}
                    </span>
                  </td>
                  <td class="px-4 py-3 text-sm font-semibold text-green-600 dark:text-green-400">
                    {{ number_format($room->CurrentPrice, 0, ',', '.') }}đ
                  </td>
                  <td class="px-4 py-3 text-sm text-gray-700 dark:text-gray-300">{{ $room->MaxCapacity }} người</td>
                  <td class="px-4 py-3">
                    @if($room->RoomStatus === 'Sẵn sàng')
                      <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-green-100 dark:bg-green-900/50 text-green-800 dark:text-green-300 text-xs font-semibold">
                        <span class="material-symbols-outlined text-xs">check_circle</span>
                        {{ $room->RoomStatus }}
                      </span>
                    @elseif($room->RoomStatus === 'Đã cho thuê')
                      <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-yellow-100 dark:bg-yellow-900/50 text-yellow-800 dark:text-yellow-300 text-xs font-semibold">
                        <span class="material-symbols-outlined text-xs">person</span>
                        {{ $room->RoomStatus }}
                      </span>
                    @else
                      <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-red-100 dark:bg-red-900/50 text-red-800 dark:text-red-300 text-xs font-semibold">
                        <span class="material-symbols-outlined text-xs">build</span>
                        {{ $room->RoomStatus }}
                      </span>
                    @endif
                  </td>
                  <td class="px-4 py-3">
                    <div class="flex items-center gap-2">
                      <a href="{{ route('admin.rooms.show', $room->RoomID) }}" 
                         class="inline-flex items-center gap-1 px-3 py-1.5 bg-blue-500 hover:bg-blue-600 text-white text-sm font-medium rounded-lg transition-colors">
                        <span class="material-symbols-outlined text-sm">visibility</span>
                        Xem
                      </a>
                      <a href="{{ route('admin.rooms.edit', $room->RoomID) }}" 
                         class="inline-flex items-center gap-1 px-3 py-1.5 bg-yellow-500 hover:bg-yellow-600 text-white text-sm font-medium rounded-lg transition-colors">
                        <span class="material-symbols-outlined text-sm">edit</span>
                        Sửa
                      </a>
                    </div>
                  </td>
                </tr>
                @endforeach
              </tbody>
            </table>
          </div>
        </div>
      </div>
      @endif
    </div>

    <!-- Sidebar (Right Col - 1/3) -->
    <div class="flex flex-col gap-6">
      <!-- Statistics Card -->
      <div class="bg-white dark:bg-background-dark/70 rounded-xl border border-gray-200/80 dark:border-gray-700/60 shadow-lg overflow-hidden">
        <div class="bg-gradient-to-r from-indigo-500 to-indigo-600 px-6 py-4">
          <h2 class="text-white text-lg font-bold flex items-center gap-2">
            <span class="material-symbols-outlined">bar_chart</span>
            Thống kê
          </h2>
        </div>
        <div class="p-6 space-y-3">
          @php
            $rooms = $roomType->rooms();
            $totalRooms = $rooms->count();
            $availableRooms = $rooms->where('RoomStatus', 'Sẵn sàng')->count();
            $occupiedRooms = $rooms->where('RoomStatus', 'Đã cho thuê')->count();
            $maintenanceRooms = $rooms->where('RoomStatus', 'Bảo trì')->count();
          @endphp

          <div class="bg-gradient-to-r from-blue-500 to-blue-600 rounded-lg p-4 text-white">
            <div class="flex items-center justify-between">
              <div>
                <p class="text-blue-100 text-sm font-medium">Tổng số phòng</p>
                <p class="text-3xl font-black">{{ $totalRooms }}</p>
              </div>
              <span class="material-symbols-outlined text-4xl text-white/30">door_open</span>
            </div>
          </div>

          <div class="bg-gradient-to-r from-green-500 to-green-600 rounded-lg p-4 text-white">
            <div class="flex items-center justify-between">
              <div>
                <p class="text-green-100 text-sm font-medium">Sẵn sàng</p>
                <p class="text-3xl font-black">{{ $availableRooms }}</p>
              </div>
              <span class="material-symbols-outlined text-4xl text-white/30">check_circle</span>
            </div>
          </div>

          <div class="bg-gradient-to-r from-yellow-500 to-yellow-600 rounded-lg p-4 text-white">
            <div class="flex items-center justify-between">
              <div>
                <p class="text-yellow-100 text-sm font-medium">Đã thuê</p>
                <p class="text-3xl font-black">{{ $occupiedRooms }}</p>
              </div>
              <span class="material-symbols-outlined text-4xl text-white/30">person</span>
            </div>
          </div>

          <div class="bg-gradient-to-r from-red-500 to-red-600 rounded-lg p-4 text-white">
            <div class="flex items-center justify-between">
              <div>
                <p class="text-red-100 text-sm font-medium">Bảo trì</p>
                <p class="text-3xl font-black">{{ $maintenanceRooms }}</p>
              </div>
              <span class="material-symbols-outlined text-4xl text-white/30">build</span>
            </div>
          </div>
        </div>
      </div>

      <!-- Quick Actions Card -->
      <div class="bg-white dark:bg-background-dark/70 rounded-xl border border-gray-200/80 dark:border-gray-700/60 shadow-lg overflow-hidden">
        <div class="bg-gradient-to-r from-gray-600 to-gray-700 px-6 py-4">
          <h2 class="text-white text-lg font-bold flex items-center gap-2">
            <span class="material-symbols-outlined">settings</span>
            Thao tác nhanh
          </h2>
        </div>
        <div class="p-6 space-y-3">
          <a href="{{ route('admin.rooms.create') }}?room_type={{ $roomType->RoomTypeID }}" 
             class="flex items-center gap-3 w-full px-4 py-3 bg-gradient-to-r from-green-500 to-green-600 text-white rounded-lg font-semibold hover:shadow-lg transition-all">
            <span class="material-symbols-outlined">add_circle</span>
            Tạo phòng mới
          </a>
          <a href="{{ route('admin.rooms.index') }}?filter[room_type]={{ $roomType->RoomTypeID }}" 
             class="flex items-center gap-3 w-full px-4 py-3 bg-gradient-to-r from-blue-500 to-blue-600 text-white rounded-lg font-semibold hover:shadow-lg transition-all">
            <span class="material-symbols-outlined">list</span>
            Xem tất cả phòng
          </a>
          <a href="{{ route('admin.room_types.edit', $roomType->RoomTypeID) }}" 
             class="flex items-center gap-3 w-full px-4 py-3 bg-gradient-to-r from-yellow-500 to-yellow-600 text-white rounded-lg font-semibold hover:shadow-lg transition-all">
            <span class="material-symbols-outlined">edit</span>
            Chỉnh sửa thông tin
          </a>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Delete Confirmation Modal -->
<div id="deleteModal" class="hidden fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4">
  <div class="bg-white dark:bg-background-dark rounded-xl shadow-2xl max-w-md w-full overflow-hidden">
    <div class="bg-gradient-to-r from-red-500 to-red-600 px-6 py-4">
      <h3 class="text-white text-xl font-bold flex items-center gap-2">
        <span class="material-symbols-outlined">warning</span>
        Xác nhận xóa
      </h3>
    </div>
    <div class="p-6">
      <p class="text-gray-700 dark:text-gray-300 mb-4">
        Bạn có chắc chắn muốn xóa loại phòng <strong class="text-gray-900 dark:text-white">{{ $roomType->RoomTypeName }}</strong>?
      </p>
      <div class="bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-700 rounded-lg p-4 mb-6">
        <div class="flex items-center gap-3">
          <span class="material-symbols-outlined text-red-600 dark:text-red-400">error</span>
          <p class="text-sm text-red-800 dark:text-red-300 font-medium">Hành động này không thể hoàn tác!</p>
        </div>
      </div>
    </div>
    <div class="bg-gray-50 dark:bg-gray-800 px-6 py-4 flex items-center justify-end gap-3">
      <button type="button" onclick="document.getElementById('deleteModal').classList.add('hidden')" 
              class="px-4 py-2 bg-gray-500 text-white rounded-lg font-semibold hover:bg-gray-600 transition-colors">
        Hủy
      </button>
      <form action="{{ route('admin.room_types.destroy', $roomType->RoomTypeID) }}" method="POST" class="inline">
        @csrf
        @method('DELETE')
        <button type="submit" 
                class="inline-flex items-center gap-2 px-4 py-2 bg-gradient-to-r from-red-500 to-red-600 text-white rounded-lg font-semibold hover:shadow-lg transition-all">
          <span class="material-symbols-outlined text-base">delete</span>
          Xóa
        </button>
      </form>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
function confirmDelete() {
  document.getElementById('deleteModal').classList.remove('hidden');
}
</script>
@endpush