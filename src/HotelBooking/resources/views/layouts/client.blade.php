<!DOCTYPE html>
<html class="light" lang="vi">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>@yield('title', 'KKT - Hệ thống quản lý đặt phòng khách sạn')</title>
    <link rel="icon" href="{{ asset('images/favicon.ico') }}"/>
    
    <!-- TailwindCSS -->
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com" rel="preconnect"/>
    <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,200..800;1,200..800&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet"/>
    
    <!-- Custom CSS -->
    <link href="{{ asset('assets/client/css/style.css') }}" rel="stylesheet"/>
    
    <!-- TailwindCSS Config -->
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "primary": "#007BFF",
                        "secondary": "#FF7A59",
                        "background-light": "#F8F9FA",
                        "background-dark": "#101922",
                        "text-light": "#343A40",
                        "text-dark": "#F8F9FA",
                        "neutral-light": "#E9ECEF",
                        "neutral-dark": "#343A40",
                    },
                    fontFamily: {
                        "display": ["Plus Jakarta Sans", "sans-serif"]
                    },
                    borderRadius: {"DEFAULT": "0.25rem", "lg": "0.5rem", "xl": "0.75rem", "full": "9999px"},
                },
            },
        }
    </script>
    
    @stack('styles')
</head>
<body class="font-display bg-background-light dark:bg-background-dark text-text-light dark:text-text-dark">
    <div class="relative flex min-h-screen w-full flex-col">
        <!-- Header -->
        <header class="sticky top-0 z-50 flex items-center justify-center border-b border-neutral-light dark:border-neutral-dark bg-white dark:bg-background-dark shadow-sm">
            <div class="flex w-full max-w-7xl items-center justify-between px-4 py-3 md:px-6">
                <div class="flex items-center gap-4">
                    <a href="{{ route('home') }}" class="flex items-center gap-4">
                        <div class="text-primary size-7">
                            <svg fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5a2.5 2.5 0 0 1 0-5 2.5 2.5 0 0 1 0 5z"></path>
                            </svg>
                        </div>
                        <h2 class="text-xl font-bold tracking-tighter">KKT</h2>
                    </a>
                </div>
                
                <!-- Navigation -->
                <nav class="hidden items-center gap-8 md:flex">
                    <a class="text-sm font-medium hover:text-primary dark:hover:text-primary {{ request()->routeIs('home') ? 'text-primary' : '' }}" href="{{ route('home') }}">Trang chủ</a>
                    <a class="text-sm font-medium hover:text-primary dark:hover:text-primary {{ request()->routeIs('search') ? 'text-primary' : '' }}" href="{{ route('search') }}">Tìm kiếm</a>
                    <a class="text-sm font-medium hover:text-primary dark:hover:text-primary {{ request()->routeIs('contact') ? 'text-primary' : '' }}" href="{{ route('contact') }}">Hỗ trợ</a>
                    <a class="text-sm font-medium hover:text-primary dark:hover:text-primary {{ request()->routeIs('about') ? 'text-primary' : '' }}" href="{{ route('about') }}">Về chúng tôi</a>
                </nav>
                
                <!-- Auth Section -->
                <div class="flex items-center gap-2">
                    @guest
                        <a href="{{ route('login') }}" class="flex min-w-[84px] cursor-pointer items-center justify-center overflow-hidden rounded-lg h-10 px-4 text-sm font-bold border border-neutral-light dark:border-neutral-dark hover:bg-neutral-light/50 dark:hover:bg-neutral-dark/50">
                            <span class="truncate">Đăng nhập</span>
                        </a>
                        <a href="{{ route('register') }}" class="flex min-w-[84px] cursor-pointer items-center justify-center overflow-hidden rounded-lg h-10 px-4 bg-primary text-white text-sm font-bold transition-opacity hover:opacity-90">
                            <span class="truncate">Đăng ký</span>
                        </a>
                    @else
                        <!-- Logged-in User Dropdown -->
                        <div class="relative">
                            <button class="flex items-center gap-2 min-w-[120px] cursor-pointer justify-center overflow-hidden rounded-lg h-10 px-4 text-sm font-medium border border-neutral-light dark:border-neutral-dark hover:bg-neutral-light/50 dark:hover:bg-neutral-dark/50" onclick="toggleUserDropdown()">
                                <img src="{{ asset(auth()->user()->AvatarURL ?? '/images/users/default.png') }}" 
                                     alt="Avatar" 
                                     class="w-6 h-6 rounded-full object-cover"
                                     onerror="this.src='{{ asset('/images/users/default.png') }}'">
                                <span class="truncate">{{ auth()->user()->UserName }}</span>
                                <span class="material-symbols-outlined text-sm">keyboard_arrow_down</span>
                            </button>
                            <div id="userDropdown" class="absolute right-0 top-12 hidden w-48 bg-white dark:bg-background-dark border border-neutral-light dark:border-neutral-dark rounded-lg shadow-lg z-50">
                                <a href="{{ route('client.profile') }}" class="block px-4 py-2 text-sm hover:bg-neutral-light dark:hover:bg-neutral-dark">Thông tin cá nhân</a>
                                <a href="{{ route('client.booking-history') }}" class="block px-4 py-2 text-sm hover:bg-neutral-light dark:hover:bg-neutral-dark">Lịch sử đặt phòng</a>
                                <hr class="border-neutral-light dark:border-neutral-dark">
                                <!-- <form action="{{ route('logout') }}" method="GET">
                                    @csrf
                                    <button type="submit" class="block w-full text-left px-4 py-2 text-sm hover:bg-neutral-light dark:hover:bg-neutral-dark text-red-600">Đăng xuất</button>
                                </form> -->
                                <a href="{{ route('logout') }}" class="block px-4 py-2 text-sm hover:bg-neutral-light dark:hover:bg-neutral-dark text-red-600">Đăng xuất</a>
                            </div>
                        </div>
                    @endguest
                </div>
            </div>
        </header>

        <!-- Main Content -->
        <main class="flex-1">
            @yield('content')
        </main>

        <!-- Footer -->
        <footer class="bg-background-light dark:bg-background-dark border-t border-neutral-light dark:border-neutral-dark">
            <div class="mx-auto max-w-7xl px-4 py-12 md:px-6">
                <div class="grid grid-cols-1 gap-8 md:grid-cols-4">
                    <div>
                        <h3 class="text-lg font-bold">KKT</h3>
                        <p class="mt-2 text-sm text-text-light/60 dark:text-text-dark/60">
                            Hệ thống quản lý đặt phòng khách sạn hàng đầu Việt Nam.
                        </p>
                    </div>
                    <div>
                        <h4 class="font-bold">Dịch vụ</h4>
                        <ul class="mt-4 space-y-2 text-sm">
                            <li><a class="hover:text-primary" href="{{ route('search') }}">Tìm kiếm phòng</a></li>
                            <li><a class="hover:text-primary" href="#">Đặt phòng</a></li>
                            <li><a class="hover:text-primary" href="#">Khuyến mãi</a></li>
                        </ul>
                    </div>
                    <div>
                        <h4 class="font-bold">Hỗ trợ</h4>
                        <ul class="mt-4 space-y-2 text-sm">
                            <li><a class="hover:text-primary" href="#">Liên hệ</a></li>
                            <li><a class="hover:text-primary" href="#">Câu hỏi thường gặp</a></li>
                            <li><a class="hover:text-primary" href="#">Trung tâm trợ giúp</a></li>
                        </ul>
                    </div>
                    <div>
                        <h4 class="font-bold">Pháp lý</h4>
                        <ul class="mt-4 space-y-2 text-sm">
                            <li><a class="hover:text-primary" href="#">Điều khoản dịch vụ</a></li>
                            <li><a class="hover:text-primary" href="#">Chính sách bảo mật</a></li>
                        </ul>
                    </div>
                </div>
                <div class="mt-12 border-t border-neutral-light pt-8 text-center text-sm text-text-light/60 dark:border-neutral-dark dark:text-text-dark/60">
                    <p>© 2025 KKT</p>
                </div>
            </div>
        </footer>
    </div>

    <!-- Scripts -->
    <script>
        function toggleUserDropdown() {
            const dropdown = document.getElementById('userDropdown');
            dropdown.classList.toggle('hidden');
        }

        // Close dropdown when clicking outside
        document.addEventListener('click', function(event) {
            const dropdown = document.getElementById('userDropdown');
            const button = event.target.closest('button');
            
            if (dropdown && !dropdown.contains(event.target) && !button) {
                dropdown.classList.add('hidden');
            }
        });
    </script>
    
    <script src="{{ asset('assets/client/js/script.js') }}"></script>
    @stack('scripts')
</body>
</html>