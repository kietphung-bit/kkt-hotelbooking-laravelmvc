@extends('admin.layout')

@section('title', 'Thêm User')

@section('content')
<div class="flex flex-col gap-6">
  <!-- Page Heading -->
  <div class="flex flex-wrap justify-between items-center gap-4">
    <div class="flex flex-col gap-2">
      <h1 class="text-[#111418] dark:text-white text-4xl font-black leading-tight tracking-[-0.033em]">Thêm Người Dùng Mới</h1>
      <p class="text-[#617589] dark:text-gray-400 text-base font-normal leading-normal">Tạo tài khoản mới cho nhân viên hoặc khách hàng trong hệ thống.</p>
    </div>
    <a href="{{ route('admin.users.index') }}" class="flex items-center justify-center rounded-lg h-12 bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-gray-300 gap-2 text-sm font-bold leading-normal tracking-[0.015em] px-5 hover:bg-gray-200 dark:hover:bg-gray-700 transition-colors border border-gray-300 dark:border-gray-600">
      <span class="material-symbols-outlined">arrow_back</span>
      <span class="truncate">Quay lại</span>
    </a>
  </div>

  <!-- Form Card -->
  <div class="bg-white dark:bg-background-dark/70 dark:backdrop-blur-sm rounded-xl border border-gray-200/80 dark:border-gray-700/60 shadow-lg dark:shadow-2xl overflow-hidden">
    <div class="p-6 sm:p-8">
      
      <!-- Error Summary -->
      @if($errors->any())
        <div class="mb-6 bg-red-50 dark:bg-red-900/20 border-l-4 border-red-500 p-4 rounded-r-lg">
          <div class="flex items-start">
            <span class="material-symbols-outlined text-red-500 mr-3 mt-0.5">error</span>
            <div class="flex-1">
              <h3 class="text-sm font-semibold text-red-800 dark:text-red-300 mb-2">Vui lòng kiểm tra lại các trường sau:</h3>
              <ul class="list-disc list-inside text-sm text-red-700 dark:text-red-400 space-y-1">
                @foreach($errors->all() as $error)
                  <li>{{ $error }}</li>
                @endforeach
              </ul>
            </div>
          </div>
        </div>
      @endif

      <form action="{{ route('admin.users.store') }}" method="POST">
        @csrf

        <!-- Form Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
          
          <!-- Họ và Tên -->
          <div>
            <label for="fullname" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
              Họ và tên <span class="text-red-500">*</span>
            </label>
            <input 
              type="text" 
              id="fullname" 
              name="fullname" 
              value="{{ old('fullname') }}" 
              required
              class="block w-full rounded-lg border @error('fullname') border-red-500 @else border-gray-300 dark:border-gray-600 @enderror bg-white dark:bg-gray-800 px-4 py-3 text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-gray-500 focus:border-primary focus:ring-2 focus:ring-primary/20 transition-colors"
              placeholder="Nhập họ và tên đầy đủ">
            @error('fullname')
              <p class="mt-2 text-sm text-red-600 dark:text-red-400 flex items-center gap-1">
                <span class="material-symbols-outlined text-base">error</span>
                {{ $message }}
              </p>
            @enderror
          </div>

          <!-- Email -->
          <div>
            <label for="email" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
              Email <span class="text-red-500">*</span>
            </label>
            <input 
              type="email" 
              id="email" 
              name="email" 
              value="{{ old('email') }}" 
              required
              class="block w-full rounded-lg border @error('email') border-red-500 @else border-gray-300 dark:border-gray-600 @enderror bg-white dark:bg-gray-800 px-4 py-3 text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-gray-500 focus:border-primary focus:ring-2 focus:ring-primary/20 transition-colors"
              placeholder="example@email.com">
            @error('email')
              <p class="mt-2 text-sm text-red-600 dark:text-red-400 flex items-center gap-1">
                <span class="material-symbols-outlined text-base">error</span>
                {{ $message }}
              </p>
            @enderror
          </div>

          <!-- Giới tính -->
          <div>
            <label for="gender" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
              Giới tính <span class="text-red-500">*</span>
            </label>
            <select 
              id="gender" 
              name="gender" 
              required
              class="block w-full rounded-lg border @error('gender') border-red-500 @else border-gray-300 dark:border-gray-600 @enderror bg-white dark:bg-gray-800 px-4 py-3 text-gray-900 dark:text-white focus:border-primary focus:ring-2 focus:ring-primary/20 transition-colors">
              <option value="" class="text-gray-400">Chọn giới tính</option>
              <option value="Nam" {{ old('gender') == 'Nam' ? 'selected' : '' }}>Nam</option>
              <option value="Nữ" {{ old('gender') == 'Nữ' ? 'selected' : '' }}>Nữ</option>
              <option value="Khác" {{ old('gender') == 'Khác' ? 'selected' : '' }}>Khác</option>
            </select>
            @error('gender')
              <p class="mt-2 text-sm text-red-600 dark:text-red-400 flex items-center gap-1">
                <span class="material-symbols-outlined text-base">error</span>
                {{ $message }}
              </p>
            @enderror
          </div>

          <!-- Quyền -->
          <div>
            <label for="role_id" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
              Quyền <span class="text-red-500">*</span>
            </label>
            <select 
              id="role_id" 
              name="role_id" 
              required
              class="block w-full rounded-lg border @error('role_id') border-red-500 @else border-gray-300 dark:border-gray-600 @enderror bg-white dark:bg-gray-800 px-4 py-3 text-gray-900 dark:text-white focus:border-primary focus:ring-2 focus:ring-primary/20 transition-colors">
              <option value="" class="text-gray-400">Chọn quyền</option>
              @foreach($roles as $role)
                @if($role->RoleCode !== 'ADM')
                  <option value="{{ $role->RoleID }}" {{ old('role_id') == $role->RoleID ? 'selected' : '' }}>
                    {{ $role->RoleName }}
                  </option>
                @endif
              @endforeach
            </select>
            @error('role_id')
              <p class="mt-2 text-sm text-red-600 dark:text-red-400 flex items-center gap-1">
                <span class="material-symbols-outlined text-base">error</span>
                {{ $message }}
              </p>
            @enderror
          </div>

        </div>

        <!-- Info Alert -->
        <div class="mt-6 bg-blue-50 dark:bg-blue-900/20 border-l-4 border-blue-500 p-4 rounded-r-lg">
          <div class="flex items-start">
            <span class="material-symbols-outlined text-blue-500 mr-3 mt-0.5">info</span>
            <div class="flex-1">
              <h3 class="text-sm font-semibold text-blue-800 dark:text-blue-300 mb-2">Lưu ý quan trọng:</h3>
              <ul class="text-sm text-blue-700 dark:text-blue-400 space-y-1.5">
                <li class="flex items-start gap-2">
                  <span class="text-blue-500 mt-0.5">•</span>
                  <span>Tài khoản được tạo sẽ là tài khoản thường (không phải Google)</span>
                </li>
                <li class="flex items-start gap-2">
                  <span class="text-blue-500 mt-0.5">•</span>
                  <span>Mã User sẽ được tự động tạo theo quyền đã chọn</span>
                </li>
                <li class="flex items-start gap-2">
                  <span class="text-blue-500 mt-0.5">•</span>
                  <span>Mật khẩu mặc định: <strong class="font-bold">P@ssword!</strong></span>
                </li>
                <li class="flex items-start gap-2">
                  <span class="text-blue-500 mt-0.5">•</span>
                  <span>Người dùng sẽ được yêu cầu đổi mật khẩu khi đăng nhập lần đầu</span>
                </li>
                <li class="flex items-start gap-2">
                  <span class="text-blue-500 mt-0.5">•</span>
                  <span>Avatar mặc định sẽ được gán tự động</span>
                </li>
              </ul>
            </div>
          </div>
        </div>

        <!-- Action Buttons -->
        <div class="mt-8 flex flex-col sm:flex-row gap-3 justify-end">
          <a href="{{ route('admin.users.index') }}" class="inline-flex items-center justify-center rounded-lg h-12 px-6 text-sm font-bold leading-normal tracking-[0.015em] bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-gray-300 hover:bg-gray-200 dark:hover:bg-gray-700 transition-colors border border-gray-300 dark:border-gray-600">
            <span class="material-symbols-outlined mr-2">close</span>
            Hủy bỏ
          </a>
          <button type="submit" class="inline-flex items-center justify-center rounded-lg h-12 px-6 text-sm font-bold leading-normal tracking-[0.015em] bg-primary text-white hover:bg-primary/90 transition-colors shadow-md hover:shadow-lg">
            <span class="material-symbols-outlined mr-2" style="font-variation-settings: 'FILL' 1;">save</span>
            Tạo Người Dùng
          </button>
        </div>

      </form>

    </div>
  </div>
</div>
@endsection