@extends('admin.layout')

@section('title', 'Quản lý đặt phòng')

@push('styles')
<!-- DataTables CSS (Tailwind-compatible) -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.dataTables.min.css">

<style>
/* ===== DataTables Custom Styling (Tailwind-inspired) ===== */

/* Container */
.dataTables_wrapper {
  font-family: inherit;
}

/* Search Input Styling */
.dataTables_wrapper .dataTables_filter {
  margin-bottom: 1rem;
}

.dataTables_wrapper .dataTables_filter input {
  border: 1px solid #e5e7eb;
  border-radius: 0.5rem;
  padding: 0.5rem 1rem;
  font-size: 0.875rem;
  line-height: 1.25rem;
  color: #111418;
  background-color: #ffffff;
  transition: all 0.2s;
  width: 300px;
  margin-left: 0.5rem;
}

.dataTables_wrapper .dataTables_filter input:focus {
  outline: 2px solid #137fec;
  outline-offset: 2px;
  border-color: #137fec;
}

.dark .dataTables_wrapper .dataTables_filter input {
  background-color: #101922;
  border-color: #374151;
  color: #f9fafb;
}

.dark .dataTables_wrapper .dataTables_filter input:focus {
  outline-color: #137fec;
  border-color: #137fec;
}

/* Length Select Styling */
.dataTables_wrapper .dataTables_length select {
  border: 1px solid #e5e7eb;
  border-radius: 0.5rem;
  padding: 0.375rem 2rem 0.375rem 0.75rem;
  font-size: 0.875rem;
  color: #111418;
  background-color: #ffffff;
  margin: 0 0.5rem;
}

.dark .dataTables_wrapper .dataTables_length select {
  background-color: #101922;
  border-color: #374151;
  color: #f9fafb;
}

/* Info Text Styling */
.dataTables_wrapper .dataTables_info {
  color: #617589;
  font-size: 0.875rem;
  padding-top: 1rem;
}

.dark .dataTables_wrapper .dataTables_info {
  color: #9ca3af;
}

/* Pagination Styling */
.dataTables_wrapper .dataTables_paginate {
  padding-top: 1rem;
}

.dataTables_wrapper .dataTables_paginate .paginate_button {
  border: 1px solid #e5e7eb;
  border-radius: 0.375rem;
  padding: 0.5rem 0.75rem;
  margin: 0 0.125rem;
  color: #6b7280;
  background-color: #ffffff;
  font-size: 0.875rem;
  transition: all 0.2s;
  cursor: pointer;
}

.dataTables_wrapper .dataTables_paginate .paginate_button:hover {
  background-color: #f9fafb;
  border-color: #137fec;
  color: #137fec;
}

.dataTables_wrapper .dataTables_paginate .paginate_button.current {
  background-color: #137fec;
  border-color: #137fec;
  color: #ffffff;
  font-weight: 600;
}

.dataTables_wrapper .dataTables_paginate .paginate_button.current:hover {
  background-color: #0e6dd1;
  border-color: #0e6dd1;
  color: #ffffff;
}

.dataTables_wrapper .dataTables_paginate .paginate_button.disabled,
.dataTables_wrapper .dataTables_paginate .paginate_button.disabled:hover {
  opacity: 0.5;
  cursor: not-allowed;
  background-color: #f9fafb;
  border-color: #e5e7eb;
  color: #9ca3af;
}

.dark .dataTables_wrapper .dataTables_paginate .paginate_button {
  background-color: #1f2937;
  border-color: #374151;
  color: #9ca3af;
}

.dark .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
  background-color: #374151;
  border-color: #137fec;
  color: #137fec;
}

.dark .dataTables_wrapper .dataTables_paginate .paginate_button.current {
  background-color: #137fec;
  border-color: #137fec;
  color: #ffffff;
}

.dark .dataTables_wrapper .dataTables_paginate .paginate_button.disabled {
  background-color: #111827;
  opacity: 0.5;
}

/* Export Buttons Styling */
.dt-buttons {
  display: flex;
  gap: 0.5rem;
  flex-wrap: wrap;
  margin-bottom: 1rem;
}

.dt-button {
  display: inline-flex;
  align-items: center;
  gap: 0.375rem;
  padding: 0.625rem 1.25rem;
  border-radius: 0.5rem;
  font-size: 0.875rem;
  font-weight: 600;
  transition: all 0.2s ease-in-out;
  border: none;
  cursor: pointer;
  box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
}

.dt-button:hover {
  transform: translateY(-1px);
  box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
}

.dt-button:active {
  transform: translateY(0);
}

/* Copy Button - Blue */
.dt-button.buttons-copy {
  background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
  color: #ffffff;
}

.dt-button.buttons-copy:hover {
  background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
}

/* CSV Button - Gray */
.dt-button.buttons-csv {
  background: linear-gradient(135deg, #6b7280 0%, #4b5563 100%);
  color: #ffffff;
}

.dt-button.buttons-csv:hover {
  background: linear-gradient(135deg, #4b5563 0%, #374151 100%);
}

/* Excel Button - Green */
.dt-button.buttons-excel {
  background: linear-gradient(135deg, #10b981 0%, #059669 100%);
  color: #ffffff;
}

.dt-button.buttons-excel:hover {
  background: linear-gradient(135deg, #059669 0%, #047857 100%);
}

/* PDF Button - Red */
.dt-button.buttons-pdf {
  background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
  color: #ffffff;
}

.dt-button.buttons-pdf:hover {
  background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%);
}

/* Print Button - Purple */
.dt-button.buttons-print {
  background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%);
  color: #ffffff;
}

.dt-button.buttons-print:hover {
  background: linear-gradient(135deg, #7c3aed 0%, #6d28d9 100%);
}

/* Column Visibility Button - Indigo */
.dt-button.buttons-colvis {
  background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%);
  color: #ffffff;
}

.dt-button.buttons-colvis:hover {
  background: linear-gradient(135deg, #4f46e5 0%, #4338ca 100%);
}

/* Dark Mode Button Adjustments */
.dark .dt-button {
  box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.3);
}

.dark .dt-button:hover {
  box-shadow: 0 4px 8px -1px rgba(0, 0, 0, 0.4), 0 2px 4px -1px rgba(0, 0, 0, 0.3);
}

/* Table Hover Effect */
#bookingsTable tbody tr {
  transition: background-color 0.2s;
}

#bookingsTable tbody tr:hover {
  background-color: rgba(19, 127, 236, 0.05);
}

.dark #bookingsTable tbody tr:hover {
  background-color: rgba(19, 127, 236, 0.1);
}

/* Sorting Icons */
table.dataTable thead th.sorting,
table.dataTable thead th.sorting_asc,
table.dataTable thead th.sorting_desc {
  cursor: pointer;
}

table.dataTable thead th.sorting:before,
table.dataTable thead th.sorting_asc:before,
table.dataTable thead th.sorting_desc:before,
table.dataTable thead th.sorting:after,
table.dataTable thead th.sorting_asc:after,
table.dataTable thead th.sorting_desc:after {
  opacity: 0.3;
}

table.dataTable thead th.sorting_asc:after,
table.dataTable thead th.sorting_desc:after {
  opacity: 1;
}

/* Processing Indicator */
.dataTables_processing {
  background-color: rgba(255, 255, 255, 0.95);
  border: 1px solid #137fec;
  border-radius: 0.5rem;
  padding: 1rem 1.5rem;
  color: #137fec;
  font-weight: 600;
}

.dark .dataTables_processing {
  background-color: rgba(16, 25, 34, 0.95);
  color: #60a5fa;
  border-color: #60a5fa;
}
</style>
@endpush

@section('content')
<div class="flex flex-col gap-6">
  <!-- Page Heading -->
  <div class="flex flex-wrap justify-between items-center gap-4">
    <div class="flex flex-col gap-2">
      <h1 class="text-[#111418] dark:text-white text-4xl font-black leading-tight tracking-[-0.033em]">Quản lý Đặt Phòng</h1>
      <p class="text-[#617589] dark:text-gray-400 text-base font-normal leading-normal">Xem, tìm kiếm và quản lý tất cả đặt phòng trong hệ thống khách sạn.</p>
    </div>
  </div>

  <!-- Filter Card -->
  <div class="bg-white dark:bg-background-dark/70 dark:backdrop-blur-sm rounded-xl border border-gray-200/80 dark:border-gray-700/60 shadow-md overflow-hidden">
    <div class="p-6">
      <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4 flex items-center gap-2">
        <span class="material-symbols-outlined text-primary">filter_alt</span>
        Bộ lọc tìm kiếm
      </h3>
      <form method="GET" action="{{ route('admin.bookings.index') }}">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4">
          <div>
            <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Khách hàng</label>
            <select name="user_id" class="block w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 px-4 py-2.5 text-gray-900 dark:text-white focus:border-primary focus:ring-2 focus:ring-primary/20 transition-colors">
              <option value="">Tất cả khách hàng</option>
              @foreach($customers as $customer)
                <option value="{{ $customer->UserID }}" {{ request('user_id') == $customer->UserID ? 'selected' : '' }}>
                  {{ $customer->UserName }}
                </option>
              @endforeach
            </select>
          </div>
          <div>
            <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Trạng thái</label>
            <select name="booking_status" class="block w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 px-4 py-2.5 text-gray-900 dark:text-white focus:border-primary focus:ring-2 focus:ring-primary/20 transition-colors">
              <option value="">Tất cả trạng thái</option>
              <option value="Đã đặt" {{ request('booking_status') == 'Đã đặt' ? 'selected' : '' }}>Đã đặt</option>
              <option value="Đã thanh toán" {{ request('booking_status') == 'Đã thanh toán' ? 'selected' : '' }}>Đã thanh toán</option>
            </select>
          </div>
          <div>
            <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Từ ngày</label>
            <input type="date" name="booking_date_from" value="{{ request('booking_date_from') }}" class="block w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 px-4 py-2.5 text-gray-900 dark:text-white focus:border-primary focus:ring-2 focus:ring-primary/20 transition-colors">
          </div>
          <div>
            <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Đến ngày</label>
            <input type="date" name="booking_date_to" value="{{ request('booking_date_to') }}" class="block w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 px-4 py-2.5 text-gray-900 dark:text-white focus:border-primary focus:ring-2 focus:ring-primary/20 transition-colors">
          </div>
          <div>
            <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">&nbsp;</label>
            <button type="submit" class="w-full inline-flex items-center justify-center rounded-lg h-11 px-4 text-sm font-bold bg-primary text-white hover:bg-primary/90 transition-colors shadow-md">
              <span class="material-symbols-outlined mr-2 text-base">search</span>
              Lọc
            </button>
          </div>
        </div>
      </form>
    </div>
  </div>

  <!-- Data Table Card -->
  <div class="bg-white dark:bg-background-dark/70 dark:backdrop-blur-sm rounded-xl border border-gray-200/80 dark:border-gray-700/60 shadow-lg dark:shadow-2xl overflow-hidden">
    <div class="p-6 sm:p-8">
      <div class="overflow-x-auto -mx-6 sm:-mx-8 px-6 sm:px-8">
      <table id="bookingsTable" class="w-full text-left">
        <thead class="bg-gray-50 dark:bg-white/5 border-b border-gray-200 dark:border-gray-700">
          <tr>
            <th class="px-6 py-4 text-sm font-semibold text-[#617589] dark:text-gray-400">Mã đặt phòng</th>
            <th class="px-6 py-4 text-sm font-semibold text-[#617589] dark:text-gray-400">Khách hàng</th>
            <th class="px-6 py-4 text-sm font-semibold text-[#617589] dark:text-gray-400">Ngày đặt</th>
            <th class="px-6 py-4 text-sm font-semibold text-[#617589] dark:text-gray-400">Tổng tiền</th>
            <th class="px-6 py-4 text-sm font-semibold text-[#617589] dark:text-gray-400">Phương thức</th>
            <th class="px-6 py-4 text-sm font-semibold text-[#617589] dark:text-gray-400">Trạng thái</th>
            <th class="px-6 py-4 text-sm font-semibold text-[#617589] dark:text-gray-400 text-right">Hành động</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
          @foreach($bookings as $booking)
          <tr>
            <td class="px-6 py-4 whitespace-nowrap text-sm font-mono font-medium text-[#111418] dark:text-gray-300">{{ $booking->BookingCode }}</td>
            <td class="px-6 py-4 whitespace-nowrap">
              <div class="flex flex-col">
                <span class="text-sm font-semibold text-[#111418] dark:text-white">{{ $booking->user->UserName }}</span>
                <span class="text-xs text-[#617589] dark:text-gray-400">{{ $booking->user->UserCode }}</span>
              </div>
            </td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-[#617589] dark:text-gray-400">{{ $booking->BookingDate->format('d/m/Y') }}</td>
            <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-[#111418] dark:text-white">{{ number_format($booking->TotalPrice, 0, ',', '.') }}đ</td>
            <td class="px-6 py-4 whitespace-nowrap">
              <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-300">
                {{ $booking->PaymentMethod }}
              </span>
            </td>
            <td class="px-6 py-4 whitespace-nowrap">
              <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
                @if($booking->BookingStatus == 'Đã thanh toán') bg-green-100 dark:bg-green-900/50 text-green-800 dark:text-green-300
                @else bg-yellow-100 dark:bg-yellow-900/50 text-yellow-800 dark:text-yellow-300 @endif">
                {{ $booking->BookingStatus }}
              </span>
            </td>
            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
              <div class="flex justify-end gap-2">
                <!-- View Button -->
                <a href="{{ route('admin.bookings.show', $booking->BookingID) }}" 
                   class="p-2 rounded-md hover:bg-blue-50 dark:hover:bg-blue-900/20 text-blue-600 dark:text-blue-400 transition-colors"
                   title="Xem chi tiết">
                  <span class="material-symbols-outlined text-base">visibility</span>
                </a>
                
                @if($booking->BookingStatus == 'Đã đặt')
                  <!-- Mark as Paid Button -->
                  <form method="POST" action="{{ route('admin.bookings.changeStatus', $booking->BookingID) }}" class="inline">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="status" value="Đã thanh toán">
                    <button type="submit" 
                            class="p-2 rounded-md hover:bg-green-50 dark:hover:bg-green-900/20 text-green-600 dark:text-green-400 transition-colors"
                            title="Đánh dấu đã thanh toán">
                      <span class="material-symbols-outlined text-base">credit_card</span>
                    </button>
                  </form>
                @endif
                
                @if($booking->BookingStatus != 'Đã thanh toán')
                  <!-- Cancel Button -->
                  <form method="POST" action="{{ route('admin.bookings.cancel', $booking->BookingID) }}" class="inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" 
                            class="p-2 rounded-md hover:bg-red-50 dark:hover:bg-red-900/40 text-red-500 transition-colors"
                            onclick="return confirm('Bạn có chắc muốn hủy đặt phòng này?')"
                            title="Hủy đặt phòng">
                      <span class="material-symbols-outlined text-base">cancel</span>
                    </button>
                  </form>
                @endif
              </div>
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<!-- DataTables Core -->
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<!-- DataTables Buttons -->
<script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.print.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.colVis.min.js"></script>

<script>
$(function () {
  $("#bookingsTable").DataTable({
    "responsive": true, 
    "lengthChange": false, 
    "autoWidth": false,
    "order": [[2, "desc"]], // Sort by booking date descending
    "dom": '<"flex flex-col md:flex-row justify-between items-center gap-4 mb-4"<"flex-1"f><"flex gap-2"B>>rtip',
    "buttons": [
      {
        extend: 'copy',
        text: '<span class="material-symbols-outlined text-sm mr-1">content_copy</span> Copy'
      },
      {
        extend: 'csv',
        text: '<span class="material-symbols-outlined text-sm mr-1">description</span> CSV'
      },
      {
        extend: 'excel',
        text: '<span class="material-symbols-outlined text-sm mr-1">table_chart</span> Excel'
      },
      {
        extend: 'pdf',
        text: '<span class="material-symbols-outlined text-sm mr-1">picture_as_pdf</span> PDF'
      },
      {
        extend: 'print',
        text: '<span class="material-symbols-outlined text-sm mr-1">print</span> Print'
      },
      {
        extend: 'colvis',
        text: '<span class="material-symbols-outlined text-sm mr-1">view_column</span> Cột'
      }
    ],
    "language": {
      "search": "Tìm kiếm:",
      "lengthMenu": "Hiển thị _MENU_ bản ghi",
      "zeroRecords": "Không tìm thấy bản ghi nào",
      "info": "Hiển thị từ _START_ đến _END_ trong tổng số _TOTAL_ bản ghi",
      "infoEmpty": "Hiển thị từ 0 đến 0 trong tổng số 0 bản ghi",
      "infoFiltered": "(được lọc từ tổng số _MAX_ bản ghi)",
      "paginate": {
        "first": "Đầu",
        "last": "Cuối", 
        "next": "Tiếp",
        "previous": "Trước"
      },
      "buttons": {
        "copy": "Sao chép",
        "copyTitle": "Đã sao chép vào clipboard",
        "copySuccess": {
          "_": "Đã sao chép %d dòng",
          "1": "Đã sao chép 1 dòng"
        }
      }
    }
  });
});
</script>
@endpush