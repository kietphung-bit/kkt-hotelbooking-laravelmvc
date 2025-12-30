@extends('admin.layout')

@section('title', 'Chi tiết phòng')

@section('content')
<div class="flex flex-col gap-6">
  <!-- Page Header -->
  <div class="flex items-center justify-between">
    <div>
      <h1 class="text-[#111418] dark:text-white text-[32px] font-black leading-tight tracking-[-0.033em] mb-2">Chi tiết phòng</h1>
      <div class="flex items-center gap-2 text-sm text-[#617589] dark:text-gray-400">
        <a href="{{ route('admin.dashboard') }}" class="hover:text-primary transition-colors">Trang chủ</a>
        <span class="material-symbols-outlined text-base">chevron_right</span>
        <a href="{{ route('admin.rooms.index') }}" class="hover:text-primary transition-colors">Quản lý phòng</a>
        <span class="material-symbols-outlined text-base">chevron_right</span>
        <span class="text-gray-900 dark:text-white">Chi tiết</span>
      </div>
    </div>
    <div class="flex items-center gap-3">
      <a href="{{ route('admin.rooms.edit', $room->RoomID) }}" 
         class="inline-flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-yellow-500 to-yellow-600 text-white rounded-lg font-semibold hover:shadow-lg transition-all">
        <span class="material-symbols-outlined text-base">edit</span>
        Chỉnh sửa
      </a>
      <a href="{{ route('admin.rooms.index') }}" 
         class="inline-flex items-center gap-2 px-6 py-3 bg-gray-500 text-white rounded-lg font-semibold hover:bg-gray-600 transition-colors">
        <span class="material-symbols-outlined text-base">arrow_back</span>
        Quay lại
      </a>
    </div>
  </div>

  <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Main Information (Left Col - 2/3) -->
    <div class="lg:col-span-2 flex flex-col gap-6">
      <!-- Room Information Card -->
      <div class="bg-white dark:bg-background-dark/70 rounded-xl border border-gray-200/80 dark:border-gray-700/60 shadow-lg overflow-hidden">
        <div class="bg-gradient-to-r from-primary to-blue-600 px-6 py-4">
          <h2 class="text-white text-xl font-bold flex items-center gap-2">
            <span class="material-symbols-outlined">hotel</span>
            Thông tin phòng
          </h2>
        </div>
        <div class="p-6">
          <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Left Column -->
            <div class="space-y-4">
              <div class="flex items-start gap-3">
                <span class="material-symbols-outlined text-primary text-2xl">tag</span>
                <div>
                  <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Mã phòng</p>
                  <p class="text-lg font-bold text-gray-900 dark:text-white">
                    <span class="inline-flex items-center px-3 py-1 rounded-lg bg-blue-100 dark:bg-blue-900/50 text-blue-800 dark:text-blue-300">
                      {{ $room->RoomCode }}
                    </span>
                  </p>
                </div>
              </div>

              <div class="flex items-start gap-3">
                <span class="material-symbols-outlined text-primary text-2xl">category</span>
                <div>
                  <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Loại phòng</p>
                  <p class="text-base font-semibold text-gray-900 dark:text-white">{{ $room->roomType->RoomTypeName }}</p>
                </div>
              </div>

              <div class="flex items-start gap-3">
                <span class="material-symbols-outlined text-primary text-2xl">stairs</span>
                <div>
                  <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Số tầng</p>
                  <p class="text-base font-semibold text-gray-900 dark:text-white">
                    <span class="inline-flex items-center px-3 py-1 rounded-lg bg-gray-100 dark:bg-gray-800 text-gray-800 dark:text-gray-300">
                      Tầng {{ $room->FloorNum }}
                    </span>
                  </p>
                </div>
              </div>

              <div class="flex items-start gap-3">
                <span class="material-symbols-outlined text-green-600 dark:text-green-400 text-2xl">payments</span>
                <div>
                  <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Giá hiện tại</p>
                  <p class="text-2xl font-black text-green-600 dark:text-green-400">{{ number_format($room->CurrentPrice, 0, ',', '.') }}đ</p>
                  <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                    Giá gốc: {{ number_format($room->roomType->BasePrice, 0, ',', '.') }}đ
                  </p>
                </div>
              </div>
            </div>

            <!-- Right Column -->
            <div class="space-y-4">
              <div class="flex items-start gap-3">
                <span class="material-symbols-outlined text-primary text-2xl">groups</span>
                <div>
                  <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Sức chứa</p>
                  <p class="text-lg font-bold text-gray-900 dark:text-white">{{ $room->MaxCapacity }} người</p>
                  <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                    Sức chứa gốc: {{ $room->roomType->BaseCapacity }} người
                  </p>
                </div>
              </div>

              <div class="flex items-start gap-3">
                <span class="material-symbols-outlined text-primary text-2xl">info</span>
                <div>
                  <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Trạng thái</p>
                  <p class="mt-1">
                    @if($room->RoomStatus === 'Sẵn sàng')
                      <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-green-100 dark:bg-green-900/50 text-green-800 dark:text-green-300 text-sm font-semibold">
                        <span class="material-symbols-outlined text-sm">check_circle</span>
                        {{ $room->RoomStatus }}
                      </span>
                    @elseif($room->RoomStatus === 'Đã cho thuê')
                      <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-yellow-100 dark:bg-yellow-900/50 text-yellow-800 dark:text-yellow-300 text-sm font-semibold">
                        <span class="material-symbols-outlined text-sm">person</span>
                        {{ $room->RoomStatus }}
                      </span>
                    @else
                      <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-red-100 dark:bg-red-900/50 text-red-800 dark:text-red-300 text-sm font-semibold">
                        <span class="material-symbols-outlined text-sm">build</span>
                        {{ $room->RoomStatus }}
                      </span>
                    @endif
                  </p>
                </div>
              </div>

              <div class="flex items-start gap-3">
                <span class="material-symbols-outlined text-primary text-2xl">schedule</span>
                <div>
                  <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Ngày tạo</p>
                  <p class="text-sm text-gray-900 dark:text-white">{{ $room->created_at->format('d/m/Y H:i') }}</p>
                </div>
              </div>

              <div class="flex items-start gap-3">
                <span class="material-symbols-outlined text-primary text-2xl">update</span>
                <div>
                  <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Cập nhật lần cuối</p>
                  <p class="text-sm text-gray-900 dark:text-white">{{ $room->updated_at->format('d/m/Y H:i') }}</p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Room Images Card -->
      <div class="bg-white dark:bg-background-dark/70 rounded-xl border border-gray-200/80 dark:border-gray-700/60 shadow-lg overflow-hidden">
        <div class="bg-gradient-to-r from-indigo-500 to-indigo-600 px-6 py-4">
          <h2 class="text-white text-xl font-bold flex items-center gap-2">
            <span class="material-symbols-outlined">photo_library</span>
            Hình ảnh phòng
          </h2>
        </div>
        <div class="p-6">
          <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @forelse($room->images as $index => $image)
              <div class="rounded-xl overflow-hidden border border-gray-200 dark:border-gray-700 hover:shadow-lg transition-shadow">
                <img src="{{ asset($image->ImageURL) }}" 
                     class="w-full h-64 object-cover" 
                     alt="Ảnh phòng {{ $index + 1 }}">
                <div class="p-3 bg-gray-50 dark:bg-gray-800">
                  <p class="text-sm text-gray-600 dark:text-gray-400">Ảnh {{ $index + 1 }}</p>
                </div>
              </div>
            @empty
              <div class="col-span-2">
                <div class="bg-yellow-50 dark:bg-yellow-900/20 border border-yellow-200 dark:border-yellow-700 rounded-lg p-4">
                  <div class="flex items-center gap-3">
                    <span class="material-symbols-outlined text-yellow-600 dark:text-yellow-400 text-3xl">warning</span>
                    <p class="text-yellow-800 dark:text-yellow-300">Phòng chưa có hình ảnh nào.</p>
                  </div>
                </div>
              </div>
            @endforelse
          </div>
        </div>
      </div>
    </div>

    <!-- Sidebar (Right Col - 1/3) -->
    <div class="flex flex-col gap-6">
      <!-- Room Type Info Card -->
      <div class="bg-white dark:bg-background-dark/70 rounded-xl border border-gray-200/80 dark:border-gray-700/60 shadow-lg overflow-hidden">
        <div class="bg-gradient-to-r from-gray-600 to-gray-700 px-6 py-4">
          <h2 class="text-white text-lg font-bold flex items-center gap-2">
            <span class="material-symbols-outlined">bed</span>
            Thông tin loại phòng
          </h2>
        </div>
        <div class="p-6 space-y-4">
          <div>
            <p class="text-sm font-medium text-gray-500 dark:text-gray-400 mb-1">Tên loại phòng</p>
            <p class="text-base font-semibold text-gray-900 dark:text-white">{{ $room->roomType->RoomTypeName }}</p>
          </div>
          <div>
            <p class="text-sm font-medium text-gray-500 dark:text-gray-400 mb-1">Giá cơ bản</p>
            <p class="text-lg font-bold text-green-600 dark:text-green-400">{{ number_format($room->roomType->BasePrice, 0, ',', '.') }}đ</p>
          </div>
          <div>
            <p class="text-sm font-medium text-gray-500 dark:text-gray-400 mb-1">Sức chứa cơ bản</p>
            <p class="text-base font-semibold text-gray-900 dark:text-white">{{ $room->roomType->BaseCapacity }} người</p>
          </div>
        </div>
      </div>

      <!-- Booking History Card -->
      <div class="bg-white dark:bg-background-dark/70 rounded-xl border border-gray-200/80 dark:border-gray-700/60 shadow-lg overflow-hidden">
        <div class="bg-gradient-to-r from-orange-500 to-orange-600 px-6 py-4">
          <h2 class="text-white text-lg font-bold flex items-center gap-2">
            <span class="material-symbols-outlined">history</span>
            Lịch sử đặt phòng
          </h2>
        </div>
        <div class="p-6">
          @if($room->bookingDetails->count() > 0)
            <div class="mb-4 p-3 bg-blue-50 dark:bg-blue-900/20 rounded-lg">
              <p class="text-sm font-semibold text-blue-900 dark:text-blue-300">
                Tổng số lượt đặt: <span class="text-lg">{{ $room->bookingDetails->count() }}</span>
              </p>
            </div>
            <div class="space-y-4">
              @foreach($room->bookingDetails->take(5) as $detail)
                <div class="border-l-4 border-primary pl-4 py-2">
                  <div class="flex items-center gap-2 mb-2">
                    <span class="material-symbols-outlined text-primary text-sm">calendar_month</span>
                    <span class="text-xs text-gray-500 dark:text-gray-400">{{ $detail->CheckinDate->format('d/m/Y') }}</span>
                    @if($detail->booking->BookingStatus === 'Đã nhận phòng')
                      <span class="inline-flex items-center px-2 py-0.5 rounded-full bg-green-100 dark:bg-green-900/50 text-green-800 dark:text-green-300 text-xs font-semibold">
                        {{ $detail->booking->BookingStatus }}
                      </span>
                    @else
                      <span class="inline-flex items-center px-2 py-0.5 rounded-full bg-yellow-100 dark:bg-yellow-900/50 text-yellow-800 dark:text-yellow-300 text-xs font-semibold">
                        {{ $detail->booking->BookingStatus }}
                      </span>
                    @endif
                  </div>
                  <div class="text-xs text-gray-600 dark:text-gray-400 space-y-1">
                    <p>Mã đặt: <span class="font-mono font-semibold text-gray-900 dark:text-white">{{ $detail->booking->BookingCode }}</span></p>
                    <p>Check-in: {{ $detail->CheckinDate->format('d/m/Y') }}</p>
                    <p>Check-out: {{ $detail->CheckoutDate->format('d/m/Y') }}</p>
                  </div>
                </div>
              @endforeach
            </div>
            @if($room->bookingDetails->count() > 5)
              <p class="text-center text-sm text-gray-500 dark:text-gray-400 mt-4">
                Và {{ $room->bookingDetails->count() - 5 }} lượt đặt khác...
              </p>
            @endif
          @else
            <div class="bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-700 rounded-lg p-4">
              <div class="flex items-center gap-3">
                <span class="material-symbols-outlined text-blue-600 dark:text-blue-400 text-2xl">info</span>
                <p class="text-sm text-blue-800 dark:text-blue-300">Phòng chưa có lịch sử đặt phòng.</p>
              </div>
            </div>
          @endif
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
