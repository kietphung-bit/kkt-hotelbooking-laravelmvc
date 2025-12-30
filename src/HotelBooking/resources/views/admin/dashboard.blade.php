@extends('admin.layout')

@section('title', 'Admin Dashboard')

@section('content')
<div class="flex flex-col gap-6">
  <!-- Page Heading -->
  <div class="flex flex-col gap-2">
    <h1 class="text-[#111418] dark:text-white text-4xl font-black leading-tight tracking-[-0.033em]">Dashboard</h1>
    <p class="text-[#617589] dark:text-gray-400 text-base font-normal leading-normal">Chào mừng đến với trang quản trị hệ thống Hotel Booking</p>
  </div>

  <!-- Stats Cards Grid -->
  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
    <!-- Total Users Card -->
    <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl shadow-lg hover:shadow-xl transition-shadow overflow-hidden">
      <div class="p-6">
        <div class="flex items-center justify-between">
          <div class="flex-1">
            <p class="text-blue-100 text-sm font-medium mb-1">Tổng số người dùng</p>
            <h3 class="text-white text-3xl font-black">{{ $userCount ?? 0 }}</h3>
            <p class="text-blue-100 text-xs mt-2">Tất cả vai trò</p>
          </div>
          <div class="bg-white/20 rounded-full p-4">
            <span class="material-symbols-outlined text-white text-4xl">group</span>
          </div>
        </div>
        <a href="{{ route('admin.users.index') }}" 
           class="mt-4 flex items-center gap-2 text-white text-sm font-semibold hover:gap-3 transition-all">
          Xem chi tiết
          <span class="material-symbols-outlined text-base">arrow_forward</span>
        </a>
      </div>
    </div>

    <!-- Total Rooms Card -->
    <div class="bg-gradient-to-br from-green-500 to-green-600 rounded-xl shadow-lg hover:shadow-xl transition-shadow overflow-hidden">
      <div class="p-6">
        <div class="flex items-center justify-between">
          <div class="flex-1">
            <p class="text-green-100 text-sm font-medium mb-1">Tổng số phòng</p>
            <h3 class="text-white text-3xl font-black">{{ $totalRooms ?? 0 }}</h3>
            <p class="text-green-100 text-xs mt-2">Toàn bộ khách sạn</p>
          </div>
          <div class="bg-white/20 rounded-full p-4">
            <span class="material-symbols-outlined text-white text-4xl">hotel</span>
          </div>
        </div>
        <a href="{{ route('admin.rooms.index') }}" 
           class="mt-4 flex items-center gap-2 text-white text-sm font-semibold hover:gap-3 transition-all">
          Xem chi tiết
          <span class="material-symbols-outlined text-base">arrow_forward</span>
        </a>
      </div>
    </div>

    <!-- Available Rooms Card -->
    <div class="bg-gradient-to-br from-purple-500 to-purple-600 rounded-xl shadow-lg hover:shadow-xl transition-shadow overflow-hidden">
      <div class="p-6">
        <div class="flex items-center justify-between">
          <div class="flex-1">
            <p class="text-purple-100 text-sm font-medium mb-1">Phòng sẵn sàng</p>
            <h3 class="text-white text-3xl font-black">{{ $availableRooms ?? 0 }}</h3>
            <p class="text-purple-100 text-xs mt-2">Có thể đặt ngay</p>
          </div>
          <div class="bg-white/20 rounded-full p-4">
            <span class="material-symbols-outlined text-white text-4xl">check_circle</span>
          </div>
        </div>
        <a href="{{ route('admin.rooms.index') }}" 
           class="mt-4 flex items-center gap-2 text-white text-sm font-semibold hover:gap-3 transition-all">
          Xem chi tiết
          <span class="material-symbols-outlined text-base">arrow_forward</span>
        </a>
      </div>
    </div>

    <!-- Total Bookings Card -->
    <div class="bg-gradient-to-br from-orange-500 to-orange-600 rounded-xl shadow-lg hover:shadow-xl transition-shadow overflow-hidden">
      <div class="p-6">
        <div class="flex items-center justify-between">
          <div class="flex-1">
            <p class="text-orange-100 text-sm font-medium mb-1">Tổng đặt phòng</p>
            <h3 class="text-white text-3xl font-black">{{ $totalBookings ?? 0 }}</h3>
            <p class="text-orange-100 text-xs mt-2">Tất cả thời gian</p>
          </div>
          <div class="bg-white/20 rounded-full p-4">
            <span class="material-symbols-outlined text-white text-4xl">book_online</span>
          </div>
        </div>
        <a href="{{ route('admin.bookings.index') }}" 
           class="mt-4 flex items-center gap-2 text-white text-sm font-semibold hover:gap-3 transition-all">
          Xem chi tiết
          <span class="material-symbols-outlined text-base">arrow_forward</span>
        </a>
      </div>
    </div>
  </div>

  <!-- Secondary Stats Grid -->
  <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
    <!-- Admins -->
    <div class="bg-white dark:bg-background-dark/70 rounded-xl border border-gray-200/80 dark:border-gray-700/60 shadow-md p-6">
      <div class="flex items-center gap-4">
        <div class="bg-red-100 dark:bg-red-900/30 rounded-full p-3">
          <span class="material-symbols-outlined text-red-600 dark:text-red-400 text-2xl">admin_panel_settings</span>
        </div>
        <div>
          <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Quản trị viên</p>
          <h4 class="text-2xl font-bold text-gray-900 dark:text-white">{{ $adminCount ?? 0 }}</h4>
        </div>
      </div>
    </div>

    <!-- Staff -->
    <div class="bg-white dark:bg-background-dark/70 rounded-xl border border-gray-200/80 dark:border-gray-700/60 shadow-md p-6">
      <div class="flex items-center gap-4">
        <div class="bg-yellow-100 dark:bg-yellow-900/30 rounded-full p-3">
          <span class="material-symbols-outlined text-yellow-600 dark:text-yellow-400 text-2xl">badge</span>
        </div>
        <div>
          <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Nhân viên</p>
          <h4 class="text-2xl font-bold text-gray-900 dark:text-white">{{ $staffCount ?? 0 }}</h4>
        </div>
      </div>
    </div>

    <!-- Customers -->
    <div class="bg-white dark:bg-background-dark/70 rounded-xl border border-gray-200/80 dark:border-gray-700/60 shadow-md p-6">
      <div class="flex items-center gap-4">
        <div class="bg-indigo-100 dark:bg-indigo-900/30 rounded-full p-3">
          <span class="material-symbols-outlined text-indigo-600 dark:text-indigo-400 text-2xl">person</span>
        </div>
        <div>
          <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Khách hàng</p>
          <h4 class="text-2xl font-bold text-gray-900 dark:text-white">{{ $customerCount ?? 0 }}</h4>
        </div>
      </div>
    </div>
  </div>

  <!-- Welcome Card & Quick Info -->
  <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Welcome Card -->
    <div class="lg:col-span-2">
      <div class="bg-gradient-to-br from-primary to-blue-600 rounded-xl shadow-lg overflow-hidden">
        <div class="p-8">
          <div class="flex items-start justify-between">
            <div class="flex-1">
              <h2 class="text-white text-2xl font-bold mb-2">
                Xin chào, {{ Auth::user()->UserName }}! 👋
              </h2>
              <p class="text-blue-100 text-base mb-6">
                Chào mừng bạn đến với trang quản trị hệ thống Hotel Booking. 
                Từ đây bạn có thể quản lý toàn bộ hệ thống khách sạn một cách dễ dàng.
              </p>
              <div class="flex flex-wrap gap-4">
                <a href="{{ route('admin.rooms.index') }}" 
                   class="inline-flex items-center gap-2 bg-white text-primary px-6 py-3 rounded-lg font-semibold hover:bg-blue-50 transition-colors">
                  <span class="material-symbols-outlined text-base">hotel</span>
                  Quản lý phòng
                </a>
                <a href="{{ route('admin.bookings.index') }}" 
                   class="inline-flex items-center gap-2 bg-white/20 text-white px-6 py-3 rounded-lg font-semibold hover:bg-white/30 transition-colors">
                  <span class="material-symbols-outlined text-base">book_online</span>
                  Xem đặt phòng
                </a>
              </div>
            </div>
            <div class="hidden lg:block">
              <span class="material-symbols-outlined text-white/20 text-9xl">dashboard</span>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Quick Info Card -->
    <div class="lg:col-span-1">
      <div class="bg-white dark:bg-background-dark/70 rounded-xl border border-gray-200/80 dark:border-gray-700/60 shadow-lg p-6">
        <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4 flex items-center gap-2">
          <span class="material-symbols-outlined text-primary">info</span>
          Thông tin nhanh
        </h3>
        <div class="space-y-4">
          <div class="flex items-center gap-3 p-3 bg-gray-50 dark:bg-gray-800/50 rounded-lg">
            <span class="material-symbols-outlined text-blue-600 dark:text-blue-400">calendar_today</span>
            <div>
              <p class="text-xs text-gray-500 dark:text-gray-400">Ngày hôm nay</p>
              <p class="text-sm font-semibold text-gray-900 dark:text-white">{{ date('d/m/Y') }}</p>
            </div>
          </div>
          <div class="flex items-center gap-3 p-3 bg-gray-50 dark:bg-gray-800/50 rounded-lg">
            <span class="material-symbols-outlined text-green-600 dark:text-green-400">schedule</span>
            <div>
              <p class="text-xs text-gray-500 dark:text-gray-400">Thời gian</p>
              <p class="text-sm font-semibold text-gray-900 dark:text-white" id="current-time">{{ date('H:i:s') }}</p>
            </div>
          </div>
          <div class="flex items-center gap-3 p-3 bg-gray-50 dark:bg-gray-800/50 rounded-lg">
            <span class="material-symbols-outlined text-purple-600 dark:text-purple-400">account_circle</span>
            <div>
              <p class="text-xs text-gray-500 dark:text-gray-400">Vai trò</p>
              <p class="text-sm font-semibold text-gray-900 dark:text-white">
                @if(Auth::user()->role->RoleCode == 'ADM')
                  Quản trị viên
                @elseif(Auth::user()->role->RoleCode == 'EMP')
                  Nhân viên
                @else
                  Khách hàng
                @endif
              </p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Room Status Overview -->
  <div class="bg-white dark:bg-background-dark/70 rounded-xl border border-gray-200/80 dark:border-gray-700/60 shadow-lg overflow-hidden">
    <div class="p-6">
      <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-6 flex items-center gap-2">
        <span class="material-symbols-outlined text-primary">pie_chart</span>
        Tổng quan trạng thái phòng
      </h3>
      <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Available -->
        <div class="text-center">
          <div class="relative inline-flex items-center justify-center w-32 h-32 mb-4">
            <svg class="w-32 h-32 transform -rotate-90">
              <circle cx="64" cy="64" r="56" stroke="currentColor" stroke-width="8" fill="none" class="text-gray-200 dark:text-gray-700" />
              <circle cx="64" cy="64" r="56" stroke="currentColor" stroke-width="8" fill="none" 
                      class="text-green-500"
                      stroke-dasharray="{{ $totalRooms > 0 ? (($availableRooms / $totalRooms) * 352) : 0 }} 352"
                      stroke-linecap="round" />
            </svg>
            <div class="absolute inset-0 flex items-center justify-center">
              <span class="text-2xl font-bold text-gray-900 dark:text-white">{{ $totalRooms > 0 ? round(($availableRooms / $totalRooms) * 100) : 0 }}%</span>
            </div>
          </div>
          <p class="text-sm font-medium text-gray-500 dark:text-gray-400 mb-1">Sẵn sàng</p>
          <p class="text-2xl font-bold text-green-600 dark:text-green-400">{{ $availableRooms ?? 0 }}</p>
        </div>

        <!-- Occupied -->
        <div class="text-center">
          <div class="relative inline-flex items-center justify-center w-32 h-32 mb-4">
            <svg class="w-32 h-32 transform -rotate-90">
              <circle cx="64" cy="64" r="56" stroke="currentColor" stroke-width="8" fill="none" class="text-gray-200 dark:text-gray-700" />
              <circle cx="64" cy="64" r="56" stroke="currentColor" stroke-width="8" fill="none" 
                      class="text-yellow-500"
                      stroke-dasharray="{{ $totalRooms > 0 ? (($occupiedRooms / $totalRooms) * 352) : 0 }} 352"
                      stroke-linecap="round" />
            </svg>
            <div class="absolute inset-0 flex items-center justify-center">
              <span class="text-2xl font-bold text-gray-900 dark:text-white">{{ $totalRooms > 0 ? round(($occupiedRooms / $totalRooms) * 100) : 0 }}%</span>
            </div>
          </div>
          <p class="text-sm font-medium text-gray-500 dark:text-gray-400 mb-1">Đã cho thuê</p>
          <p class="text-2xl font-bold text-yellow-600 dark:text-yellow-400">{{ $occupiedRooms ?? 0 }}</p>
        </div>

        <!-- Maintenance -->
        <div class="text-center">
          <div class="relative inline-flex items-center justify-center w-32 h-32 mb-4">
            <svg class="w-32 h-32 transform -rotate-90">
              <circle cx="64" cy="64" r="56" stroke="currentColor" stroke-width="8" fill="none" class="text-gray-200 dark:text-gray-700" />
              <circle cx="64" cy="64" r="56" stroke="currentColor" stroke-width="8" fill="none" 
                      class="text-red-500"
                      stroke-dasharray="{{ $totalRooms > 0 ? (($maintenanceRooms / $totalRooms) * 352) : 0 }} 352"
                      stroke-linecap="round" />
            </svg>
            <div class="absolute inset-0 flex items-center justify-center">
              <span class="text-2xl font-bold text-gray-900 dark:text-white">{{ $totalRooms > 0 ? round(($maintenanceRooms / $totalRooms) * 100) : 0 }}%</span>
            </div>
          </div>
          <p class="text-sm font-medium text-gray-500 dark:text-gray-400 mb-1">Bảo trì</p>
          <p class="text-2xl font-bold text-red-600 dark:text-red-400">{{ $maintenanceRooms ?? 0 }}</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Recent Bookings Table -->
  @if(isset($recentBookings) && $recentBookings->count() > 0)
  <div class="bg-white dark:bg-background-dark/70 rounded-xl border border-gray-200/80 dark:border-gray-700/60 shadow-lg overflow-hidden">
    <div class="p-6">
      <div class="flex items-center justify-between mb-6">
        <h3 class="text-lg font-semibold text-gray-900 dark:text-white flex items-center gap-2">
          <span class="material-symbols-outlined text-primary">receipt_long</span>
          Đặt phòng gần đây
        </h3>
        <a href="{{ route('admin.bookings.index') }}" 
           class="text-sm font-semibold text-primary hover:underline flex items-center gap-1">
          Xem tất cả
          <span class="material-symbols-outlined text-base">arrow_forward</span>
        </a>
      </div>
      <div class="overflow-x-auto">
        <table class="w-full text-left">
          <thead class="bg-gray-50 dark:bg-white/5 border-b border-gray-200 dark:border-gray-700">
            <tr>
              <th class="px-4 py-3 text-xs font-semibold text-gray-500 dark:text-gray-400">Mã đặt</th>
              <th class="px-4 py-3 text-xs font-semibold text-gray-500 dark:text-gray-400">Khách hàng</th>
              <th class="px-4 py-3 text-xs font-semibold text-gray-500 dark:text-gray-400">Phòng</th>
              <th class="px-4 py-3 text-xs font-semibold text-gray-500 dark:text-gray-400">Ngày đặt</th>
              <th class="px-4 py-3 text-xs font-semibold text-gray-500 dark:text-gray-400">Tổng tiền</th>
              <th class="px-4 py-3 text-xs font-semibold text-gray-500 dark:text-gray-400">Trạng thái</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
            @foreach($recentBookings as $booking)
            <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/50 transition-colors">
              <td class="px-4 py-3 text-sm font-mono font-medium text-gray-900 dark:text-white">{{ $booking->BookingCode }}</td>
              <td class="px-4 py-3 text-sm text-gray-700 dark:text-gray-300">{{ $booking->user->UserName }}</td>
              <td class="px-4 py-3 text-sm text-gray-600 dark:text-gray-400">
                @if($booking->bookingDetails->count() > 0)
                  {{ $booking->bookingDetails->first()->room->RoomNumber }}
                  @if($booking->bookingDetails->count() > 1)
                    <span class="text-xs text-gray-500 dark:text-gray-500">+{{ $booking->bookingDetails->count() - 1 }}</span>
                  @endif
                @else
                  <span class="text-gray-400">-</span>
                @endif
              </td>
              <td class="px-4 py-3 text-sm text-gray-500 dark:text-gray-400">{{ $booking->BookingDate->format('d/m/Y') }}</td>
              <td class="px-4 py-3 text-sm font-semibold text-gray-900 dark:text-white">{{ number_format($booking->TotalPrice, 0, ',', '.') }}đ</td>
              <td class="px-4 py-3">
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
                  @if($booking->BookingStatus == 'Đã thanh toán') bg-green-100 dark:bg-green-900/50 text-green-800 dark:text-green-300
                  @elseif($booking->BookingStatus == 'Đã nhận phòng') bg-blue-100 dark:bg-blue-900/50 text-blue-800 dark:text-blue-300
                  @else bg-yellow-100 dark:bg-yellow-900/50 text-yellow-800 dark:text-yellow-300 @endif">
                  {{ $booking->BookingStatus }}
                </span>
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
@endsection

@push('scripts')
<script>
function updateTime() {
  const now = new Date();
  const timeString = now.toLocaleTimeString('vi-VN');
  const timeElement = document.getElementById('current-time');
  if (timeElement) {
    timeElement.textContent = timeString;
  }
}

setInterval(updateTime, 1000);
</script>
@endpush