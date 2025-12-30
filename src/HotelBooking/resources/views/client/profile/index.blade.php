@extends('layouts.client')

@section('title', 'KKT - Thông tin cá nhân')

@section('content')
<section class="py-8">
    <div class="mx-auto max-w-4xl px-4">
        <!-- Page Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-text-light dark:text-text-dark mb-2">Thông tin cá nhân</h1>
            <p class="text-text-light/60 dark:text-text-dark/60">Quản lý thông tin tài khoản của bạn</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Profile Navigation -->
            <div class="lg:col-span-1">
                <div class="bg-white dark:bg-background-dark rounded-lg p-6 shadow-lg border border-neutral-light dark:border-neutral-dark">
                    <div class="text-center mb-6">
                        <div class="w-20 h-20 mx-auto mb-4 relative">
                            <img src="{{ asset(auth()->user()->AvatarURL ?? '/images/users/default.png') }}" 
                                 alt="Avatar" 
                                 class="w-20 h-20 rounded-full object-cover border-2 border-primary"
                                 onerror="this.src='{{ asset('/images/users/default.png') }}'">
                        </div>
                        <h3 class="text-lg font-bold">{{ auth()->user()->UserName }}</h3>
                        <p class="text-sm text-text-light/60 dark:text-text-dark/60">{{ auth()->user()->UserCode }}</p>
                    </div>
                    
                    <nav class="space-y-2">
                        <a href="{{ route('client.profile') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg bg-primary/10 text-primary font-medium">
                            <span class="material-symbols-outlined">person</span>
                            Thông tin cá nhân
                        </a>
                        <a href="{{ route('client.booking-history') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-neutral-light/50 dark:hover:bg-neutral-dark/50 transition-colors">
                            <span class="material-symbols-outlined">history</span>
                            Lịch sử đặt phòng
                        </a>
                        <a href="#" class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-neutral-light/50 dark:hover:bg-neutral-dark/50 transition-colors">
                            <span class="material-symbols-outlined">notifications</span>
                            Thông báo
                        </a>
                        <a href="#" class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-neutral-light/50 dark:hover:bg-neutral-dark/50 transition-colors">
                            <span class="material-symbols-outlined">security</span>
                            Bảo mật
                        </a>
                    </nav>
                </div>
            </div>

            <!-- Profile Form -->
            <div class="lg:col-span-2">
                <div class="bg-white dark:bg-background-dark rounded-lg p-6 shadow-lg border border-neutral-light dark:border-neutral-dark">
                    <!-- Success/Error Messages -->
                    @if(session('success'))
                    <div class="mb-6 p-4 bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 rounded-lg">
                        <div class="flex items-center">
                            <span class="material-symbols-outlined text-green-600 mr-2">check_circle</span>
                            <p class="text-green-600 dark:text-green-400">{{ session('success') }}</p>
                        </div>
                    </div>
                    @endif

                    @if($errors->any())
                    <div class="mb-6 p-4 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-lg">
                        <div class="flex items-start">
                            <span class="material-symbols-outlined text-red-600 mr-2 flex-shrink-0">error</span>
                            <div>
                                @foreach($errors->all() as $error)
                                    <p class="text-red-600 dark:text-red-400 text-sm">{{ $error }}</p>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    @endif

                    <!-- Avatar Upload Section -->
                    <div class="mb-8 pb-8 border-b border-neutral-light dark:border-neutral-dark">
                        <h2 class="text-xl font-bold mb-4">Ảnh đại diện</h2>
                        <div class="flex items-center gap-6">
                            <img src="{{ asset(auth()->user()->AvatarURL ?? '/images/users/default.png') }}" 
                                 alt="Avatar" 
                                 id="avatarPreview"
                                 class="w-24 h-24 rounded-full object-cover border-2 border-primary"
                                 onerror="this.src='{{ asset('/images/users/default.png') }}'">
                            <div class="flex-1">
                                <form action="{{ route('client.profile.avatar.update') }}" method="POST" enctype="multipart/form-data" id="avatarForm">
                                    @csrf
                                    @method('POST')
                                    <div class="flex items-center gap-3">
                                        <label class="cursor-pointer">
                                            <input type="file" name="avatar" id="avatarInput" accept="image/*" class="hidden" onchange="previewAvatar(event)">
                                            <span class="inline-flex items-center px-4 py-2 bg-primary text-white rounded-lg hover:opacity-90 transition-opacity">
                                                <span class="material-symbols-outlined mr-2 text-sm">upload</span>
                                                Chọn ảnh mới
                                            </span>
                                        </label>
                                        <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:opacity-90 transition-opacity" id="uploadBtn" style="display:none;">
                                            <span class="material-symbols-outlined mr-2 text-sm">check</span>
                                            Tải lên
                                        </button>
                                        <button type="button" onclick="cancelAvatar()" class="px-4 py-2 bg-gray-600 text-white rounded-lg hover:opacity-90 transition-opacity" id="cancelBtn" style="display:none;">
                                            Hủy
                                        </button>
                                    </div>
                                    <p class="text-sm text-text-light/60 dark:text-text-dark/60 mt-2">
                                        JPG, PNG hoặc GIF. Kích thước tối đa 2MB.
                                    </p>
                                </form>
                                <form action="{{ route('client.profile.avatar.reset') }}" method="POST" class="mt-3" onsubmit="return confirm('Bạn có chắc muốn đặt lại ảnh đại diện về mặc định?')">
                                    @csrf
                                    @method('POST')
                                    <button type="submit" class="text-sm text-red-600 hover:underline">
                                        Đặt lại ảnh mặc định
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>

                    <h2 class="text-xl font-bold mb-6">Cập nhật thông tin</h2>
                    
                    <form action="{{ route('client.profile.update') }}" method="POST" class="space-y-6">
                        @csrf
                        @method('PUT')

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Full Name -->
                            <div>
                                <label for="name" class="block text-sm font-medium mb-2">
                                    Họ và tên <span class="text-red-500">*</span>
                                </label>
                                <div class="relative">
                                    <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-gray-400">person</span>
                                    <input 
                                        id="name"
                                        name="name" 
                                        type="text" 
                                        value="{{ old('name', auth()->user()->UserName) }}"
                                        class="w-full pl-10 pr-4 py-3 border border-neutral-light dark:border-neutral-dark rounded-lg focus:border-primary focus:ring-2 focus:ring-primary/20"
                                        required
                                    >
                                </div>
                            </div>

                            <!-- Email -->
                            <div>
                                <label for="email" class="block text-sm font-medium mb-2">
                                    Email <span class="text-red-500">*</span>
                                </label>
                                <div class="relative">
                                    <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-gray-400">email</span>
                                    <input 
                                        id="email"
                                        name="email" 
                                        type="email" 
                                        value="{{ old('email', auth()->user()->UserEmail) }}"
                                        class="w-full pl-10 pr-4 py-3 border border-neutral-light dark:border-neutral-dark rounded-lg focus:border-primary focus:ring-2 focus:ring-primary/20"
                                        required
                                    >
                                </div>
                            </div>

                            <!-- Phone -->
                            <div>
                                <label for="phone" class="block text-sm font-medium mb-2">
                                    Số điện thoại <span class="text-red-500">*</span>
                                </label>
                                <div class="relative">
                                    <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-gray-400">phone</span>
                                    <input 
                                        id="phone"
                                        name="phone" 
                                        type="tel" 
                                        value="{{ old('phone', auth()->user()->UserPhone) }}"
                                        class="w-full pl-10 pr-4 py-3 border border-neutral-light dark:border-neutral-dark rounded-lg focus:border-primary focus:ring-2 focus:ring-primary/20"
                                        required
                                    >
                                </div>
                            </div>

                            <!-- Birth Date -->
                            <div>
                                <label for="birth_date" class="block text-sm font-medium mb-2">
                                    Ngày sinh
                                </label>
                                <div class="relative">
                                    <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-gray-400">calendar_month</span>
                                    <input 
                                        id="birth_date"
                                        name="birth_date" 
                                        type="date" 
                                        value="{{ old('birth_date', auth()->user()->UserBirthDate ? auth()->user()->UserBirthDate->format('Y-m-d') : '') }}"
                                        class="w-full pl-10 pr-4 py-3 border border-neutral-light dark:border-neutral-dark rounded-lg focus:border-primary focus:ring-2 focus:ring-primary/20"
                                    >
                                </div>
                            </div>
                        </div>

                        <!-- Gender -->
                        <div>
                            <label class="block text-sm font-medium mb-2">
                                Giới tính <span class="text-red-500">*</span>
                            </label>
                            <div class="grid grid-cols-3 gap-3">
                                <label class="flex items-center justify-center p-3 border border-neutral-light dark:border-neutral-dark rounded-lg cursor-pointer hover:bg-primary/10 transition-colors">
                                    <input type="radio" name="gender" value="Nam" class="sr-only peer" {{ old('gender', auth()->user()->UserGender) == 'Nam' ? 'checked' : '' }} required>
                                    <span class="flex items-center gap-2 text-sm peer-checked:text-primary peer-checked:font-medium">
                                        <span class="material-symbols-outlined text-sm">male</span>
                                        Nam
                                    </span>
                                </label>
                                <label class="flex items-center justify-center p-3 border border-neutral-light dark:border-neutral-dark rounded-lg cursor-pointer hover:bg-primary/10 transition-colors">
                                    <input type="radio" name="gender" value="Nữ" class="sr-only peer" {{ old('gender', auth()->user()->UserGender) == 'Nữ' ? 'checked' : '' }} required>
                                    <span class="flex items-center gap-2 text-sm peer-checked:text-primary peer-checked:font-medium">
                                        <span class="material-symbols-outlined text-sm">female</span>
                                        Nữ
                                    </span>
                                </label>
                                <label class="flex items-center justify-center p-3 border border-neutral-light dark:border-neutral-dark rounded-lg cursor-pointer hover:bg-primary/10 transition-colors">
                                    <input type="radio" name="gender" value="Khác" class="sr-only peer" {{ old('gender', auth()->user()->UserGender) == 'Khác' ? 'checked' : '' }} required>
                                    <span class="flex items-center gap-2 text-sm peer-checked:text-primary peer-checked:font-medium">
                                        <span class="material-symbols-outlined text-sm">transgender</span>
                                        Khác
                                    </span>
                                </label>
                            </div>
                        </div>

                        <!-- Address -->
                        <div>
                            <label for="address" class="block text-sm font-medium mb-2">
                                Địa chỉ
                            </label>
                            <div class="relative">
                                <span class="material-symbols-outlined absolute left-3 top-3 text-gray-400">location_on</span>
                                <textarea 
                                    id="address"
                                    name="address" 
                                    rows="3"
                                    class="w-full pl-10 pr-4 py-3 border border-neutral-light dark:border-neutral-dark rounded-lg focus:border-primary focus:ring-2 focus:ring-primary/20"
                                    placeholder="Nhập địa chỉ của bạn"
                                >{{ old('address', auth()->user()->UserAddress) }}</textarea>
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <div class="flex items-center gap-4">
                            <button type="submit" class="px-6 py-3 bg-primary text-white rounded-lg font-medium hover:opacity-90 transition-opacity">
                                <span class="material-symbols-outlined mr-2">save</span>
                                Cập nhật thông tin
                            </button>
                            <a href="#" class="px-6 py-3 border border-primary text-primary rounded-lg font-medium hover:bg-primary/10 transition-colors">
                                <span class="material-symbols-outlined mr-2">lock</span>
                                Đổi mật khẩu
                            </a>
                        </div>
                    </form>
                </div>

                <!-- Account Information -->
                <div class="bg-white dark:bg-background-dark rounded-lg p-6 shadow-lg border border-neutral-light dark:border-neutral-dark mt-6">
                    <h2 class="text-xl font-bold mb-6">Thông tin tài khoản</h2>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <p class="text-sm text-text-light/60 dark:text-text-dark/60 mb-1">Mã khách hàng</p>
                            <p class="font-medium">{{ auth()->user()->UserCode }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-text-light/60 dark:text-text-dark/60 mb-1">Loại tài khoản</p>
                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                Khách hàng
                            </span>
                        </div>
                        <div>
                            <p class="text-sm text-text-light/60 dark:text-text-dark/60 mb-1">Ngày tạo tài khoản</p>
                            <p class="font-medium">{{ auth()->user()->created_at->format('d/m/Y') }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-text-light/60 dark:text-text-dark/60 mb-1">Lần đăng nhập cuối</p>
                            <p class="font-medium">{{ now()->format('d/m/Y H:i') }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@push('scripts')
<script>
// Avatar preview and upload handling
let originalAvatarSrc = '';

function previewAvatar(event) {
    const file = event.target.files[0];
    if (file) {
        // Validate file type
        const validTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
        if (!validTypes.includes(file.type)) {
            alert('Vui lòng chọn file ảnh hợp lệ (JPG, PNG, GIF)');
            event.target.value = '';
            return;
        }
        
        // Validate file size (2MB)
        if (file.size > 2 * 1024 * 1024) {
            alert('Kích thước file không được vượt quá 2MB');
            event.target.value = '';
            return;
        }
        
        // Save original and show preview
        const preview = document.getElementById('avatarPreview');
        originalAvatarSrc = preview.src;
        
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.src = e.target.result;
            document.getElementById('uploadBtn').style.display = 'inline-flex';
            document.getElementById('cancelBtn').style.display = 'inline-flex';
        };
        reader.readAsDataURL(file);
    }
}

function cancelAvatar() {
    const preview = document.getElementById('avatarPreview');
    const input = document.getElementById('avatarInput');
    
    preview.src = originalAvatarSrc;
    input.value = '';
    document.getElementById('uploadBtn').style.display = 'none';
    document.getElementById('cancelBtn').style.display = 'none';
}
</script>
@endpush
@endsection