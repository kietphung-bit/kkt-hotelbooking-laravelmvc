@extends('layouts.client')

@section('title', 'KKT - Đăng ký')

@push('styles')
<style>
.auth-background {
    background: linear-gradient(rgba(0, 123, 255, 0.1), rgba(255, 122, 89, 0.1));
    position: relative;
    overflow: hidden;
}

.auth-background::before {
    content: '';
    position: absolute;
    top: -40%;
    left: -40%;
    width: 320px;
    height: 320px;
    background: rgba(0, 123, 255, 0.2);
    border-radius: 50%;
    animation: spin 20s linear infinite;
    filter: blur(60px);
}

.auth-background::after {
    content: '';
    position: absolute;
    bottom: -40%;
    right: -40%;
    width: 320px;
    height: 320px;
    background: rgba(255, 122, 89, 0.2);
    border-radius: 50%;
    animation: spin 20s linear infinite reverse;
    filter: blur(60px);
}

@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

.auth-form {
    backdrop-filter: blur(16px);
    -webkit-backdrop-filter: blur(16px);
}
</style>
@endpush

@section('content')
<section class="auth-background min-h-screen flex items-center justify-center py-12 px-4">
    <div class="w-full max-w-lg">
        <!-- Auth Form Card -->
        <div class="auth-form bg-white/90 dark:bg-background-dark/90 rounded-2xl shadow-2xl border border-white/20 p-8">
            <!-- Logo and Title -->
            <div class="text-center mb-8">
                <div class="flex items-center justify-center gap-3 mb-4">
                    <div class="text-primary size-10">
                        <svg fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5a2.5 2.5 0 0 1 0-5 2.5 2.5 0 0 1 0 5z"></path>
                        </svg>
                    </div>
                    <h1 class="text-2xl font-bold">KKT</h1>
                </div>
                <h2 class="text-xl font-bold text-text-light dark:text-text-dark mb-2">Tạo tài khoản mới</h2>
                <p class="text-text-light/60 dark:text-text-dark/60">Đăng ký để bắt đầu đặt phòng khách sạn</p>
            </div>

            <!-- Error Messages -->
            @if ($errors->any())
            <div class="mb-6 p-4 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-lg">
                <div class="flex items-start">
                    <span class="material-symbols-outlined text-red-600 mr-2 flex-shrink-0">error</span>
                    <div>
                        @foreach ($errors->all() as $error)
                            <p class="text-red-600 dark:text-red-400 text-sm">{{ $error }}</p>
                        @endforeach
                    </div>
                </div>
            </div>
            @endif

            @if (session('success'))
            <div class="mb-6 p-4 bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 rounded-lg">
                <div class="flex items-center">
                    <span class="material-symbols-outlined text-green-600 mr-2">check_circle</span>
                    <p class="text-green-600 dark:text-green-400 text-sm">{{ session('success') }}</p>
                </div>
            </div>
            @endif

            <!-- Register Form -->
            <form action="{{ route('register') }}" method="POST" class="space-y-6">
                @csrf
                
                <!-- Redirect URL -->
                @if(request('redirect'))
                <input type="hidden" name="redirect" value="{{ request('redirect') }}">
                @endif

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <!-- Full Name -->
                    <div class="md:col-span-2">
                        <label for="fullname" class="block text-sm font-medium text-text-light dark:text-text-dark mb-2">
                            Họ và tên <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-text-light/60 dark:text-text-dark/60">person</span>
                            <input 
                                id="fullname"
                                name="fullname" 
                                type="text" 
                                value="{{ old('fullname') }}"
                                class="w-full pl-10 pr-4 py-3 border border-neutral-light dark:border-neutral-dark rounded-lg bg-white/50 dark:bg-background-dark/50 text-text-light dark:text-text-dark placeholder:text-text-light/60 dark:placeholder:text-text-dark/60 focus:border-primary focus:ring-2 focus:ring-primary/20 transition-colors"
                                placeholder="Nhập họ và tên của bạn"
                                required
                            >
                        </div>
                    </div>

                    <!-- Email -->
                    <div>
                        <label for="email" class="block text-sm font-medium text-text-light dark:text-text-dark mb-2">
                            Email <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-text-light/60 dark:text-text-dark/60">email</span>
                            <input 
                                id="email"
                                name="email" 
                                type="email" 
                                value="{{ old('email') }}"
                                class="w-full pl-10 pr-4 py-3 border border-neutral-light dark:border-neutral-dark rounded-lg bg-white/50 dark:bg-background-dark/50 text-text-light dark:text-text-dark placeholder:text-text-light/60 dark:placeholder:text-text-dark/60 focus:border-primary focus:ring-2 focus:ring-primary/20 transition-colors"
                                placeholder="email@example.com"
                                required
                            >
                        </div>
                    </div>

                    <!-- Phone -->
                    <div>
                        <label for="phone" class="block text-sm font-medium text-text-light dark:text-text-dark mb-2">
                            Số điện thoại <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-text-light/60 dark:text-text-dark/60">phone</span>
                            <input 
                                id="phone"
                                name="phone" 
                                type="tel" 
                                value="{{ old('phone') }}"
                                class="w-full pl-10 pr-4 py-3 border border-neutral-light dark:border-neutral-dark rounded-lg bg-white/50 dark:bg-background-dark/50 text-text-light dark:text-text-dark placeholder:text-text-light/60 dark:placeholder:text-text-dark/60 focus:border-primary focus:ring-2 focus:ring-primary/20 transition-colors"
                                placeholder="0901234567"
                                required
                            >
                        </div>
                    </div>

                    <!-- Password -->
                    <div>
                        <label for="password" class="block text-sm font-medium text-text-light dark:text-text-dark mb-2">
                            Mật khẩu <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-text-light/60 dark:text-text-dark/60">lock</span>
                            <input 
                                id="password"
                                name="password" 
                                type="password" 
                                class="w-full pl-10 pr-12 py-3 border border-neutral-light dark:border-neutral-dark rounded-lg bg-white/50 dark:bg-background-dark/50 text-text-light dark:text-text-dark placeholder:text-text-light/60 dark:placeholder:text-text-dark/60 focus:border-primary focus:ring-2 focus:ring-primary/20 transition-colors"
                                placeholder="Tối thiểu 8 ký tự"
                                required
                                minlength="8"
                            >
                            <button type="button" onclick="togglePassword('password', 'passwordIcon')" class="absolute right-3 top-1/2 -translate-y-1/2 text-text-light/60 dark:text-text-dark/60 hover:text-text-light dark:hover:text-text-dark">
                                <span id="passwordIcon" class="material-symbols-outlined">visibility_off</span>
                            </button>
                        </div>
                    </div>

                    <!-- Confirm Password -->
                    <div>
                        <label for="password_confirmation" class="block text-sm font-medium text-text-light dark:text-text-dark mb-2">
                            Xác nhận mật khẩu <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-text-light/60 dark:text-text-dark/60">lock</span>
                            <input 
                                id="password_confirmation"
                                name="password_confirmation" 
                                type="password" 
                                class="w-full pl-10 pr-12 py-3 border border-neutral-light dark:border-neutral-dark rounded-lg bg-white/50 dark:bg-background-dark/50 text-text-light dark:text-text-dark placeholder:text-text-light/60 dark:placeholder:text-text-dark/60 focus:border-primary focus:ring-2 focus:ring-primary/20 transition-colors"
                                placeholder="Nhập lại mật khẩu"
                                required
                                minlength="8"
                            >
                            <button type="button" onclick="togglePassword('password_confirmation', 'confirmPasswordIcon')" class="absolute right-3 top-1/2 -translate-y-1/2 text-text-light/60 dark:text-text-dark/60 hover:text-text-light dark:hover:text-text-dark">
                                <span id="confirmPasswordIcon" class="material-symbols-outlined">visibility_off</span>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Gender -->
                <div>
                    <label class="block text-sm font-medium text-text-light dark:text-text-dark mb-2">
                        Giới tính <span class="text-red-500">*</span>
                    </label>
                    <div class="grid grid-cols-3 gap-3">
                        <label class="flex items-center justify-center p-3 border border-neutral-light dark:border-neutral-dark rounded-lg cursor-pointer hover:bg-primary/10 transition-colors">
                            <input type="radio" name="gender" value="Nam" class="sr-only peer" {{ old('gender') == 'Nam' ? 'checked' : '' }} required>
                            <span class="flex items-center gap-2 text-sm peer-checked:text-primary peer-checked:font-medium">
                                <span class="material-symbols-outlined text-sm">male</span>
                                Nam
                            </span>
                        </label>
                        <label class="flex items-center justify-center p-3 border border-neutral-light dark:border-neutral-dark rounded-lg cursor-pointer hover:bg-primary/10 transition-colors">
                            <input type="radio" name="gender" value="Nữ" class="sr-only peer" {{ old('gender') == 'Nữ' ? 'checked' : '' }} required>
                            <span class="flex items-center gap-2 text-sm peer-checked:text-primary peer-checked:font-medium">
                                <span class="material-symbols-outlined text-sm">female</span>
                                Nữ
                            </span>
                        </label>
                        <label class="flex items-center justify-center p-3 border border-neutral-light dark:border-neutral-dark rounded-lg cursor-pointer hover:bg-primary/10 transition-colors">
                            <input type="radio" name="gender" value="Khác" class="sr-only peer" {{ old('gender') == 'Khác' ? 'checked' : '' }} required>
                            <span class="flex items-center gap-2 text-sm peer-checked:text-primary peer-checked:font-medium">
                                <span class="material-symbols-outlined text-sm">transgender</span>
                                Khác
                            </span>
                        </label>
                    </div>
                </div>

                <!-- Birth Date -->
                <div>
                    <label for="birth_date" class="block text-sm font-medium text-text-light dark:text-text-dark mb-2">
                        Ngày sinh
                    </label>
                    <div class="relative">
                        <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-text-light/60 dark:text-text-dark/60">calendar_month</span>
                        <input 
                            id="birth_date"
                            name="birth_date" 
                            type="date" 
                            value="{{ old('birth_date') }}"
                            class="w-full pl-10 pr-4 py-3 border border-neutral-light dark:border-neutral-dark rounded-lg bg-white/50 dark:bg-background-dark/50 text-text-light dark:text-text-dark placeholder:text-text-light/60 dark:placeholder:text-text-dark/60 focus:border-primary focus:ring-2 focus:ring-primary/20 transition-colors"
                        >
                    </div>
                </div>

                <!-- Address -->
                <div>
                    <label for="address" class="block text-sm font-medium text-text-light dark:text-text-dark mb-2">
                        Địa chỉ
                    </label>
                    <div class="relative">
                        <span class="material-symbols-outlined absolute left-3 top-3 text-text-light/60 dark:text-text-dark/60">location_on</span>
                        <textarea 
                            id="address"
                            name="address" 
                            rows="2"
                            class="w-full pl-10 pr-4 py-3 border border-neutral-light dark:border-neutral-dark rounded-lg bg-white/50 dark:bg-background-dark/50 text-text-light dark:text-text-dark placeholder:text-text-light/60 dark:placeholder:text-text-dark/60 focus:border-primary focus:ring-2 focus:ring-primary/20 transition-colors resize-none"
                            placeholder="Nhập địa chỉ của bạn (tuỳ chọn)"
                        >{{ old('address') }}</textarea>
                    </div>
                </div>

                <!-- Terms Agreement -->
                <div>
                    <label class="flex items-start gap-3">
                        <input type="checkbox" name="terms" class="mt-1 rounded border-neutral-light dark:border-neutral-dark text-primary focus:ring-primary focus:ring-offset-0" required>
                        <span class="text-sm text-text-light dark:text-text-dark">
                            Tôi đồng ý với 
                            <a href="#" class="text-primary hover:underline">Điều khoản dịch vụ</a> 
                            và 
                            <a href="#" class="text-primary hover:underline">Chính sách bảo mật</a> 
                            của KKT
                        </span>
                    </label>
                </div>

                <!-- Submit Button -->
                <button type="submit" class="w-full py-3 px-4 bg-primary text-white rounded-lg font-bold hover:opacity-90 transition-opacity">
                    <!-- <span class="material-symbols-outlined mr-2">person_add</span> -->
                    Đăng ký tài khoản
                </button>
            </form>

            <!-- Divider -->
            <div class="my-6">
                <div class="relative">
                    <div class="absolute inset-0 flex items-center">
                        <div class="w-full border-t border-neutral-light dark:border-neutral-dark"></div>
                    </div>
                    <div class="relative flex justify-center text-sm">
                        <span class="px-4 bg-white dark:bg-background-dark text-text-light/60 dark:text-text-dark/60">Hoặc</span>
                    </div>
                </div>
            </div>

            <!-- Google Register -->
            <a href="{{ route('auth.google') }}" class="w-full flex items-center justify-center py-3 px-4 border border-neutral-light dark:border-neutral-dark rounded-lg hover:bg-neutral-light/50 dark:hover:bg-neutral-dark/50 transition-colors">
                <svg class="w-5 h-5 mr-3" viewBox="0 0 24 24">
                    <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                    <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                    <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/>
                    <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/>
                </svg>
                <span class="text-text-light dark:text-text-dark font-medium">Đăng ký với Google</span>
            </a>

            <!-- Login Link -->
            <div class="mt-6 text-center">
                <p class="text-text-light/60 dark:text-text-dark/60">
                    Đã có tài khoản? 
                    <a href="{{ route('login', request()->only('redirect')) }}" class="text-primary font-medium hover:underline">
                        Đăng nhập ngay
                    </a>
                </p>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
function togglePassword(inputId, iconId) {
    const passwordInput = document.getElementById(inputId);
    const passwordIcon = document.getElementById(iconId);
    
    if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
        passwordIcon.textContent = 'visibility';
    } else {
        passwordInput.type = 'password';
        passwordIcon.textContent = 'visibility_off';
    }
}

// Validate password confirmation
document.addEventListener('DOMContentLoaded', function() {
    const password = document.getElementById('password');
    const confirmPassword = document.getElementById('password_confirmation');
    
    function validatePassword() {
        if (password.value !== confirmPassword.value) {
            confirmPassword.setCustomValidity('Mật khẩu xác nhận không khớp');
        } else {
            confirmPassword.setCustomValidity('');
        }
    }
    
    password.addEventListener('input', validatePassword);
    confirmPassword.addEventListener('input', validatePassword);
    
    // Set maximum birth date to 18 years ago
    const eighteenYearsAgo = new Date();
    eighteenYearsAgo.setFullYear(eighteenYearsAgo.getFullYear() - 18);
    document.getElementById('birth_date').max = eighteenYearsAgo.toISOString().split('T')[0];
    
    // Auto-focus fullname field
    document.getElementById('fullname').focus();
});
</script>
@endpush