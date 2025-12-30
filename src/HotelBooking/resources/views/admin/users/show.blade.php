@extends('admin.layout')

@section('title', 'Chi tiết User')

@section('content')
<div class="flex flex-col gap-6">
  <!-- Page Header -->
  <div class="flex items-center justify-between">
    <div>
      <h1 class="text-[#111418] dark:text-white text-[32px] font-black leading-tight tracking-[-0.033em] mb-2">Chi tiết User</h1>
      <div class="flex items-center gap-2 text-sm text-[#617589] dark:text-gray-400">
        <a href="{{ route('admin.dashboard') }}" class="hover:text-primary transition-colors">Trang chủ</a>
        <span class="material-symbols-outlined text-base">chevron_right</span>
        <a href="{{ route('admin.users.index') }}" class="hover:text-primary transition-colors">Quản lý User</a>
        <span class="material-symbols-outlined text-base">chevron_right</span>
        <span class="text-gray-900 dark:text-white">Chi tiết</span>
      </div>
    </div>
    <div class="flex items-center gap-3">
      @if($user->role->RoleCode !== 'ADM')
        <a href="{{ route('admin.users.edit', $user) }}" 
           class="inline-flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-yellow-500 to-yellow-600 text-white rounded-lg font-semibold hover:shadow-lg transition-all">
          <span class="material-symbols-outlined text-base">edit</span>
          Chỉnh sửa
        </a>
      @endif
      <a href="{{ route('admin.users.index') }}" 
         class="inline-flex items-center gap-2 px-6 py-3 bg-gray-500 text-white rounded-lg font-semibold hover:bg-gray-600 transition-colors">
        <span class="material-symbols-outlined text-base">arrow_back</span>
        Quay lại
      </a>
    </div>
  </div>

  <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Main Information (Left Col - 2/3) -->
    <div class="lg:col-span-2 flex flex-col gap-6">
      <!-- User Information Card -->
      <div class="bg-white dark:bg-background-dark/70 rounded-xl border border-gray-200/80 dark:border-gray-700/60 shadow-lg overflow-hidden">
        <div class="bg-gradient-to-r from-primary to-blue-600 px-6 py-4">
          <h2 class="text-white text-xl font-bold flex items-center gap-2">
            <span class="material-symbols-outlined">person</span>
            Thông tin chi tiết User
          </h2>
        </div>
        <div class="p-6">
          <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Left Column -->
            <div class="space-y-4">
              <div class="flex items-start gap-3">
                <span class="material-symbols-outlined text-primary text-2xl">tag</span>
                <div>
                  <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Mã User</p>
                  <p class="text-lg font-bold text-gray-900 dark:text-white">
                    <span class="inline-flex items-center px-3 py-1 rounded-lg bg-blue-100 dark:bg-blue-900/50 text-blue-800 dark:text-blue-300">
                      {{ $user->UserCode }}
                    </span>
                  </p>
                </div>
              </div>

              <div class="flex items-start gap-3">
                <span class="material-symbols-outlined text-primary text-2xl">badge</span>
                <div>
                  <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Họ và tên</p>
                  <p class="text-base font-semibold text-gray-900 dark:text-white">{{ $user->UserName }}</p>
                </div>
              </div>

              <div class="flex items-start gap-3">
                <span class="material-symbols-outlined text-primary text-2xl">email</span>
                <div>
                  <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Email</p>
                  <p class="text-base font-semibold text-gray-900 dark:text-white">{{ $user->UserEmail }}</p>
                </div>
              </div>

              <div class="flex items-start gap-3">
                <span class="material-symbols-outlined text-primary text-2xl">{{ $user->UserGender == 'Nam' ? 'male' : 'female' }}</span>
                <div>
                  <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Giới tính</p>
                  <p class="text-base font-semibold text-gray-900 dark:text-white">{{ $user->UserGender }}</p>
                </div>
              </div>

              <div class="flex items-start gap-3">
                <span class="material-symbols-outlined text-primary text-2xl">cake</span>
                <div>
                  <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Ngày sinh</p>
                  <p class="text-base font-semibold text-gray-900 dark:text-white">
                    {{ $user->UserBirthDate ? $user->UserBirthDate->format('d/m/Y') : 'Chưa cập nhật' }}
                  </p>
                </div>
              </div>
            </div>

            <!-- Right Column -->
            <div class="space-y-4">
              <div class="flex items-start gap-3">
                <span class="material-symbols-outlined text-primary text-2xl">shield_person</span>
                <div>
                  <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Quyền</p>
                  <p class="mt-1">
                    @if($user->role->RoleCode == 'ADM')
                      <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-red-100 dark:bg-red-900/50 text-red-800 dark:text-red-300 text-sm font-semibold">
                        <span class="material-symbols-outlined text-sm">admin_panel_settings</span>
                        {{ $user->role->RoleName }}
                      </span>
                    @elseif($user->role->RoleCode == 'EMP')
                      <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-yellow-100 dark:bg-yellow-900/50 text-yellow-800 dark:text-yellow-300 text-sm font-semibold">
                        <span class="material-symbols-outlined text-sm">badge</span>
                        {{ $user->role->RoleName }}
                      </span>
                    @else
                      <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-blue-100 dark:bg-blue-900/50 text-blue-800 dark:text-blue-300 text-sm font-semibold">
                        <span class="material-symbols-outlined text-sm">person</span>
                        {{ $user->role->RoleName }}
                      </span>
                    @endif
                  </p>
                </div>
              </div>

              <div class="flex items-start gap-3">
                <span class="material-symbols-outlined text-primary text-2xl">account_circle</span>
                <div>
                  <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Loại tài khoản</p>
                  <p class="mt-1">
                    @if($user->is_google_user)
                      <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-green-100 dark:bg-green-900/50 text-green-800 dark:text-green-300 text-sm font-semibold">
                        <span class="material-symbols-outlined text-sm">verified</span>
                        Google
                      </span>
                    @else
                      <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-gray-100 dark:bg-gray-800 text-gray-800 dark:text-gray-300 text-sm font-semibold">
                        <span class="material-symbols-outlined text-sm">person</span>
                        Tài khoản thường
                      </span>
                    @endif
                  </p>
                </div>
              </div>

              @if($user->is_google_user)
                <div class="flex items-start gap-3">
                  <span class="material-symbols-outlined text-primary text-2xl">fingerprint</span>
                  <div>
                    <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Google ID</p>
                    <p class="text-sm font-mono text-gray-900 dark:text-white break-all">{{ $user->google_id }}</p>
                  </div>
                </div>

                <div class="flex items-start gap-3">
                  <span class="material-symbols-outlined text-primary text-2xl">lock_reset</span>
                  <div>
                    <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Đã đổi mật khẩu</p>
                    <p class="mt-1">
                      @if($user->password_changed)
                        <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-green-100 dark:bg-green-900/50 text-green-800 dark:text-green-300 text-sm font-semibold">
                          <span class="material-symbols-outlined text-sm">check_circle</span>
                          Đã đổi
                        </span>
                      @else
                        <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-yellow-100 dark:bg-yellow-900/50 text-yellow-800 dark:text-yellow-300 text-sm font-semibold">
                          <span class="material-symbols-outlined text-sm">pending</span>
                          Chưa đổi
                        </span>
                      @endif
                    </p>
                  </div>
                </div>
              @endif

              <div class="flex items-start gap-3">
                <span class="material-symbols-outlined text-primary text-2xl">schedule</span>
                <div>
                  <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Ngày tạo</p>
                  <p class="text-sm text-gray-900 dark:text-white">{{ $user->created_at->format('d/m/Y H:i:s') }}</p>
                </div>
              </div>

              <div class="flex items-start gap-3">
                <span class="material-symbols-outlined text-primary text-2xl">update</span>
                <div>
                  <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Cập nhật cuối</p>
                  <p class="text-sm text-gray-900 dark:text-white">{{ $user->updated_at->format('d/m/Y H:i:s') }}</p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      @if($user->role->RoleCode === 'ADM')
      <!-- Admin Notice -->
      <div class="bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-700 rounded-xl p-6">
        <div class="flex items-center gap-3">
          <span class="material-symbols-outlined text-blue-600 dark:text-blue-400 text-3xl">info</span>
          <div>
            <p class="text-sm font-semibold text-blue-900 dark:text-blue-300">Lưu ý</p>
            <p class="text-sm text-blue-800 dark:text-blue-400">Đây là tài khoản Admin, không thể thực hiện các thao tác sửa đổi hoặc xóa.</p>
          </div>
        </div>
      </div>
      @endif
    </div>

    <!-- Sidebar (Right Col - 1/3) -->
    <div class="flex flex-col gap-6">
      <!-- Avatar Card -->
      @if($user->Avatar)
      <div class="bg-white dark:bg-background-dark/70 rounded-xl border border-gray-200/80 dark:border-gray-700/60 shadow-lg overflow-hidden">
        <div class="bg-gradient-to-r from-purple-500 to-purple-600 px-6 py-4">
          <h2 class="text-white text-lg font-bold flex items-center gap-2">
            <span class="material-symbols-outlined">photo_camera</span>
            Avatar
          </h2>
        </div>
        <div class="p-6 flex flex-col items-center">
          <img src="{{ $user->is_google_user ? $user->Avatar : asset($user->Avatar) }}" 
               alt="Avatar" 
               class="w-40 h-40 rounded-full border-4 border-gray-200 dark:border-gray-700 object-cover shadow-lg">
          <p class="text-sm text-gray-500 dark:text-gray-400 mt-4">
            @if($user->is_google_user)
              <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-green-100 dark:bg-green-900/50 text-green-800 dark:text-green-300 text-xs font-semibold">
                <span class="material-symbols-outlined text-xs">verified</span>
                Avatar từ Google
              </span>
            @else
              <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-blue-100 dark:bg-blue-900/50 text-blue-800 dark:text-blue-300 text-xs font-semibold">
                <span class="material-symbols-outlined text-xs">upload</span>
                Avatar hệ thống
              </span>
            @endif
          </p>
        </div>
      </div>
      @endif

      <!-- Quick Stats Card -->
      <div class="bg-white dark:bg-background-dark/70 rounded-xl border border-gray-200/80 dark:border-gray-700/60 shadow-lg overflow-hidden">
        <div class="bg-gradient-to-r from-indigo-500 to-indigo-600 px-6 py-4">
          <h2 class="text-white text-lg font-bold flex items-center gap-2">
            <span class="material-symbols-outlined">insights</span>
            Thống kê nhanh
          </h2>
        </div>
        <div class="p-6 space-y-3">
          <div class="flex items-center justify-between p-3 bg-gray-50 dark:bg-gray-800/50 rounded-lg">
            <div class="flex items-center gap-2">
              <span class="material-symbols-outlined text-gray-600 dark:text-gray-400">schedule</span>
              <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Thành viên từ</span>
            </div>
            <span class="text-sm font-bold text-gray-900 dark:text-white">{{ $user->created_at->diffForHumans() }}</span>
          </div>
          
          <div class="flex items-center justify-between p-3 bg-gray-50 dark:bg-gray-800/50 rounded-lg">
            <div class="flex items-center gap-2">
              <span class="material-symbols-outlined text-gray-600 dark:text-gray-400">update</span>
              <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Cập nhật gần đây</span>
            </div>
            <span class="text-sm font-bold text-gray-900 dark:text-white">{{ $user->updated_at->diffForHumans() }}</span>
          </div>

          @if($user->is_google_user)
          <div class="flex items-center justify-between p-3 bg-green-50 dark:bg-green-900/20 rounded-lg">
            <div class="flex items-center gap-2">
              <span class="material-symbols-outlined text-green-600 dark:text-green-400">verified</span>
              <span class="text-sm font-medium text-green-700 dark:text-green-300">Xác thực Google</span>
            </div>
            <span class="material-symbols-outlined text-green-600 dark:text-green-400">check</span>
          </div>
          @endif
        </div>
      </div>
    </div>
  </div>
</div>
@endsection