@extends('admin.layout')

@section('title', 'Chi tiết đặt phòng')

@section('content')
<div class="flex flex-col gap-6">
  <!-- Page Header -->
  <div class="flex items-center justify-between">
    <div>
      <h1 class="text-[#111418] dark:text-white text-[32px] font-black leading-tight tracking-[-0.033em] mb-2">Chi tiết đặt phòng</h1>
      <div class="flex items-center gap-2 text-sm text-[#617589] dark:text-gray-400">
        <a href="{{ route('admin.dashboard') }}" class="hover:text-primary transition-colors">Trang chủ</a>
        <span class="material-symbols-outlined text-base">chevron_right</span>
        <a href="{{ route('admin.bookings.index') }}" class="hover:text-primary transition-colors">Quản lý đặt phòng</a>
        <span class="material-symbols-outlined text-base">chevron_right</span>
        <span class="text-gray-900 dark:text-white">{{ $booking->BookingCode }}</span>
      </div>
    </div>
    <div class="flex items-center gap-3">
      <a href="{{ route('admin.bookings.index') }}" 
         class="inline-flex items-center gap-2 px-6 py-3 bg-gray-500 text-white rounded-lg font-semibold hover:bg-gray-600 transition-colors">
        <span class="material-symbols-outlined text-base">arrow_back</span>
        Quay lại
      </a>
    </div>
  </div>

  <!-- Status & Actions Banner -->
  <div class="bg-white dark:bg-background-dark/70 rounded-xl border border-gray-200/80 dark:border-gray-700/60 shadow-lg p-6">
    <div class="flex items-center justify-between">
      <div class="flex items-center gap-4">
        <div class="flex items-center gap-3">
          <span class="material-symbols-outlined text-4xl text-primary">receipt_long</span>
          <div>
            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Mã đặt phòng</p>
            <p class="text-2xl font-black text-gray-900 dark:text-white font-mono">{{ $booking->BookingCode }}</p>
          </div>
        </div>
        <div class="h-12 w-px bg-gray-300 dark:bg-gray-700"></div>
        <div>
          <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Trạng thái</p>
          @if($booking->BookingStatus == 'Đã thanh toán')
            <span class="inline-flex items-center gap-1 px-4 py-2 rounded-lg bg-green-100 dark:bg-green-900/50 text-green-800 dark:text-green-300 text-base font-bold">
              <span class="material-symbols-outlined text-lg">check_circle</span>
              {{ $booking->BookingStatus }}
            </span>
          @elseif($booking->BookingStatus == 'Đã đặt')
            <span class="inline-flex items-center gap-1 px-4 py-2 rounded-lg bg-yellow-100 dark:bg-yellow-900/50 text-yellow-800 dark:text-yellow-300 text-base font-bold">
              <span class="material-symbols-outlined text-lg">pending</span>
              {{ $booking->BookingStatus }}
            </span>
          @else
            <span class="inline-flex items-center gap-1 px-4 py-2 rounded-lg bg-red-100 dark:bg-red-900/50 text-red-800 dark:text-red-300 text-base font-bold">
              <span class="material-symbols-outlined text-lg">cancel</span>
              {{ $booking->BookingStatus }}
            </span>
          @endif
        </div>
      </div>
      
      <div class="flex items-center gap-3">
        @if($booking->BookingStatus == 'Đã đặt')
          <!-- Mark as Paid Button -->
          <button onclick="showStatusModal('Đã thanh toán')" 
                  class="inline-flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-green-500 to-green-600 text-white rounded-lg font-semibold hover:shadow-lg transition-all">
            <span class="material-symbols-outlined text-base">payments</span>
            Đánh dấu đã thanh toán
          </button>
        @endif
        
        @if($booking->BookingStatus != 'Đã thanh toán')
          <!-- Cancel Button -->
          <button onclick="showCancelModal()" 
                  class="inline-flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-red-500 to-red-600 text-white rounded-lg font-semibold hover:shadow-lg transition-all">
            <span class="material-symbols-outlined text-base">cancel</span>
            Hủy đặt phòng
          </button>
        @endif
      </div>
    </div>
  </div>

  <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Main Information (Left Col - 2/3) -->
    <div class="lg:col-span-2 flex flex-col gap-6">
      <!-- Booking Information Card -->
      <div class="bg-white dark:bg-background-dark/70 rounded-xl border border-gray-200/80 dark:border-gray-700/60 shadow-lg overflow-hidden">
        <div class="bg-gradient-to-r from-primary to-blue-600 px-6 py-4">
          <h2 class="text-white text-xl font-bold flex items-center gap-2">
            <span class="material-symbols-outlined">info</span>
            Thông tin đặt phòng
          </h2>
        </div>
        <div class="p-6">
          <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Left Column -->
            <div class="space-y-4">
              <div class="flex items-start gap-3">
                <span class="material-symbols-outlined text-primary text-2xl">person</span>
                <div>
                  <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Khách hàng</p>
                  <p class="text-base font-semibold text-gray-900 dark:text-white">{{ $booking->user->UserName }}</p>
                  <p class="text-sm text-gray-600 dark:text-gray-400">{{ $booking->user->UserEmail }}</p>
                </div>
              </div>

              <div class="flex items-start gap-3">
                <span class="material-symbols-outlined text-primary text-2xl">calendar_today</span>
                <div>
                  <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Ngày đặt</p>
                  <p class="text-base font-semibold text-gray-900 dark:text-white">{{ $booking->BookingDate->format('d/m/Y') }}</p>
                  <p class="text-xs text-gray-500 dark:text-gray-400">{{ $booking->BookingDate->diffForHumans() }}</p>
                </div>
              </div>

              <div class="flex items-start gap-3">
                <span class="material-symbols-outlined text-green-600 dark:text-green-400 text-2xl">payments</span>
                <div>
                  <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Tổng tiền</p>
                  <p class="text-2xl font-black text-green-600 dark:text-green-400">{{ number_format($booking->TotalPrice, 0, ',', '.') }}đ</p>
                </div>
              </div>
            </div>

            <!-- Right Column -->
            <div class="space-y-4">
              <div class="flex items-start gap-3">
                <span class="material-symbols-outlined text-primary text-2xl">credit_card</span>
                <div>
                  <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Phương thức thanh toán</p>
                  <p class="text-base font-semibold text-gray-900 dark:text-white">
                    @if($booking->PaymentMethod == 'Tại quầy')
                      <span class="inline-flex items-center gap-1 px-3 py-1 rounded-lg bg-blue-100 dark:bg-blue-900/50 text-blue-800 dark:text-blue-300">
                        <span class="material-symbols-outlined text-sm">storefront</span>
                        {{ $booking->PaymentMethod }}
                      </span>
                    @elseif($booking->PaymentMethod == 'Thẻ ghi nợ')
                      <span class="inline-flex items-center gap-1 px-3 py-1 rounded-lg bg-purple-100 dark:bg-purple-900/50 text-purple-800 dark:text-purple-300">
                        <span class="material-symbols-outlined text-sm">credit_card</span>
                        {{ $booking->PaymentMethod }}
                      </span>
                    @elseif($booking->PaymentMethod == 'Thẻ tín dụng')
                      <span class="inline-flex items-center gap-1 px-3 py-1 rounded-lg bg-indigo-100 dark:bg-indigo-900/50 text-indigo-800 dark:text-indigo-300">
                        <span class="material-symbols-outlined text-sm">credit_card</span>
                        {{ $booking->PaymentMethod }}
                      </span>
                    @else
                      <span class="inline-flex items-center gap-1 px-3 py-1 rounded-lg bg-green-100 dark:bg-green-900/50 text-green-800 dark:text-green-300">
                        <span class="material-symbols-outlined text-sm">account_balance_wallet</span>
                        {{ $booking->PaymentMethod }}
                      </span>
                    @endif
                  </p>
                </div>
              </div>

              @if($booking->PaymentDate)
              <div class="flex items-start gap-3">
                <span class="material-symbols-outlined text-primary text-2xl">event_available</span>
                <div>
                  <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Ngày thanh toán</p>
                  <p class="text-base font-semibold text-gray-900 dark:text-white">{{ $booking->PaymentDate->format('d/m/Y') }}</p>
                </div>
              </div>
              @endif

              <div class="flex items-start gap-3">
                <span class="material-symbols-outlined text-primary text-2xl">schedule</span>
                <div>
                  <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Ngày tạo</p>
                  <p class="text-sm text-gray-900 dark:text-white">{{ $booking->created_at->format('d/m/Y H:i') }}</p>
                </div>
              </div>

              <div class="flex items-start gap-3">
                <span class="material-symbols-outlined text-primary text-2xl">update</span>
                <div>
                  <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Cập nhật lần cuối</p>
                  <p class="text-sm text-gray-900 dark:text-white">{{ $booking->updated_at->format('d/m/Y H:i') }}</p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Room Details Card -->
      <div class="bg-white dark:bg-background-dark/70 rounded-xl border border-gray-200/80 dark:border-gray-700/60 shadow-lg overflow-hidden">
        <div class="bg-gradient-to-r from-purple-500 to-purple-600 px-6 py-4">
          <h2 class="text-white text-xl font-bold flex items-center gap-2">
            <span class="material-symbols-outlined">hotel</span>
            Chi tiết phòng đã đặt
          </h2>
        </div>
        <div class="p-6">
          <div class="space-y-4">
            @foreach($booking->bookingDetails as $index => $detail)
            <div class="border border-gray-200 dark:border-gray-700 rounded-lg p-4 hover:shadow-md transition-shadow">
              <div class="flex items-start justify-between mb-4">
                <div class="flex items-center gap-3">
                  <div class="bg-primary/10 rounded-full p-3">
                    <span class="material-symbols-outlined text-primary text-2xl">door_open</span>
                  </div>
                  <div>
                    <p class="text-lg font-bold text-gray-900 dark:text-white">Phòng {{ $detail->room->RoomCode }}</p>
                    <p class="text-sm text-gray-600 dark:text-gray-400">{{ $detail->room->roomType->RoomTypeName }}</p>
                  </div>
                </div>
                <div class="text-right">
                  <p class="text-xs text-gray-500 dark:text-gray-400">Đơn giá</p>
                  <p class="text-lg font-bold text-green-600 dark:text-green-400">{{ number_format($detail->UnitPrice, 0, ',', '.') }}đ</p>
                </div>
              </div>

              <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="flex items-center gap-2 p-3 bg-gray-50 dark:bg-gray-800/50 rounded-lg">
                  <span class="material-symbols-outlined text-blue-600 dark:text-blue-400">login</span>
                  <div>
                    <p class="text-xs text-gray-500 dark:text-gray-400">Check-in</p>
                    <p class="text-sm font-semibold text-gray-900 dark:text-white">{{ $detail->CheckinDate->format('d/m/Y') }}</p>
                  </div>
                </div>

                <div class="flex items-center gap-2 p-3 bg-gray-50 dark:bg-gray-800/50 rounded-lg">
                  <span class="material-symbols-outlined text-orange-600 dark:text-orange-400">logout</span>
                  <div>
                    <p class="text-xs text-gray-500 dark:text-gray-400">Check-out</p>
                    <p class="text-sm font-semibold text-gray-900 dark:text-white">{{ $detail->CheckoutDate->format('d/m/Y') }}</p>
                  </div>
                </div>

                <div class="flex items-center gap-2 p-3 bg-gray-50 dark:bg-gray-800/50 rounded-lg">
                  <span class="material-symbols-outlined text-purple-600 dark:text-purple-400">groups</span>
                  <div>
                    <p class="text-xs text-gray-500 dark:text-gray-400">Số khách</p>
                    <p class="text-sm font-semibold text-gray-900 dark:text-white">{{ $detail->CustomerNumber }} người</p>
                  </div>
                </div>
              </div>

              <div class="mt-4 pt-4 border-t border-gray-200 dark:border-gray-700">
                <div class="flex items-center justify-between">
                  <div class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-gray-600 dark:text-gray-400 text-sm">event</span>
                    <span class="text-sm text-gray-600 dark:text-gray-400">
                      Số đêm: <span class="font-semibold text-gray-900 dark:text-white">{{ $detail->calculateTotalDays() }}</span>
                    </span>
                  </div>
                  <div class="text-right">
                    <p class="text-xs text-gray-500 dark:text-gray-400">Thành tiền</p>
                    <p class="text-lg font-bold text-primary">{{ number_format($detail->calculateTotalPrice(), 0, ',', '.') }}đ</p>
                  </div>
                </div>
              </div>
            </div>
            @endforeach
          </div>
        </div>
      </div>
    </div>

    <!-- Sidebar (Right Col - 1/3) -->
    <div class="flex flex-col gap-6">
      <!-- Summary Card -->
      <div class="bg-white dark:bg-background-dark/70 rounded-xl border border-gray-200/80 dark:border-gray-700/60 shadow-lg overflow-hidden">
        <div class="bg-gradient-to-r from-green-500 to-green-600 px-6 py-4">
          <h2 class="text-white text-lg font-bold flex items-center gap-2">
            <span class="material-symbols-outlined">summarize</span>
            Tóm tắt
          </h2>
        </div>
        <div class="p-6 space-y-4">
          <div class="flex items-center justify-between p-3 bg-gray-50 dark:bg-gray-800/50 rounded-lg">
            <div class="flex items-center gap-2">
              <span class="material-symbols-outlined text-gray-600 dark:text-gray-400">hotel</span>
              <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Số phòng</span>
            </div>
            <span class="text-lg font-bold text-gray-900 dark:text-white">{{ $booking->bookingDetails->count() }}</span>
          </div>

          @php
            $totalNights = $booking->bookingDetails->sum(function($detail) {
              return $detail->calculateTotalDays();
            });
          @endphp
          <div class="flex items-center justify-between p-3 bg-gray-50 dark:bg-gray-800/50 rounded-lg">
            <div class="flex items-center gap-2">
              <span class="material-symbols-outlined text-gray-600 dark:text-gray-400">nights_stay</span>
              <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Tổng số đêm</span>
            </div>
            <span class="text-lg font-bold text-gray-900 dark:text-white">{{ $totalNights }}</span>
          </div>

          <div class="flex items-center justify-between p-3 bg-gray-50 dark:bg-gray-800/50 rounded-lg">
            <div class="flex items-center gap-2">
              <span class="material-symbols-outlined text-gray-600 dark:text-gray-400">group</span>
              <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Tổng khách</span>
            </div>
            <span class="text-lg font-bold text-gray-900 dark:text-white">{{ $booking->bookingDetails->sum('CustomerNumber') }} người</span>
          </div>

          <div class="border-t border-gray-200 dark:border-gray-700 pt-4 mt-4">
            <div class="flex items-center justify-between">
              <span class="text-base font-semibold text-gray-700 dark:text-gray-300">Tổng thanh toán</span>
              <span class="text-2xl font-black text-green-600 dark:text-green-400">{{ number_format($booking->TotalPrice, 0, ',', '.') }}đ</span>
            </div>
          </div>
        </div>
      </div>

      <!-- Customer Info Card -->
      <div class="bg-white dark:bg-background-dark/70 rounded-xl border border-gray-200/80 dark:border-gray-700/60 shadow-lg overflow-hidden">
        <div class="bg-gradient-to-r from-indigo-500 to-indigo-600 px-6 py-4">
          <h2 class="text-white text-lg font-bold flex items-center gap-2">
            <span class="material-symbols-outlined">person_pin</span>
            Thông tin khách hàng
          </h2>
        </div>
        <div class="p-6 space-y-4">
          @if($booking->user->Avatar)
          <div class="flex justify-center mb-4">
            <img src="{{ $booking->user->is_google_user ? $booking->user->Avatar : asset($booking->user->Avatar) }}" 
                 alt="Avatar" 
                 class="w-24 h-24 rounded-full border-4 border-gray-200 dark:border-gray-700 object-cover shadow-lg">
          </div>
          @endif

          <div>
            <p class="text-xs text-gray-500 dark:text-gray-400 mb-1">Họ và tên</p>
            <p class="text-base font-semibold text-gray-900 dark:text-white">{{ $booking->user->UserName }}</p>
          </div>

          <div>
            <p class="text-xs text-gray-500 dark:text-gray-400 mb-1">Email</p>
            <p class="text-sm text-gray-700 dark:text-gray-300 break-all">{{ $booking->user->UserEmail }}</p>
          </div>

          @if($booking->user->UserGender)
          <div>
            <p class="text-xs text-gray-500 dark:text-gray-400 mb-1">Giới tính</p>
            <p class="text-sm text-gray-700 dark:text-gray-300">{{ $booking->user->UserGender }}</p>
          </div>
          @endif

          @if($booking->user->UserBirthDate)
          <div>
            <p class="text-xs text-gray-500 dark:text-gray-400 mb-1">Ngày sinh</p>
            <p class="text-sm text-gray-700 dark:text-gray-300">{{ $booking->user->UserBirthDate->format('d/m/Y') }}</p>
          </div>
          @endif

          <div class="pt-4 border-t border-gray-200 dark:border-gray-700">
            <a href="{{ route('admin.users.show', $booking->user->UserID) }}" 
               class="flex items-center justify-center gap-2 w-full px-4 py-2 bg-primary hover:bg-blue-600 text-white rounded-lg font-semibold transition-colors">
              <span class="material-symbols-outlined text-sm">visibility</span>
              Xem hồ sơ đầy đủ
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Change Status Modal -->
<div id="statusModal" class="hidden fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4">
  <div class="bg-white dark:bg-background-dark rounded-xl shadow-2xl max-w-md w-full overflow-hidden">
    <div class="bg-gradient-to-r from-green-500 to-green-600 px-6 py-4">
      <h3 class="text-white text-xl font-bold flex items-center gap-2">
        <span class="material-symbols-outlined">check_circle</span>
        Xác nhận thanh toán
      </h3>
    </div>
    <div class="p-6">
      <p class="text-gray-700 dark:text-gray-300 mb-4">
        Xác nhận đặt phòng <strong class="text-gray-900 dark:text-white">{{ $booking->BookingCode }}</strong> đã được thanh toán?
      </p>
      <div class="bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-700 rounded-lg p-4">
        <div class="flex items-center gap-3">
          <span class="material-symbols-outlined text-green-600 dark:text-green-400">info</span>
          <p class="text-sm text-green-800 dark:text-green-300">Trạng thái sẽ được cập nhật thành "Đã thanh toán"</p>
        </div>
      </div>
    </div>
    <div class="bg-gray-50 dark:bg-gray-800 px-6 py-4 flex items-center justify-end gap-3">
      <button type="button" onclick="document.getElementById('statusModal').classList.add('hidden')" 
              class="px-4 py-2 bg-gray-500 text-white rounded-lg font-semibold hover:bg-gray-600 transition-colors">
        Hủy
      </button>
      <form id="statusForm" action="{{ route('admin.bookings.changeStatus', $booking) }}" method="POST" class="inline">
        @csrf
        @method('PUT')
        <input type="hidden" name="status" id="statusInput" value="">
        <button type="submit" 
                class="inline-flex items-center gap-2 px-4 py-2 bg-gradient-to-r from-green-500 to-green-600 text-white rounded-lg font-semibold hover:shadow-lg transition-all">
          <span class="material-symbols-outlined text-base">check_circle</span>
          Xác nhận
        </button>
      </form>
    </div>
  </div>
</div>

<!-- Cancel Modal -->
<div id="cancelModal" class="hidden fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4">
  <div class="bg-white dark:bg-background-dark rounded-xl shadow-2xl max-w-md w-full overflow-hidden">
    <div class="bg-gradient-to-r from-red-500 to-red-600 px-6 py-4">
      <h3 class="text-white text-xl font-bold flex items-center gap-2">
        <span class="material-symbols-outlined">warning</span>
        Xác nhận hủy đặt phòng
      </h3>
    </div>
    <div class="p-6">
      <p class="text-gray-700 dark:text-gray-300 mb-4">
        Bạn có chắc chắn muốn hủy đặt phòng <strong class="text-gray-900 dark:text-white">{{ $booking->BookingCode }}</strong>?
      </p>
      <div class="bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-700 rounded-lg p-4 mb-4">
        <div class="flex items-center gap-3">
          <span class="material-symbols-outlined text-red-600 dark:text-red-400">error</span>
          <p class="text-sm text-red-800 dark:text-red-300 font-medium">Hành động này không thể hoàn tác!</p>
        </div>
      </div>
    </div>
    <div class="bg-gray-50 dark:bg-gray-800 px-6 py-4 flex items-center justify-end gap-3">
      <button type="button" onclick="document.getElementById('cancelModal').classList.add('hidden')" 
              class="px-4 py-2 bg-gray-500 text-white rounded-lg font-semibold hover:bg-gray-600 transition-colors">
        Đóng
      </button>
      <form action="{{ route('admin.bookings.cancel', $booking) }}" method="POST" class="inline">
        @csrf
        @method('DELETE')
        <button type="submit" 
                class="inline-flex items-center gap-2 px-4 py-2 bg-gradient-to-r from-red-500 to-red-600 text-white rounded-lg font-semibold hover:shadow-lg transition-all">
          <span class="material-symbols-outlined text-base">cancel</span>
          Hủy đặt phòng
        </button>
      </form>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
function showStatusModal(status) {
  document.getElementById('statusInput').value = status;
  document.getElementById('statusModal').classList.remove('hidden');
}

function showCancelModal() {
  document.getElementById('cancelModal').classList.remove('hidden');
}
</script>
@endpush
