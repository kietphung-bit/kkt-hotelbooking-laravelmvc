@extends('admin.layout')

@section('title', 'Sửa User')

@section('content')
<div class="flex flex-col gap-6">
  <!-- Page Heading -->
  <div class="flex flex-wrap justify-between items-center gap-4">
    <div class="flex flex-col gap-2">
      <h1 class="text-[#111418] dark:text-white text-4xl font-black leading-tight tracking-[-0.033em]">Chỉnh Sửa Người Dùng</h1>
      <p class="text-[#617589] dark:text-gray-400 text-base font-normal leading-normal">Cập nhật thông tin cho: <span class="font-semibold">{{ $user->UserName }}</span></p>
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

      <!-- Google Account Warning -->
      @if($user->is_google_user)
        <div class="mb-6 bg-yellow-50 dark:bg-yellow-900/20 border-l-4 border-yellow-500 p-4 rounded-r-lg">
          <div class="flex items-start">
            <span class="material-symbols-outlined text-yellow-500 mr-3 mt-0.5">warning</span>
            <div class="flex-1">
              <h3 class="text-sm font-semibold text-yellow-800 dark:text-yellow-300 mb-1">Tài khoản Google</h3>
              <p class="text-sm text-yellow-700 dark:text-yellow-400">Một số thông tin từ Google không thể chỉnh sửa.</p>
            </div>
          </div>
        </div>
      @endif

      <form action="{{ route('admin.users.update', $user) }}" method="POST">
        @csrf
        @method('PUT')

        <!-- Form Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
          
          <!-- Mã User (Disabled) -->
          <div>
            <label for="usercode" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
              Mã User
            </label>
            <input 
              type="text" 
              id="usercode" 
              value="{{ $user->UserCode }}" 
              disabled
              class="block w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-gray-100 dark:bg-gray-800/50 px-4 py-3 text-gray-500 dark:text-gray-400 cursor-not-allowed">
            <p class="mt-1.5 text-xs text-gray-500 dark:text-gray-400">Mã User không thể thay đổi</p>
          </div>

          <!-- Họ và Tên -->
          <div>
            <label for="fullname" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
              Họ và tên <span class="text-red-500">*</span>
            </label>
            <input 
              type="text" 
              id="fullname" 
              name="fullname" 
              value="{{ old('fullname', $user->UserName) }}" 
              {{ $user->is_google_user ? 'readonly' : 'required' }}
              class="block w-full rounded-lg border @error('fullname') border-red-500 @else border-gray-300 dark:border-gray-600 @enderror {{ $user->is_google_user ? 'bg-gray-100 dark:bg-gray-800/50 cursor-not-allowed' : 'bg-white dark:bg-gray-800' }} px-4 py-3 text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-gray-500 focus:border-primary focus:ring-2 focus:ring-primary/20 transition-colors"
              placeholder="Nhập họ và tên đầy đủ">
            @if($user->is_google_user)
              <p class="mt-1.5 text-xs text-gray-500 dark:text-gray-400">Thông tin từ Google, không thể sửa</p>
            @endif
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
              value="{{ old('email', $user->UserEmail) }}" 
              {{ $user->is_google_user ? 'readonly' : 'required' }}
              class="block w-full rounded-lg border @error('email') border-red-500 @else border-gray-300 dark:border-gray-600 @enderror {{ $user->is_google_user ? 'bg-gray-100 dark:bg-gray-800/50 cursor-not-allowed' : 'bg-white dark:bg-gray-800' }} px-4 py-3 text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-gray-500 focus:border-primary focus:ring-2 focus:ring-primary/20 transition-colors"
              placeholder="example@email.com">
            @if($user->is_google_user)
              <p class="mt-1.5 text-xs text-gray-500 dark:text-gray-400">Email Google, không thể sửa</p>
            @endif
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
              <option value="Nam" {{ old('gender', $user->UserGender) == 'Nam' ? 'selected' : '' }}>Nam</option>
              <option value="Nữ" {{ old('gender', $user->UserGender) == 'Nữ' ? 'selected' : '' }}>Nữ</option>
              <option value="Khác" {{ old('gender', $user->UserGender) == 'Khác' ? 'selected' : '' }}>Khác</option>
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
                  <option value="{{ $role->RoleID }}" {{ old('role_id', $user->role->RoleID) == $role->RoleID ? 'selected' : '' }}>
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

          <!-- Ngày sinh -->
          <div>
            <label for="date_of_birth" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
              Ngày sinh
            </label>
            <input 
              type="date" 
              id="date_of_birth" 
              name="date_of_birth" 
              value="{{ old('date_of_birth', $user->UserBirthDate ? $user->UserBirthDate->format('Y-m-d') : '') }}"
              class="block w-full rounded-lg border @error('date_of_birth') border-red-500 @else border-gray-300 dark:border-gray-600 @enderror bg-white dark:bg-gray-800 px-4 py-3 text-gray-900 dark:text-white focus:border-primary focus:ring-2 focus:ring-primary/20 transition-colors">
            @error('date_of_birth')
              <p class="mt-2 text-sm text-red-600 dark:text-red-400 flex items-center gap-1">
                <span class="material-symbols-outlined text-base">error</span>
                {{ $message }}
              </p>
            @enderror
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
            Cập Nhật
          </button>
        </div>

      </form>

    </div>
  </div>

  <!-- Account Management Actions (Only for non-Google accounts) -->
  @if(!$user->is_google_user)
    <div class="bg-white dark:bg-background-dark/70 dark:backdrop-blur-sm rounded-xl border border-gray-200/80 dark:border-gray-700/60 shadow-lg dark:shadow-2xl overflow-hidden">
      <div class="p-6 sm:p-8">
        <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-6 flex items-center gap-2">
          <span class="material-symbols-outlined text-primary">settings</span>
          Thao tác quản lý tài khoản
        </h2>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
          
          <!-- Reset Password -->
          <div class="bg-gray-50 dark:bg-gray-800/50 rounded-lg p-5 border border-gray-200 dark:border-gray-700">
            <div class="flex items-start gap-3 mb-4">
              <span class="material-symbols-outlined text-yellow-500 text-2xl">key</span>
              <div>
                <h3 class="font-semibold text-gray-900 dark:text-white mb-1">Reset Mật khẩu</h3>
                <p class="text-sm text-gray-600 dark:text-gray-400">Reset về mật khẩu mặc định: <span class="font-mono font-bold">P@ssword!</span></p>
                <p class="text-xs text-gray-500 dark:text-gray-500 mt-1">Người dùng sẽ phải đổi mật khẩu khi đăng nhập</p>
              </div>
            </div>
            <form action="{{ route('admin.users.reset-password', $user) }}" method="POST">
              @csrf
              @method('PATCH')
              <button type="submit" 
                      onclick="return confirm('Bạn có chắc muốn reset mật khẩu? Mật khẩu mới sẽ là: P@ssword!')"
                      class="w-full inline-flex items-center justify-center rounded-lg h-10 px-4 text-sm font-bold bg-yellow-500 text-white hover:bg-yellow-600 transition-colors">
                <span class="material-symbols-outlined mr-2 text-base">refresh</span>
                Reset Mật khẩu
              </button>
            </form>
          </div>

          <!-- Reset Avatar -->
          <div class="bg-gray-50 dark:bg-gray-800/50 rounded-lg p-5 border border-gray-200 dark:border-gray-700">
            <div class="flex items-start gap-3 mb-4">
              <span class="material-symbols-outlined text-gray-500 text-2xl">account_circle</span>
              <div>
                <h3 class="font-semibold text-gray-900 dark:text-white mb-1">Reset Avatar</h3>
                <p class="text-sm text-gray-600 dark:text-gray-400">Reset về avatar mặc định của hệ thống</p>
                <p class="text-xs text-gray-500 dark:text-gray-500 mt-1">Hiện tại: {{ $user->AvatarURL ? 'Có avatar tùy chỉnh' : 'Avatar mặc định' }}</p>
              </div>
            </div>
            <form action="{{ route('admin.users.avatar.reset', $user) }}" method="POST">
              @csrf
              @method('POST')
              <button type="submit" 
                      onclick="return confirm('Bạn có chắc muốn reset avatar về mặc định?')"
                      class="w-full inline-flex items-center justify-center rounded-lg h-10 px-4 text-sm font-bold bg-gray-600 dark:bg-gray-700 text-white hover:bg-gray-700 dark:hover:bg-gray-600 transition-colors">
                <span class="material-symbols-outlined mr-2 text-base">refresh</span>
                Reset Avatar
              </button>
            </form>
          </div>

        </div>
      </div>
    </div>
  @endif

  <!-- Google Account Info -->
  @if($user->is_google_user)
    <div class="bg-white dark:bg-background-dark/70 dark:backdrop-blur-sm rounded-xl border border-gray-200/80 dark:border-gray-700/60 shadow-lg dark:shadow-2xl overflow-hidden">
      <div class="p-6 sm:p-8">
        <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-6 flex items-center gap-2">
          <svg class="w-6 h-6" viewBox="0 0 24 24" fill="currentColor">
            <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"/>
            <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/>
            <path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z" fill="#FBBC05"/>
            <path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"/>
          </svg>
          Thông tin tài khoản Google
        </h2>
        
        <div class="space-y-3">
          <div class="flex items-center justify-between py-2 border-b border-gray-200 dark:border-gray-700">
            <span class="text-sm font-medium text-gray-600 dark:text-gray-400">Google ID</span>
            <span class="text-sm font-mono text-gray-900 dark:text-white">{{ $user->google_id }}</span>
          </div>
          <div class="flex items-center justify-between py-2">
            <span class="text-sm font-medium text-gray-600 dark:text-gray-400">Trạng thái đổi mật khẩu</span>
            @if($user->password_changed)
              <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 dark:bg-green-900/50 text-green-800 dark:text-green-300">
                Đã đổi
              </span>
            @else
              <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 dark:bg-yellow-900/50 text-yellow-800 dark:text-yellow-300">
                Chưa đổi
              </span>
            @endif
          </div>
        </div>
      </div>
    </div>
  @endif

</div>
@endsection