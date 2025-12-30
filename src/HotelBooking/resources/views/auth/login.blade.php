@extends('layouts.client')

@section('title', 'KKT - Đăng nhập')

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
    <div class="w-full max-w-md">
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
                <h2 class="text-xl font-bold text-text-light dark:text-text-dark mb-2">Chào mừng trở lại!</h2>
                <p class="text-text-light/60 dark:text-text-dark/60">Đăng nhập để tiếp tục đặt phòng</p>
            </div>

            <!-- Error Messages -->
            @if ($errors->any())
            <div class="mb-6 p-4 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-lg">
                <div class="flex items-center">
                    <span class="material-symbols-outlined text-red-600 mr-2">error</span>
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

            <!-- Login Form -->
            <form action="{{ route('login') }}" method="POST" class="space-y-6">
                @csrf
                
                <!-- Redirect URL -->
                @if(request('redirect'))
                <input type="hidden" name="redirect" value="{{ request('redirect') }}">
                @endif

                <!-- Email Field -->
                <div>
                    <label for="email" class="block text-sm font-medium text-text-light dark:text-text-dark mb-2">
                        Email
                    </label>
                    <div class="relative">
                        <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-text-light/60 dark:text-text-dark/60">email</span>
                        <input 
                            id="email"
                            name="email" 
                            type="email" 
                            value="{{ old('email') }}"
                            class="w-full pl-10 pr-4 py-3 border border-neutral-light dark:border-neutral-dark rounded-lg bg-white/50 dark:bg-background-dark/50 text-text-light dark:text-text-dark placeholder:text-text-light/60 dark:placeholder:text-text-dark/60 focus:border-primary focus:ring-2 focus:ring-primary/20 transition-colors"
                            placeholder="Nhập email của bạn"
                            required
                        >
                    </div>
                </div>

                <!-- Password Field -->
                <div>
                    <label for="password" class="block text-sm font-medium text-text-light dark:text-text-dark mb-2">
                        Mật khẩu
                    </label>
                    <div class="relative">
                        <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-text-light/60 dark:text-text-dark/60">lock</span>
                        <input 
                            id="password"
                            name="password" 
                            type="password" 
                            class="w-full pl-10 pr-12 py-3 border border-neutral-light dark:border-neutral-dark rounded-lg bg-white/50 dark:bg-background-dark/50 text-text-light dark:text-text-dark placeholder:text-text-light/60 dark:placeholder:text-text-dark/60 focus:border-primary focus:ring-2 focus:ring-primary/20 transition-colors"
                            placeholder="Nhập mật khẩu"
                            required
                        >
                        <button type="button" onclick="togglePassword()" class="absolute right-3 top-1/2 -translate-y-1/2 text-text-light/60 dark:text-text-dark/60 hover:text-text-light dark:hover:text-text-dark">
                            <span id="passwordIcon" class="material-symbols-outlined">visibility_off</span>
                        </button>
                    </div>
                </div>

                <!-- Remember Me -->
                <div class="flex items-center justify-between">
                    <label class="flex items-center">
                        <input type="checkbox" name="remember" class="rounded border-neutral-light dark:border-neutral-dark text-primary focus:ring-primary focus:ring-offset-0">
                        <span class="ml-2 text-sm text-text-light dark:text-text-dark">Ghi nhớ đăng nhập</span>
                    </label>
                    <a href="#" class="text-sm text-primary hover:underline">Quên mật khẩu?</a>
                </div>

                <!-- Submit Button -->
                <button type="submit" class="w-full py-3 px-4 bg-primary text-white rounded-lg font-bold hover:opacity-90 transition-opacity">
                    <!-- <span class="material-symbols-outlined mr-2">login</span> -->
                    Đăng nhập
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

            <!-- Google Login -->
            <a href="{{ route('auth.google') }}" class="w-full flex items-center justify-center py-3 px-4 border border-neutral-light dark:border-neutral-dark rounded-lg hover:bg-neutral-light/50 dark:hover:bg-neutral-dark/50 transition-colors">
                <svg class="w-5 h-5 mr-3" viewBox="0 0 24 24">
                    <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                    <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                    <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/>
                    <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/>
                </svg>
                <span class="text-text-light dark:text-text-dark font-medium">Đăng nhập với Google</span>
            </a>

            <!-- Register Link -->
            <div class="mt-6 text-center">
                <p class="text-text-light/60 dark:text-text-dark/60">
                    Chưa có tài khoản? 
                    <a href="{{ route('register', request()->only('redirect')) }}" class="text-primary font-medium hover:underline">
                        Đăng ký ngay
                    </a>
                </p>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
function togglePassword() {
    const passwordInput = document.getElementById('password');
    const passwordIcon = document.getElementById('passwordIcon');
    
    if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
        passwordIcon.textContent = 'visibility';
    } else {
        passwordInput.type = 'password';
        passwordIcon.textContent = 'visibility_off';
    }
}

// Auto-focus email field
document.addEventListener('DOMContentLoaded', function() {
    document.getElementById('email').focus();
});
</script>
@endpush