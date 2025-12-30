@extends('employee.layout')

@section('title', 'Employee Dashboard - KKT Hotel')

@section('page-title', 'Dashboard Nhân viên')

@section('page-description', 'Tổng quan hoạt động và thao tác nhanh')

@section('content')
<!-- Stats Cards -->
<div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4 mb-6">
  <!-- Total Bookings -->
  <div class="bg-gradient-to-br from-blue-500 to-blue-600 dark:from-blue-600 dark:to-blue-700 text-white rounded-xl shadow-lg p-6">
    <div class="flex items-center justify-between">
      <div>
        <p class="text-blue-100 text-sm font-medium">Tổng đặt phòng</p>
        <p class="text-3xl font-bold mt-1">{{ number_format($totalBookings ?? 0) }}</p>
      </div>
      <span class="material-symbols-outlined text-5xl text-blue-200 opacity-50">calendar_month</span>
    </div>
  </div>

  <!-- Today's Bookings -->
  <div class="bg-gradient-to-br from-yellow-500 to-yellow-600 dark:from-yellow-600 dark:to-yellow-700 text-white rounded-xl shadow-lg p-6">
    <div class="flex items-center justify-between">
      <div>
        <p class="text-yellow-100 text-sm font-medium">Đặt phòng hôm nay</p>
        <p class="text-3xl font-bold mt-1">{{ number_format($todayBookings ?? 0) }}</p>
      </div>
      <span class="material-symbols-outlined text-5xl text-yellow-200 opacity-50">schedule</span>
    </div>
  </div>

  <!-- Pending Check-ins -->
  <div class="bg-gradient-to-br from-green-500 to-green-600 dark:from-green-600 dark:to-green-700 text-white rounded-xl shadow-lg p-6">
    <div class="flex items-center justify-between">
      <div>
        <p class="text-green-100 text-sm font-medium">Chờ nhận phòng</p>
        <p class="text-3xl font-bold mt-1">{{ number_format($pendingCheckIns ?? 0) }}</p>
      </div>
      <span class="material-symbols-outlined text-5xl text-green-200 opacity-50">login</span>
    </div>
  </div>

  <!-- Occupied Rooms -->
  <div class="bg-gradient-to-br from-red-500 to-red-600 dark:from-red-600 dark:to-red-700 text-white rounded-xl shadow-lg p-6">
    <div class="flex items-center justify-between">
      <div>
        <p class="text-red-100 text-sm font-medium">Phòng đã thuê</p>
        <p class="text-3xl font-bold mt-1">{{ number_format($occupiedRooms ?? 0) }}</p>
      </div>
      <span class="material-symbols-outlined text-5xl text-red-200 opacity-50">hotel</span>
    </div>
  </div>
</div>

<!-- Main Content Grid -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
  <!-- Quick Actions -->
  <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6">
    <div class="flex items-center gap-3 mb-4">
      <span class="material-symbols-outlined text-primary text-3xl">bolt</span>
      <h3 class="text-xl font-bold text-[#111418] dark:text-white">Thao tác nhanh</h3>
    </div>
    <div class="flex flex-col gap-3">
      <a href="{{ route('employee.booking-processing') }}" class="flex items-center gap-3 bg-primary hover:bg-blue-600 text-white rounded-lg px-4 py-3 transition-colors">
        <span class="material-symbols-outlined">search</span>
        <span class="font-medium">Tìm kiếm đặt phòng</span>
      </a>
      <a href="{{ route('employee.booking-processing') }}?status=booked" class="flex items-center gap-3 bg-blue-500 hover:bg-blue-600 text-white rounded-lg px-4 py-3 transition-colors">
        <span class="material-symbols-outlined">list</span>
        <span class="font-medium">Danh sách chờ check-in</span>
      </a>
      <a href="{{ route('employee.booking-processing') }}?status=occupied" class="flex items-center gap-3 bg-green-500 hover:bg-green-600 text-white rounded-lg px-4 py-3 transition-colors">
        <span class="material-symbols-outlined">logout</span>
        <span class="font-medium">Danh sách chờ check-out</span>
      </a>
    </div>
  </div>

  <!-- Workflow Guide -->
  <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6">
    <div class="flex items-center gap-3 mb-4">
      <span class="material-symbols-outlined text-primary text-3xl">info</span>
      <h3 class="text-xl font-bold text-[#111418] dark:text-white">Quy trình làm việc</h3>
    </div>
    <div class="space-y-4">
      <div class="flex gap-3">
        <div class="flex-shrink-0">
          <div class="w-10 h-10 bg-blue-100 dark:bg-blue-900/30 rounded-full flex items-center justify-center">
            <span class="material-symbols-outlined text-blue-600 dark:text-blue-400">search</span>
          </div>
        </div>
        <div>
          <h4 class="font-semibold text-[#111418] dark:text-white">Tìm kiếm đặt phòng</h4>
          <p class="text-sm text-[#617589] dark:text-gray-400">Sử dụng mã đặt phòng hoặc số điện thoại khách hàng để tìm kiếm.</p>
        </div>
      </div>
      <div class="flex gap-3">
        <div class="flex-shrink-0">
          <div class="w-10 h-10 bg-yellow-100 dark:bg-yellow-900/30 rounded-full flex items-center justify-center">
            <span class="material-symbols-outlined text-yellow-600 dark:text-yellow-400">login</span>
          </div>
        </div>
        <div>
          <h4 class="font-semibold text-[#111418] dark:text-white">Check-in khách hàng</h4>
          <p class="text-sm text-[#617589] dark:text-gray-400">Xác nhận thông tin và thực hiện check-in cho khách hàng.</p>
        </div>
      </div>
      <div class="flex gap-3">
        <div class="flex-shrink-0">
          <div class="w-10 h-10 bg-red-100 dark:bg-red-900/30 rounded-full flex items-center justify-center">
            <span class="material-symbols-outlined text-red-600 dark:text-red-400">logout</span>
          </div>
        </div>
        <div>
          <h4 class="font-semibold text-[#111418] dark:text-white">Check-out và thanh toán</h4>
          <p class="text-sm text-[#617589] dark:text-gray-400">Tính toán chi phí phát sinh (nếu có) và hoàn tất thanh toán.</p>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Welcome Message -->
<div class="bg-gradient-to-r from-primary/10 to-blue-500/10 dark:from-primary/20 dark:to-blue-500/20 rounded-xl shadow-lg p-6 mt-6">
  <h3 class="text-xl font-bold text-[#111418] dark:text-white mb-3">
    Xin chào, {{ $user->UserName }}! 👋
  </h3>
  <p class="text-[#617589] dark:text-gray-300 mb-3">Chào mừng bạn đến với hệ thống quản lý nhân viên KKT Hotel. Bạn có thể:</p>
  <ul class="space-y-2 text-[#617589] dark:text-gray-300">
    <li class="flex items-start gap-2">
      <span class="material-symbols-outlined text-green-600 dark:text-green-400 text-xl mt-0.5">check_circle</span>
      <span><strong class="text-[#111418] dark:text-white">Quản lý đặt phòng:</strong> Tìm kiếm, check-in và check-out khách hàng</span>
    </li>
    <li class="flex items-start gap-2">
      <span class="material-symbols-outlined text-green-600 dark:text-green-400 text-xl mt-0.5">check_circle</span>
      <span><strong class="text-[#111418] dark:text-white">Xử lý thanh toán:</strong> Tính toán chi phí phát sinh và hoàn tất giao dịch</span>
    </li>
    <li class="flex items-start gap-2">
      <span class="material-symbols-outlined text-green-600 dark:text-green-400 text-xl mt-0.5">check_circle</span>
      <span><strong class="text-[#111418] dark:text-white">Cập nhật trạng thái:</strong> Thay đổi trạng thái đặt phòng theo quy trình</span>
    </li>
  </ul>
  <div class="mt-4 flex items-start gap-2 text-sm text-[#617589] dark:text-gray-400 bg-white/50 dark:bg-black/20 p-3 rounded-lg">
    <span class="material-symbols-outlined text-blue-600 dark:text-blue-400">info</span>
    <span><strong>Lưu ý:</strong> Bạn chỉ có quyền truy cập vào chức năng quản lý đặt phòng. Để quản lý người dùng và phòng, vui lòng liên hệ quản trị viên.</span>
  </div>
</div>
@endsection