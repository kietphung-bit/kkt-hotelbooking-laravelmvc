@extends('admin.layout')

@section('title', 'Quản lý người dùng')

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
#usersTable tbody tr {
  transition: background-color 0.2s;
}

#usersTable tbody tr:hover {
  background-color: rgba(19, 127, 236, 0.05);
}

.dark #usersTable tbody tr:hover {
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
      <h1 class="text-[#111418] dark:text-white text-4xl font-black leading-tight tracking-[-0.033em]">Danh sách Người dùng</h1>
      <p class="text-[#617589] dark:text-gray-400 text-base font-normal leading-normal">Xem, tìm kiếm và quản lý tất cả người dùng trong hệ thống.</p>
    </div>
    <a href="{{ route('admin.users.create') }}" class="flex items-center justify-center rounded-lg h-12 bg-primary text-white gap-2 text-sm font-bold leading-normal tracking-[0.015em] px-5 hover:bg-primary/90 transition-colors">
      <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">add</span>
      <span class="truncate">Thêm Người Dùng Mới</span>
    </a>
  </div>

  <!-- Data Table Card -->
  <div class="bg-white dark:bg-background-dark/70 dark:backdrop-blur-sm rounded-xl border border-gray-200/80 dark:border-gray-700/60 shadow-lg dark:shadow-2xl overflow-hidden">
    <div class="p-6 sm:p-8">
      <div class="overflow-x-auto -mx-6 sm:-mx-8 px-6 sm:px-8">
      <table id="usersTable" class="w-full text-left">
        <thead class="bg-gray-50 dark:bg-white/5 border-b border-gray-200 dark:border-gray-700">
          <tr>
            <th class="px-6 py-4 text-sm font-semibold text-[#617589] dark:text-gray-400">Avatar</th>
            <th class="px-6 py-4 text-sm font-semibold text-[#617589] dark:text-gray-400">Mã User</th>
            <th class="px-6 py-4 text-sm font-semibold text-[#617589] dark:text-gray-400">Họ tên</th>
            <th class="px-6 py-4 text-sm font-semibold text-[#617589] dark:text-gray-400">Email</th>
            <th class="px-6 py-4 text-sm font-semibold text-[#617589] dark:text-gray-400">Điện thoại</th>
            <th class="px-6 py-4 text-sm font-semibold text-[#617589] dark:text-gray-400">Giới tính</th>
            <th class="px-6 py-4 text-sm font-semibold text-[#617589] dark:text-gray-400">Quyền</th>
            <th class="px-6 py-4 text-sm font-semibold text-[#617589] dark:text-gray-400">Loại tài khoản</th>
            <th class="px-6 py-4 text-sm font-semibold text-[#617589] dark:text-gray-400">Ngày tạo</th>
            <th class="px-6 py-4 text-sm font-semibold text-[#617589] dark:text-gray-400 text-right">Hành động</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
          @foreach($users as $user)
          <tr>
            <td class="px-6 py-4 whitespace-nowrap">
              <img src="{{ asset($user->AvatarURL ?? '/images/users/default.png') }}" 
                   alt="Avatar" 
                   class="w-10 h-10 rounded-full object-cover border-2 border-gray-200 dark:border-gray-700"
                   onerror="this.src='{{ asset('/images/users/default.png') }}'">
            </td>
            <td class="px-6 py-4 whitespace-nowrap text-sm font-mono font-medium text-[#111418] dark:text-gray-300">{{ $user->UserCode }}</td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-[#111418] dark:text-white font-medium">{{ $user->UserName }}</td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-[#617589] dark:text-gray-400">{{ $user->UserEmail }}</td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-[#617589] dark:text-gray-400">{{ $user->UserPhone ?: 'Chưa cập nhật' }}</td>
            <td class="px-6 py-4 whitespace-nowrap">
              <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
                @if($user->UserGender == 'Nam') bg-blue-100 dark:bg-blue-900/50 text-blue-800 dark:text-blue-300
                @elseif($user->UserGender == 'Nữ') bg-pink-100 dark:bg-pink-900/50 text-pink-800 dark:text-pink-300
                @else bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-300 @endif">
                {{ $user->UserGender }}
              </span>
            </td>
            <td class="px-6 py-4 whitespace-nowrap">
              <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
                @if($user->role->RoleCode == 'ADM') bg-red-100 dark:bg-red-900/50 text-red-800 dark:text-red-300
                @elseif($user->role->RoleCode == 'EMP') bg-yellow-100 dark:bg-yellow-900/50 text-yellow-800 dark:text-yellow-300
                @else bg-cyan-100 dark:bg-cyan-900/50 text-cyan-800 dark:text-cyan-300 @endif">
                {{ $user->role->RoleName }}
              </span>
            </td>
            <td class="px-6 py-4 whitespace-nowrap">
              @if($user->is_google_user)
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 dark:bg-green-900/50 text-green-800 dark:text-green-300">
                  <svg class="w-3 h-3 mr-1" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                    <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                    <path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/>
                    <path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/>
                  </svg>
                  Google
                </span>
              @else
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-300">
                  <span class="material-symbols-outlined text-xs mr-1">person</span>
                  Thường
                </span>
              @endif
            </td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-[#617589] dark:text-gray-400">{{ $user->created_at->format('d/m/Y H:i') }}</td>
            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
              <div class="flex justify-end gap-2">
                <!-- View Button -->
                <a href="{{ route('admin.users.show', $user->UserID) }}" 
                   class="p-2 rounded-md hover:bg-blue-50 dark:hover:bg-blue-900/20 text-blue-600 dark:text-blue-400 transition-colors"
                   title="Xem chi tiết">
                  <span class="material-symbols-outlined text-base">visibility</span>
                </a>
                
                @if($user->role->RoleCode !== 'ADM')
                  <!-- Edit Button -->
                  <a href="{{ route('admin.users.edit', $user->UserID) }}" 
                     class="p-2 rounded-md hover:bg-yellow-50 dark:hover:bg-yellow-900/20 text-yellow-600 dark:text-yellow-400 transition-colors"
                     title="Chỉnh sửa">
                    <span class="material-symbols-outlined text-base">edit</span>
                  </a>
                @endif
                
                @if(!$user->is_google_user && $user->role->RoleCode !== 'ADM')
                  <!-- Reset Password Button -->
                  <form method="POST" action="{{ route('admin.users.reset-password', $user->UserID) }}" class="inline">
                    @csrf
                    @method('PATCH')
                    <button type="submit" 
                            class="p-2 rounded-md hover:bg-purple-50 dark:hover:bg-purple-900/20 text-purple-600 dark:text-purple-400 transition-colors"
                            onclick="return confirm('Bạn có chắc muốn reset mật khẩu?')"
                            title="Reset mật khẩu">
                      <span class="material-symbols-outlined text-base">key</span>
                    </button>
                  </form>
                @endif
                
                @if($user->role->RoleCode !== 'ADM')
                  <!-- Reset Avatar Button -->
                  <form method="POST" action="{{ route('admin.users.avatar.reset', $user->UserID) }}" class="inline">
                    @csrf
                    @method('POST')
                    <button type="submit" 
                            class="p-2 rounded-md hover:bg-gray-100 dark:hover:bg-gray-800 text-[#617589] dark:text-gray-400 transition-colors"
                            onclick="return confirm('Bạn có chắc muốn đặt lại avatar về mặc định?')"
                            title="Reset Avatar">
                      <span class="material-symbols-outlined text-base">account_circle</span>
                    </button>
                  </form>
                  
                  <!-- Delete Button -->
                  <form method="POST" action="{{ route('admin.users.destroy', $user->UserID) }}" class="inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" 
                            class="p-2 rounded-md hover:bg-red-50 dark:hover:bg-red-900/40 text-red-500 transition-colors"
                            onclick="return confirm('Bạn có chắc muốn xóa người dùng này?')"
                            title="Xóa người dùng">
                      <span class="material-symbols-outlined text-base">delete</span>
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
  $("#usersTable").DataTable({
    "responsive": true, 
    "lengthChange": false, 
    "autoWidth": false,
    "order": [], // Tắt sắp xếp mặc định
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