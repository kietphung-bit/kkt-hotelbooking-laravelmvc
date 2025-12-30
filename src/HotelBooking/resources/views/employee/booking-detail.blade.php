@extends('employee.layout')

@section('title', 'Chi tiết đặt phòng - Employee')

@section('page-title', 'Chi tiết đặt phòng')

@section('page-description', 'Xem chi tiết và xử lý đặt phòng: ' . $booking->BookingCode)

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
  <!-- Main Content - Left Side -->
  <div class="lg:col-span-2 space-y-6">
    
    <!-- Booking Information -->
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6">
      <div class="flex items-center gap-3 mb-4">
        <span class="material-symbols-outlined text-primary text-3xl">info</span>
        <h3 class="text-xl font-bold text-[#111418] dark:text-white">Thông tin đặt phòng</h3>
      </div>
      <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="space-y-3">
          <div class="flex justify-between py-2 border-b border-gray-200 dark:border-gray-700">
            <span class="text-[#617589] dark:text-gray-400">Mã đặt phòng:</span>
            <span class="font-semibold text-primary">{{ $booking->BookingCode }}</span>
          </div>
          <div class="flex justify-between py-2 border-b border-gray-200 dark:border-gray-700">
            <span class="text-[#617589] dark:text-gray-400">Ngày đặt:</span>
            <span class="font-medium text-[#111418] dark:text-white">{{ \Carbon\Carbon::parse($booking->BookingDate)->format('d/m/Y H:i') }}</span>
          </div>
          <div class="flex justify-between py-2 border-b border-gray-200 dark:border-gray-700">
            <span class="text-[#617589] dark:text-gray-400">Trạng thái:</span>
            @if($booking->BookingStatus === 'Đã đặt')
              <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 dark:bg-yellow-900 text-yellow-800 dark:text-yellow-200">
                {{ $booking->BookingStatus }}
              </span>
            @elseif($booking->BookingStatus === 'Đã thanh toán')
              <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-200">
                {{ $booking->BookingStatus }}
              </span>
            @elseif($booking->BookingStatus === 'Đã nhận phòng')
              <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-200">
                {{ $booking->BookingStatus }}
              </span>
            @else
              <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-200">
                {{ $booking->BookingStatus }}
              </span>
            @endif
          </div>
          <div class="flex justify-between py-2">
            <span class="text-[#617589] dark:text-gray-400">Tổng tiền:</span>
            <span class="text-xl font-bold text-green-600 dark:text-green-400">{{ number_format($booking->TotalPrice, 0, ',', '.') }}đ</span>
          </div>
        </div>
        
        <div class="space-y-3">
          <div class="flex justify-between py-2 border-b border-gray-200 dark:border-gray-700">
            <span class="text-[#617589] dark:text-gray-400">Phương thức thanh toán:</span>
            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-200">
              {{ $booking->PaymentMethod }}
            </span>
          </div>
          <div class="flex justify-between py-2 border-b border-gray-200 dark:border-gray-700">
            <span class="text-[#617589] dark:text-gray-400">Số người:</span>
            <span class="font-medium text-[#111418] dark:text-white">{{ $booking->GuestCount ?? 'Không xác định' }} người</span>
          </div>
          <div class="flex justify-between py-2">
            <span class="text-[#617589] dark:text-gray-400">Yêu cầu đặc biệt:</span>
            @if($booking->SpecialRequests)
              <span class="font-medium text-[#111418] dark:text-white text-right">{{ $booking->SpecialRequests }}</span>
            @else
              <span class="text-[#617589] dark:text-gray-400 italic">Không có</span>
            @endif
          </div>
        </div>
      </div>
    </div>
    
    <!-- Room Details -->
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6">
      <div class="flex items-center gap-3 mb-4">
        <span class="material-symbols-outlined text-primary text-3xl">hotel</span>
        <h3 class="text-xl font-bold text-[#111418] dark:text-white">Chi tiết phòng</h3>
      </div>
      <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        @foreach($booking->bookingDetails as $detail)
        <div class="border border-gray-200 dark:border-gray-700 rounded-lg p-4 hover:border-primary transition-colors">
          <div class="flex items-center justify-between mb-3">
            <h4 class="text-lg font-semibold text-[#111418] dark:text-white flex items-center gap-2">
              <span class="material-symbols-outlined text-primary">door_open</span>
              Phòng {{ $detail->room->RoomCode }}
            </h4>
            @if($detail->room->RoomStatus === 'Sẵn sàng')
              <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-200">
                {{ $detail->room->RoomStatus }}
              </span>
            @else
              <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 dark:bg-yellow-900 text-yellow-800 dark:text-yellow-200">
                {{ $detail->room->RoomStatus }}
              </span>
            @endif
          </div>
          
          <div class="space-y-2 text-sm">
            <div class="flex justify-between">
              <span class="text-[#617589] dark:text-gray-400">Loại phòng:</span>
              <span class="font-medium text-[#111418] dark:text-white">{{ $detail->room->roomType->RoomTypeName ?? $detail->room->RoomType }}</span>
            </div>
            <div class="flex justify-between">
              <span class="text-[#617589] dark:text-gray-400">Sức chứa:</span>
              <span class="font-medium text-[#111418] dark:text-white">{{ $detail->room->MaxCapacity ?? $detail->room->Capacity }} người</span>
            </div>
            <div class="flex justify-between">
              <span class="text-[#617589] dark:text-gray-400">Check-in:</span>
              <span class="font-medium text-[#111418] dark:text-white">{{ \Carbon\Carbon::parse($detail->CheckinDate)->format('d/m/Y') }}</span>
            </div>
            <div class="flex justify-between">
              <span class="text-[#617589] dark:text-gray-400">Check-out:</span>
              <span class="font-medium text-[#111418] dark:text-white">{{ \Carbon\Carbon::parse($detail->CheckoutDate)->format('d/m/Y') }}</span>
            </div>
            <div class="flex justify-between">
              <span class="text-[#617589] dark:text-gray-400">Số đêm:</span>
              <span class="font-medium text-[#111418] dark:text-white">
                {{ \Carbon\Carbon::parse($detail->CheckinDate)->diffInDays(\Carbon\Carbon::parse($detail->CheckoutDate)) }} đêm
              </span>
            </div>
            <div class="flex justify-between pt-2 border-t border-gray-200 dark:border-gray-700">
              <span class="text-[#617589] dark:text-gray-400">Giá phòng:</span>
              <span class="font-bold text-green-600 dark:text-green-400">{{ number_format($detail->UnitPrice ?? $detail->RoomPrice ?? 0, 0, ',', '.') }}đ</span>
            </div>
          </div>
        </div>
        @endforeach
      </div>
    </div>
    
  </div>
  
  <!-- Sidebar - Right Side -->
  <div class="lg:col-span-1 space-y-6">
    
    <!-- Customer Information -->
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6">
      <div class="flex items-center gap-3 mb-4">
        <span class="material-symbols-outlined text-primary text-3xl">person</span>
        <h3 class="text-xl font-bold text-[#111418] dark:text-white">Khách hàng</h3>
      </div>
      <div class="text-center mb-4">
        <div class="w-20 h-20 bg-gradient-to-br from-primary to-blue-600 rounded-full flex items-center justify-center mx-auto mb-3">
          <span class="material-symbols-outlined text-white text-4xl">person</span>
        </div>
        <h4 class="font-semibold text-lg text-[#111418] dark:text-white">{{ $booking->user->UserName }}</h4>
      </div>
      
      <div class="space-y-3 text-sm">
        <div class="flex justify-between py-2 border-b border-gray-200 dark:border-gray-700">
          <span class="text-[#617589] dark:text-gray-400">Email:</span>
          <span class="font-medium text-[#111418] dark:text-white text-right truncate ml-2">{{ $booking->user->UserEmail }}</span>
        </div>
        <div class="flex justify-between py-2 border-b border-gray-200 dark:border-gray-700">
          <span class="text-[#617589] dark:text-gray-400">Điện thoại:</span>
          @if($booking->user->UserPhone)
            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-200">
              {{ $booking->user->UserPhone }}
            </span>
          @else
            <span class="text-[#617589] dark:text-gray-400 italic">Chưa có</span>
          @endif
        </div>
        <div class="flex justify-between py-2 border-b border-gray-200 dark:border-gray-700">
          <span class="text-[#617589] dark:text-gray-400">Vai trò:</span>
          <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-200">
            {{ $booking->user->role->RoleName ?? 'Customer' }}
          </span>
        </div>
        <div class="flex justify-between py-2">
          <span class="text-[#617589] dark:text-gray-400">Tham gia:</span>
          <span class="font-medium text-[#111418] dark:text-white">{{ \Carbon\Carbon::parse($booking->user->created_at)->format('d/m/Y') }}</span>
        </div>
      </div>
    </div>
    
    <!-- Action Buttons -->
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6">
      <div class="flex items-center gap-3 mb-4">
        <span class="material-symbols-outlined text-primary text-3xl">settings</span>
        <h3 class="text-xl font-bold text-[#111418] dark:text-white">Thao tác</h3>
      </div>
      <div class="space-y-3">
        @if($booking->BookingStatus === 'Đã đặt')
          <form action="{{ route('employee.booking-processing.checkin', $booking->BookingID) }}" 
                method="POST" 
                onsubmit="return confirm('Xác nhận check-in cho đặt phòng {{ $booking->BookingCode }}?')">
            @csrf
            <button type="submit" class="w-full px-4 py-3 bg-green-500 hover:bg-green-600 text-white rounded-lg font-medium transition-colors flex items-center justify-center gap-2">
              <span class="material-symbols-outlined">login</span>
              <span>Check-in</span>
            </button>
          </form>
        @endif
        
        @if($booking->BookingStatus !== 'Đã thanh toán')
          <button type="button" 
                  onclick="openCheckoutModal()"
                  class="w-full px-4 py-3 bg-yellow-500 hover:bg-yellow-600 text-white rounded-lg font-medium transition-colors flex items-center justify-center gap-2">
            <span class="material-symbols-outlined">logout</span>
            <span>Check-out</span>
          </button>
        @endif
        
        <a href="{{ route('employee.booking-processing') }}" class="w-full px-4 py-3 bg-gray-200 dark:bg-gray-700 hover:bg-gray-300 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-300 rounded-lg font-medium transition-colors flex items-center justify-center gap-2">
          <span class="material-symbols-outlined">arrow_back</span>
          <span>Quay lại danh sách</span>
        </a>
      </div>
    </div>
    
  </div>
</div>

<!-- Check-out Modal -->
<div id="checkoutModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
  <div class="bg-white dark:bg-gray-800 rounded-xl shadow-2xl max-w-2xl w-full max-h-[90vh] overflow-y-auto">
    <div class="p-6 border-b border-gray-200 dark:border-gray-700">
      <div class="flex items-center justify-between">
        <h4 class="text-xl font-bold text-[#111418] dark:text-white">Check-out: {{ $booking->BookingCode }}</h4>
        <button type="button" onclick="closeCheckoutModal()" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300">
          <span class="material-symbols-outlined">close</span>
        </button>
      </div>
    </div>
    <form action="{{ route('employee.booking-processing.checkout', $booking->BookingID) }}" method="POST">
      @csrf
      <div class="p-6 space-y-4">
        <div class="bg-blue-50 dark:bg-blue-900/20 p-4 rounded-lg">
          <h5 class="font-semibold text-[#111418] dark:text-white mb-3 flex items-center gap-2">
            <span class="material-symbols-outlined">info</span>
            Thông tin đặt phòng
          </h5>
          <div class="space-y-2 text-sm">
            <div class="flex justify-between">
              <span class="text-[#617589] dark:text-gray-400">Khách hàng:</span>
              <span class="font-medium text-[#111418] dark:text-white">{{ $booking->user->UserName }}</span>
            </div>
            <div class="flex justify-between">
              <span class="text-[#617589] dark:text-gray-400">Tổng tiền gốc:</span>
              <span class="font-bold text-green-600 dark:text-green-400">{{ number_format($booking->TotalPrice, 0, ',', '.') }}đ</span>
            </div>
            <div class="flex justify-between">
              <span class="text-[#617589] dark:text-gray-400">Phòng:</span>
              <span class="font-medium text-[#111418] dark:text-white">
                @foreach($booking->bookingDetails as $detail)
                  <span class="inline-flex items-center px-2 py-0.5 rounded text-xs bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-200 ml-1">
                    {{ $detail->room->RoomCode }}
                  </span>
                @endforeach
              </span>
            </div>
          </div>
        </div>
        
        <div>
          <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2 flex items-center gap-2">
            <span class="material-symbols-outlined text-lg">add_circle</span>
            Phí phát sinh (đ)
          </label>
          <input type="number" 
                 class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent dark:bg-gray-700 dark:text-white text-lg" 
                 id="extra_charges" 
                 name="extra_charges" 
                 min="0" 
                 step="1000"
                 placeholder="0"
                 onchange="updateTotal()">
          <p class="text-sm text-[#617589] dark:text-gray-400 mt-1">Nhập 0 nếu không có phí phát sinh</p>
        </div>
        
        <div class="bg-green-50 dark:bg-green-900/20 p-4 rounded-lg">
          <div class="flex items-center justify-between">
            <span class="text-lg font-medium text-[#111418] dark:text-white flex items-center gap-2">
              <span class="material-symbols-outlined">calculate</span>
              Tổng tiền cuối cùng:
            </span>
            <span id="finalTotal" class="text-2xl font-bold text-green-600 dark:text-green-400">{{ number_format($booking->TotalPrice, 0, ',', '.') }}đ</span>
          </div>
        </div>
        
        <div>
          <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2 flex items-center gap-2">
            <span class="material-symbols-outlined text-lg">note</span>
            Ghi chú
          </label>
          <textarea class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent dark:bg-gray-700 dark:text-white" 
                    id="notes" 
                    name="notes" 
                    rows="3"
                    placeholder="Ghi chú về check-out (tùy chọn)"></textarea>
        </div>
      </div>
      <div class="p-6 border-t border-gray-200 dark:border-gray-700 flex gap-3 justify-end">
        <button type="button" onclick="closeCheckoutModal()" class="px-6 py-2 bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-300 dark:hover:bg-gray-600 transition-colors flex items-center gap-2">
          <span class="material-symbols-outlined">close</span>
          <span>Hủy</span>
        </button>
        <button type="submit" class="px-6 py-2 bg-primary hover:bg-blue-600 text-white rounded-lg font-medium transition-colors flex items-center gap-2">
          <span class="material-symbols-outlined">check</span>
          <span>Xác nhận check-out</span>
        </button>
      </div>
    </form>
  </div>
</div>
@endsection

@push('scripts')
<script>
  function openCheckoutModal() {
    document.getElementById('checkoutModal').classList.remove('hidden');
  }
  function closeCheckoutModal() {
    document.getElementById('checkoutModal').classList.add('hidden');
  }
  function updateTotal() {
    const originalPrice = {{ $booking->TotalPrice }};
    const extraCharges = parseInt(document.getElementById('extra_charges').value) || 0;
    const finalTotal = originalPrice + extraCharges;
    
    document.getElementById('finalTotal').textContent = finalTotal.toLocaleString('vi-VN') + 'đ';
  }
</script>
@endpush
