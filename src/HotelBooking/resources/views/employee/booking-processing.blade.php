@extends('employee.layout')

@section('title', 'Quản lý đặt phòng - Employee')

@section('page-title', 'Quản lý đặt phòng')

@section('page-description', 'Tìm kiếm và xử lý đặt phòng của khách hàng')

@push('styles')
<style>
  .dt-buttons .dt-button {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
    color: white !important;
    border: none !important;
    padding: 8px 16px !important;
    border-radius: 8px !important;
    margin-right: 8px !important;
    font-weight: 500 !important;
    transition: all 0.3s ease !important;
  }
  .dt-buttons .dt-button:hover {
    transform: translateY(-2px) !important;
    box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4) !important;
  }
  .dt-buttons .buttons-excel {
    background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%) !important;
  }
  .dt-buttons .buttons-pdf {
    background: linear-gradient(135deg, #ee0979 0%, #ff6a00 100%) !important;
  }
  .dt-buttons .buttons-print {
    background: linear-gradient(135deg, #4776e6 0%, #8e54e9 100%) !important;
  }
</style>
@endpush

@section('content')
<!-- Search Section -->
<div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6 mb-6">
  <div class="flex items-center gap-3 mb-4">
    <span class="material-symbols-outlined text-primary text-3xl">search</span>
    <h3 class="text-xl font-bold text-[#111418] dark:text-white">Tìm kiếm đặt phòng</h3>
  </div>
  <form method="GET" action="{{ route('employee.booking-processing') }}" class="flex flex-col md:flex-row gap-4">
    <div class="flex-1">
      <div class="relative">
        <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-gray-400">search</span>
        <input type="text" 
               name="search" 
               class="w-full pl-12 pr-4 py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent dark:bg-gray-700 dark:text-white"
               placeholder="Nhập mã đặt phòng hoặc số điện thoại khách hàng..." 
               value="{{ $searchTerm ?? '' }}">
      </div>
      <p class="text-sm text-[#617589] dark:text-gray-400 mt-2">Ví dụ: DD12345678 hoặc 0901234567</p>
    </div>
    <div class="flex-shrink-0">
      <button type="submit" class="w-full md:w-auto px-6 py-3 bg-primary hover:bg-blue-600 text-white rounded-lg font-medium transition-colors flex items-center justify-center gap-2">
        <span class="material-symbols-outlined">search</span>
        <span>Tìm kiếm</span>
      </button>
    </div>
  </form>
</div>

<!-- Results Section -->
<div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-8">
  <div class="flex items-center justify-between mb-6">
    <div class="flex items-center gap-3">
      <span class="material-symbols-outlined text-primary text-3xl">list</span>
      <div>
        <h3 class="text-xl font-bold text-[#111418] dark:text-white">Kết quả tìm kiếm</h3>
        @if($searchTerm)
          <p class="text-sm text-[#617589] dark:text-gray-400">{{ $bookings->count() }} kết quả</p>
        @else
          <p class="text-sm text-[#617589] dark:text-gray-400">20 đặt phòng gần đây</p>
        @endif
      </div>
    </div>
  </div>

  @if($bookings->count() > 0)
    <div class="overflow-x-auto">
      <table id="bookingsTable" class="display nowrap w-full">
        <thead>
          <tr>
            <th>Mã đặt phòng</th>
            <th>Khách hàng</th>
            <th>Số điện thoại</th>
            <th>Phòng</th>
            <th>Check-in</th>
            <th>Check-out</th>
            <th>Trạng thái</th>
            <th>Tổng tiền</th>
            <th>Thao tác</th>
          </tr>
        </thead>
        <tbody>
          @foreach($bookings as $booking)
          <tr>
            <td>
              <strong class="text-primary font-semibold">{{ $booking->BookingCode }}</strong>
            </td>
            <td>{{ $booking->user->UserName }}</td>
            <td>
              <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-200">
                {{ $booking->user->UserPhone ?? 'Chưa có' }}
              </span>
            </td>
            <td>
              @foreach($booking->bookingDetails as $detail)
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-200 mr-1">
                  {{ $detail->room->RoomCode }}
                </span>
              @endforeach
            </td>
            <td>
              @if($booking->bookingDetails->count() > 0)
                {{ \Carbon\Carbon::parse($booking->bookingDetails->first()->CheckinDate)->format('d/m/Y') }}
              @endif
            </td>
            <td>
              @if($booking->bookingDetails->count() > 0)
                {{ \Carbon\Carbon::parse($booking->bookingDetails->first()->CheckoutDate)->format('d/m/Y') }}
              @endif
            </td>
            <td>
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
            </td>
            <td>
              <strong class="text-green-600 dark:text-green-400">{{ number_format($booking->TotalPrice, 0, ',', '.') }}đ</strong>
            </td>
            <td>
              <div class="flex items-center gap-2">
                <a href="{{ route('employee.booking-processing.show', $booking->BookingID) }}" 
                   class="inline-flex items-center justify-center w-8 h-8 bg-blue-100 dark:bg-blue-900 text-blue-600 dark:text-blue-300 rounded-lg hover:bg-blue-200 dark:hover:bg-blue-800 transition-colors" 
                   title="Xem chi tiết">
                  <span class="material-symbols-outlined text-sm">visibility</span>
                </a>
                
                @if($booking->BookingStatus === 'Đã đặt')
                  <form action="{{ route('employee.booking-processing.checkin', $booking->BookingID) }}" 
                        method="POST" 
                        onsubmit="return confirm('Xác nhận check-in cho đặt phòng {{ $booking->BookingCode }}?')">
                    @csrf
                    <button type="submit" 
                            class="inline-flex items-center justify-center w-8 h-8 bg-green-100 dark:bg-green-900 text-green-600 dark:text-green-300 rounded-lg hover:bg-green-200 dark:hover:bg-green-800 transition-colors" 
                            title="Check-in">
                      <span class="material-symbols-outlined text-sm">login</span>
                    </button>
                  </form>
                @endif
                
                @if($booking->BookingStatus !== 'Đã thanh toán')
                  <button type="button" 
                          class="inline-flex items-center justify-center w-8 h-8 bg-yellow-100 dark:bg-yellow-900 text-yellow-600 dark:text-yellow-300 rounded-lg hover:bg-yellow-200 dark:hover:bg-yellow-800 transition-colors" 
                          title="Check-out"
                          onclick="openCheckoutModal{{ $booking->BookingID }}()">
                    <span class="material-symbols-outlined text-sm">logout</span>
                  </button>
                @endif
              </div>
            </td>
          </tr>

          <!-- Check-out Modal -->
          <div id="checkoutModal{{ $booking->BookingID }}" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-2xl max-w-lg w-full max-h-[90vh] overflow-y-auto">
              <div class="p-6 border-b border-gray-200 dark:border-gray-700">
                <div class="flex items-center justify-between">
                  <h4 class="text-xl font-bold text-[#111418] dark:text-white">Check-out: {{ $booking->BookingCode }}</h4>
                  <button type="button" onclick="closeCheckoutModal{{ $booking->BookingID }}()" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300">
                    <span class="material-symbols-outlined">close</span>
                  </button>
                </div>
              </div>
              <form action="{{ route('employee.booking-processing.checkout', $booking->BookingID) }}" method="POST">
                @csrf
                <div class="p-6 space-y-4">
                  <div class="bg-blue-50 dark:bg-blue-900/20 p-4 rounded-lg">
                    <h5 class="font-semibold text-[#111418] dark:text-white mb-2">Thông tin đặt phòng:</h5>
                    <ul class="space-y-1 text-sm text-[#617589] dark:text-gray-400">
                      <li><strong>Khách hàng:</strong> {{ $booking->user->UserName }}</li>
                      <li><strong>Tổng tiền gốc:</strong> <span class="text-green-600 dark:text-green-400 font-semibold">{{ number_format($booking->TotalPrice, 0, ',', '.') }}đ</span></li>
                    </ul>
                  </div>
                  
                  <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Phí phát sinh (đ):</label>
                    <input type="number" 
                           class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent dark:bg-gray-700 dark:text-white" 
                           name="extra_charges" 
                           min="0" 
                           step="1000"
                           placeholder="0">
                    <p class="text-sm text-[#617589] dark:text-gray-400 mt-1">Nhập 0 nếu không có phí phát sinh</p>
                  </div>
                  
                  <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Ghi chú:</label>
                    <textarea class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent dark:bg-gray-700 dark:text-white" 
                              name="notes" 
                              rows="3"
                              placeholder="Ghi chú về check-out (tùy chọn)"></textarea>
                  </div>
                </div>
                <div class="p-6 border-t border-gray-200 dark:border-gray-700 flex gap-3 justify-end">
                  <button type="button" onclick="closeCheckoutModal{{ $booking->BookingID }}()" class="px-4 py-2 bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-300 dark:hover:bg-gray-600 transition-colors">
                    Hủy
                  </button>
                  <button type="submit" class="px-4 py-2 bg-primary hover:bg-blue-600 text-white rounded-lg font-medium transition-colors flex items-center gap-2">
                    <span class="material-symbols-outlined text-sm">check</span>
                    <span>Xác nhận check-out</span>
                  </button>
                </div>
              </form>
            </div>
          </div>

          <script>
            function openCheckoutModal{{ $booking->BookingID }}() {
              document.getElementById('checkoutModal{{ $booking->BookingID }}').classList.remove('hidden');
            }
            function closeCheckoutModal{{ $booking->BookingID }}() {
              document.getElementById('checkoutModal{{ $booking->BookingID }}').classList.add('hidden');
            }
          </script>
          @endforeach
        </tbody>
      </table>
    </div>
  @else
    <div class="text-center py-12">
      <span class="material-symbols-outlined text-gray-300 dark:text-gray-600 text-6xl mb-4">search_off</span>
      <h4 class="text-xl font-semibold text-gray-400 dark:text-gray-500 mb-2">Không tìm thấy kết quả</h4>
      @if($searchTerm)
        <p class="text-[#617589] dark:text-gray-400">Không tìm thấy đặt phòng với từ khóa "{{ $searchTerm }}"</p>
      @else
        <p class="text-[#617589] dark:text-gray-400">Chưa có đặt phòng nào trong hệ thống</p>
      @endif
    </div>
  @endif
</div>
@endsection

@push('scripts')
<script>
  $(document).ready(function() {
    $('#bookingsTable').DataTable({
      responsive: true,
      dom: 'Bfrtip',
      buttons: [
        {
          extend: 'excel',
          text: '<span class="material-symbols-outlined" style="font-size: 16px; vertical-align: middle;">description</span> Excel',
          className: 'buttons-excel'
        },
        {
          extend: 'pdf',
          text: '<span class="material-symbols-outlined" style="font-size: 16px; vertical-align: middle;">picture_as_pdf</span> PDF',
          className: 'buttons-pdf'
        },
        {
          extend: 'print',
          text: '<span class="material-symbols-outlined" style="font-size: 16px; vertical-align: middle;">print</span> Print',
          className: 'buttons-print'
        }
      ],
      language: {
        url: '//cdn.datatables.net/plug-ins/1.13.7/i18n/vi.json'
      }
    });

    // Auto-focus search input
    $('input[name="search"]').focus();
  });
</script>
@endpush
