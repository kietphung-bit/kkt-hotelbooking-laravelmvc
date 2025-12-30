@extends('layouts.client')

@section('title', 'Chi tiết đặt phòng')

@section('content')
<div class="container mx-auto px-4 py-8">
  <!-- Page Header -->
  <div class="mb-6">
    <h1 class="text-3xl font-bold text-gray-900 dark:text-white mb-2">Chi tiết đặt phòng</h1>
    <nav class="text-sm text-gray-600 dark:text-gray-400">
      <a href="{{ route('home') }}" class="hover:text-primary">Trang chủ</a>
      <span class="mx-2">/</span>
      <a href="{{ route('client.booking-history') }}" class="hover:text-primary">Lịch sử đặt phòng</a>
      <span class="mx-2">/</span>
      <span class="text-gray-900 dark:text-white">{{ $booking->BookingCode }}</span>
    </nav>
  </div>

  <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Main Content - 2 columns -->
    <div class="lg:col-span-2 space-y-6">
      <!-- Booking Information -->
      <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md overflow-hidden">
        <div class="bg-primary text-white px-6 py-4">
          <h2 class="text-xl font-semibold flex items-center">
            <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            Thông tin đặt phòng
          </h2>
        </div>
        <div class="p-6">
          <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="space-y-3">
              <div class="flex justify-between py-2 border-b border-gray-200 dark:border-gray-700">
                <span class="text-gray-600 dark:text-gray-400 font-medium">Mã đặt phòng:</span>
                <span class="text-primary font-bold text-lg">{{ $booking->BookingCode }}</span>
              </div>
              
              <div class="flex justify-between py-2 border-b border-gray-200 dark:border-gray-700">
                <span class="text-gray-600 dark:text-gray-400 font-medium">Ngày đặt:</span>
                <span class="text-gray-900 dark:text-white">{{ \Carbon\Carbon::parse($booking->BookingDate)->format('d/m/Y H:i') }}</span>
              </div>
              
              <div class="flex justify-between py-2 border-b border-gray-200 dark:border-gray-700">
                <span class="text-gray-600 dark:text-gray-400 font-medium">Trạng thái:</span>
                <span>
                  @if($booking->BookingStatus === 'Đã đặt')
                    <span class="inline-block px-3 py-1 bg-yellow-100 text-yellow-800 rounded-full text-sm font-medium">
                      {{ $booking->BookingStatus }}
                    </span>
                  @elseif($booking->BookingStatus === 'Đã thanh toán')
                    <span class="inline-block px-3 py-1 bg-green-100 text-green-800 rounded-full text-sm font-medium">
                      {{ $booking->BookingStatus }}
                    </span>
                  @elseif($booking->BookingStatus === 'Đã hủy')
                    <span class="inline-block px-3 py-1 bg-red-100 text-red-800 rounded-full text-sm font-medium">
                      {{ $booking->BookingStatus }}
                    </span>
                  @else
                    <span class="inline-block px-3 py-1 bg-gray-100 text-gray-800 rounded-full text-sm font-medium">
                      {{ $booking->BookingStatus }}
                    </span>
                  @endif
                </span>
              </div>
            </div>
            
            <div class="space-y-3">
              <div class="flex justify-between py-2 border-b border-gray-200 dark:border-gray-700">
                <span class="text-gray-600 dark:text-gray-400 font-medium">Phương thức thanh toán:</span>
                <span class="inline-block px-3 py-1 bg-blue-100 text-blue-800 rounded-full text-sm">
                  {{ $booking->PaymentMethod }}
                </span>
              </div>
              
              <div class="flex justify-between py-2 border-b border-gray-200 dark:border-gray-700">
                <span class="text-gray-600 dark:text-gray-400 font-medium">Số người:</span>
                <span class="text-gray-900 dark:text-white">{{ $booking->GuestCount }} người</span>
              </div>
              
              <div class="flex justify-between py-2 border-b border-gray-200 dark:border-gray-700">
                <span class="text-gray-600 dark:text-gray-400 font-medium">Tổng tiền:</span>
                <span class="text-green-600 dark:text-green-400 font-bold text-xl">
                  {{ number_format($booking->TotalPrice, 0, ',', '.') }}đ
                </span>
              </div>
            </div>
          </div>
          
          @if($booking->SpecialRequests)
          <div class="mt-6 p-4 bg-gray-50 dark:bg-gray-700 rounded-lg">
            <h3 class="text-gray-900 dark:text-white font-semibold mb-2">Yêu cầu đặc biệt:</h3>
            <p class="text-gray-700 dark:text-gray-300">{{ $booking->SpecialRequests }}</p>
          </div>
          @endif
        </div>
      </div>
      
      <!-- Room Details -->
      <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md overflow-hidden">
        <div class="bg-primary text-white px-6 py-4">
          <h2 class="text-xl font-semibold flex items-center">
            <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
            </svg>
            Chi tiết phòng
          </h2>
        </div>
        <div class="p-6">
          <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @foreach($booking->bookingDetails as $detail)
            <div class="border border-gray-200 dark:border-gray-700 rounded-lg p-4 hover:shadow-lg transition-shadow">
              <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-3 flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 14v3m4-3v3m4-3v3M3 21h18M3 10h18M3 7l9-4 9 4M4 10h16v11H4V10z"></path>
                </svg>
                Phòng {{ $detail->room->RoomCode }}
              </h3>
              
              <div class="space-y-2 text-sm">
                <div class="flex justify-between">
                  <span class="text-gray-600 dark:text-gray-400">Loại phòng:</span>
                  <span class="text-gray-900 dark:text-white font-medium">{{ $detail->room->roomType->RoomTypeName ?? $detail->room->RoomType }}</span>
                </div>
                
                <div class="flex justify-between">
                  <span class="text-gray-600 dark:text-gray-400">Sức chứa:</span>
                  <span class="text-gray-900 dark:text-white">{{ $detail->room->Capacity }} người</span>
                </div>
                
                <div class="flex justify-between">
                  <span class="text-gray-600 dark:text-gray-400">Check-in:</span>
                  <span class="text-gray-900 dark:text-white font-medium">{{ \Carbon\Carbon::parse($detail->CheckinDate)->format('d/m/Y') }}</span>
                </div>
                
                <div class="flex justify-between">
                  <span class="text-gray-600 dark:text-gray-400">Check-out:</span>
                  <span class="text-gray-900 dark:text-white font-medium">{{ \Carbon\Carbon::parse($detail->CheckoutDate)->format('d/m/Y') }}</span>
                </div>
                
                <div class="flex justify-between">
                  <span class="text-gray-600 dark:text-gray-400">Số đêm:</span>
                  <span class="text-gray-900 dark:text-white">
                    {{ \Carbon\Carbon::parse($detail->CheckinDate)->diffInDays(\Carbon\Carbon::parse($detail->CheckoutDate)) }} đêm
                  </span>
                </div>
                
                <div class="flex justify-between pt-2 border-t border-gray-200 dark:border-gray-700">
                  <span class="text-gray-600 dark:text-gray-400 font-medium">Giá phòng:</span>
                  <span class="text-green-600 dark:text-green-400 font-bold">
                    {{ number_format($detail->RoomPrice, 0, ',', '.') }}đ
                  </span>
                </div>
              </div>
            </div>
            @endforeach
          </div>
        </div>
      </div>
    </div>
    
    <!-- Sidebar - 1 column -->
    <div class="space-y-6">
      <!-- Customer Information -->
      <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md overflow-hidden">
        <div class="bg-primary text-white px-6 py-4">
          <h2 class="text-xl font-semibold flex items-center">
            <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
            </svg>
            Thông tin khách hàng
          </h2>
        </div>
        <div class="p-6">
          <div class="text-center mb-4">
            <div class="w-20 h-20 mx-auto mb-3 bg-gray-200 dark:bg-gray-700 rounded-full flex items-center justify-center">
              <svg class="w-12 h-12 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path>
              </svg>
            </div>
            <h3 class="text-xl font-bold text-gray-900 dark:text-white">{{ $booking->user->UserName }}</h3>
          </div>
          
          <div class="space-y-3 text-sm">
            <div class="flex justify-between py-2 border-b border-gray-200 dark:border-gray-700">
              <span class="text-gray-600 dark:text-gray-400">Email:</span>
              <span class="text-gray-900 dark:text-white truncate ml-2">{{ $booking->user->UserEmail }}</span>
            </div>
            
            <div class="flex justify-between py-2 border-b border-gray-200 dark:border-gray-700">
              <span class="text-gray-600 dark:text-gray-400">Điện thoại:</span>
              <span class="text-gray-900 dark:text-white">
                @if($booking->user->UserPhone)
                  {{ $booking->user->UserPhone }}
                @else
                  <em class="text-gray-400">Chưa cập nhật</em>
                @endif
              </span>
            </div>
          </div>
        </div>
      </div>
      
      <!-- Action Buttons -->
      <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md overflow-hidden">
        <div class="bg-primary text-white px-6 py-4">
          <h2 class="text-xl font-semibold flex items-center">
            <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"></path>
            </svg>
            Thao tác
          </h2>
        </div>
        <div class="p-6 space-y-3">
          @if($booking->BookingStatus !== 'Đã hủy' && $booking->BookingStatus !== 'Đã thanh toán')
            <form action="{{ route('client.bookings.cancel', $booking->BookingID) }}" 
                  method="POST" 
                  onsubmit="return confirm('Bạn có chắc chắn muốn hủy đặt phòng này?')">
              @csrf
              @method('PUT')
              <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white font-semibold py-3 px-4 rounded-lg transition duration-200 flex items-center justify-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
                Hủy đặt phòng
              </button>
            </form>
          @endif
          
          <a href="{{ route('client.booking-history') }}" class="block w-full bg-gray-600 hover:bg-gray-700 text-white font-semibold py-3 px-4 rounded-lg transition duration-200 text-center">
            <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            Quay lại lịch sử
          </a>
        </div>
      </div>
      
      <!-- Booking Timeline -->
      <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md overflow-hidden">
        <div class="bg-primary text-white px-6 py-4">
          <h2 class="text-xl font-semibold flex items-center">
            <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            Thời gian
          </h2>
        </div>
        <div class="p-6">
          <div class="space-y-4">
            <div class="flex items-start">
              <div class="flex-shrink-0 w-2 h-2 mt-2 bg-green-500 rounded-full"></div>
              <div class="ml-4">
                <p class="text-sm font-medium text-gray-900 dark:text-white">Ngày đặt</p>
                <p class="text-sm text-gray-600 dark:text-gray-400">{{ \Carbon\Carbon::parse($booking->BookingDate)->format('d/m/Y H:i') }}</p>
              </div>
            </div>
            
            @if($booking->bookingDetails->count() > 0)
            <div class="flex items-start">
              <div class="flex-shrink-0 w-2 h-2 mt-2 bg-blue-500 rounded-full"></div>
              <div class="ml-4">
                <p class="text-sm font-medium text-gray-900 dark:text-white">Check-in</p>
                <p class="text-sm text-gray-600 dark:text-gray-400">{{ \Carbon\Carbon::parse($booking->bookingDetails->first()->CheckinDate)->format('d/m/Y 14:00') }}</p>
              </div>
            </div>
            
            <div class="flex items-start">
              <div class="flex-shrink-0 w-2 h-2 mt-2 bg-orange-500 rounded-full"></div>
              <div class="ml-4">
                <p class="text-sm font-medium text-gray-900 dark:text-white">Check-out</p>
                <p class="text-sm text-gray-600 dark:text-gray-400">{{ \Carbon\Carbon::parse($booking->bookingDetails->first()->CheckoutDate)->format('d/m/Y 12:00') }}</p>
              </div>
            </div>
            @endif
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
