<!DOCTYPE html>
<html class="light" lang="vi">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title', 'Dashboard Quản Lý Khách Sạn')</title>
  <link rel="icon" href="{{ asset('images/favicon.ico') }}" type="image/x-icon">
  
  <!-- TailwindCSS -->
  <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
  
  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@200..800&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet">
  
  <!-- Chart.js -->
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  
  <!-- DataTables CSS -->
  <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">
  <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.dataTables.min.css">
  
  <style>
    .material-symbols-outlined {
      font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
    }
  </style>
  
  <script id="tailwind-config">
    tailwind.config = {
      darkMode: "class",
      theme: {
        extend: {
          colors: {
            "primary": "#137fec",
            "background-light": "#f6f7f8",
            "background-dark": "#101922",
          },
          fontFamily: {
            "display": ["Manrope", "sans-serif"]
          },
          borderRadius: {
            "DEFAULT": "0.25rem",
            "lg": "0.5rem",
            "xl": "0.75rem",
            "full": "9999px"
          },
        },
      },
    }
  </script>
  
  @stack('styles')
</head>
<body class="font-display bg-background-light dark:bg-background-dark text-[#111418] dark:text-gray-200">
  <div class="relative flex h-auto min-h-screen w-full flex-col group/design-root overflow-x-hidden">
    <div class="flex h-full min-h-screen">
      
      <!-- Sidebar -->
      <aside class="w-64 flex-shrink-0 bg-white/30 dark:bg-gray-900/30 backdrop-blur-xl border-r border-white/20 dark:border-white/10 p-4 flex flex-col shadow-[0_8px_32px_0_rgba(31,38,135,0.37)]" style="background: linear-gradient(135deg, rgba(255, 255, 255, 0.1), rgba(255, 255, 255, 0.05)); backdrop-filter: blur(20px); -webkit-backdrop-filter: blur(20px); border: 1px solid rgba(255, 255, 255, 0.18);">
        <div class="flex flex-col gap-4 flex-1">
          <!-- Logo & Branding -->
          <div class="flex gap-3 items-center px-2">
            <div class="bg-center bg-no-repeat aspect-square bg-cover rounded-full size-10" style='background-image: url("{{ asset('images/logo.png') }}");'></div>
            <div class="flex flex-col">
              <h1 class="text-[#111418] dark:text-white text-base font-bold leading-normal">HotelBooking</h1>
              <p class="text-[#617589] dark:text-gray-400 text-sm font-normal leading-normal">Quản lý đặt phòng</p>
            </div>
          </div>
          
          <!-- Navigation -->
          <nav class="flex flex-col gap-2">
            <a class="flex items-center gap-3 px-3 py-2 rounded-lg {{ request()->routeIs('admin.dashboard') ? 'bg-primary/10 dark:bg-primary/20' : 'hover:bg-primary/10 dark:hover:bg-primary/20' }} transition-colors" href="{{ route('admin.dashboard') }}">
              <span class="material-symbols-outlined {{ request()->routeIs('admin.dashboard') ? 'text-primary' : 'text-[#111418] dark:text-gray-300' }}" style="{{ request()->routeIs('admin.dashboard') ? "font-variation-settings: 'FILL' 1;" : '' }}">dashboard</span>
              <p class="{{ request()->routeIs('admin.dashboard') ? 'text-primary font-bold' : 'text-[#111418] dark:text-gray-200 font-medium' }} text-sm leading-normal">Bảng điều khiển</p>
            </a>
            
            <a class="flex items-center gap-3 px-3 py-2 rounded-lg {{ request()->routeIs('admin.users*') ? 'bg-primary/10 dark:bg-primary/20' : 'hover:bg-primary/10 dark:hover:bg-primary/20' }} transition-colors" href="{{ route('admin.users.index') }}">
              <span class="material-symbols-outlined {{ request()->routeIs('admin.users*') ? 'text-primary' : 'text-[#111418] dark:text-gray-300' }}" style="{{ request()->routeIs('admin.users*') ? "font-variation-settings: 'FILL' 1;" : '' }}">group</span>
              <p class="{{ request()->routeIs('admin.users*') ? 'text-primary font-bold' : 'text-[#111418] dark:text-gray-200 font-medium' }} text-sm leading-normal">Quản lý người dùng</p>
            </a>
            
            <a class="flex items-center gap-3 px-3 py-2 rounded-lg {{ request()->routeIs('admin.room_types*') ? 'bg-primary/10 dark:bg-primary/20' : 'hover:bg-primary/10 dark:hover:bg-primary/20' }} transition-colors" href="{{ route('admin.room_types.index') }}">
              <span class="material-symbols-outlined {{ request()->routeIs('admin.room_types*') ? 'text-primary' : 'text-[#111418] dark:text-gray-300' }}" style="{{ request()->routeIs('admin.room_types*') ? "font-variation-settings: 'FILL' 1;" : '' }}">category</span>
              <p class="{{ request()->routeIs('admin.room_types*') ? 'text-primary font-bold' : 'text-[#111418] dark:text-gray-200 font-medium' }} text-sm leading-normal">Quản lý loại phòng</p>
            </a>
            
            <a class="flex items-center gap-3 px-3 py-2 rounded-lg {{ request()->routeIs('admin.rooms*') ? 'bg-primary/10 dark:bg-primary/20' : 'hover:bg-primary/10 dark:hover:bg-primary/20' }} transition-colors" href="{{ route('admin.rooms.index') }}">
              <span class="material-symbols-outlined {{ request()->routeIs('admin.rooms*') ? 'text-primary' : 'text-[#111418] dark:text-gray-300' }}" style="{{ request()->routeIs('admin.rooms*') ? "font-variation-settings: 'FILL' 1;" : '' }}">bed</span>
              <p class="{{ request()->routeIs('admin.rooms*') ? 'text-primary font-bold' : 'text-[#111418] dark:text-gray-200 font-medium' }} text-sm leading-normal">Quản lý phòng</p>
            </a>
            
            <a class="flex items-center gap-3 px-3 py-2 rounded-lg {{ request()->routeIs('admin.bookings*') ? 'bg-primary/10 dark:bg-primary/20' : 'hover:bg-primary/10 dark:hover:bg-primary/20' }} transition-colors" href="{{ route('admin.bookings.index') }}">
              <span class="material-symbols-outlined {{ request()->routeIs('admin.bookings*') ? 'text-primary' : 'text-[#111418] dark:text-gray-300' }}" style="{{ request()->routeIs('admin.bookings*') ? "font-variation-settings: 'FILL' 1;" : '' }}">calendar_month</span>
              <p class="{{ request()->routeIs('admin.bookings*') ? 'text-primary font-bold' : 'text-[#111418] dark:text-gray-200 font-medium' }} text-sm leading-normal">Quản lý đặt phòng</p>
            </a>
          </nav>
          
          <div class="border-t border-gray-200 dark:border-gray-700 my-4"></div>
          
          <!-- User Info & Logout -->
          <div class="px-3 py-2 bg-gray-50 dark:bg-white/5 rounded-lg">
            <p class="text-xs text-[#617589] dark:text-gray-400 mb-1">Đăng nhập với</p>
            <p class="text-sm font-semibold text-[#111418] dark:text-white truncate">{{ Auth::user()->UserName }}</p>
          </div>
          
          <a href="{{ route('logout') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-red-50 dark:hover:bg-red-900/20 transition-colors">
            <span class="material-symbols-outlined text-red-600 dark:text-red-400">logout</span>
            <p class="text-red-600 dark:text-red-400 text-sm font-medium leading-normal">Đăng xuất</p>
          </a>
        </div>
      </aside>
      
      <!-- Main Content -->
      <main class="flex-1 p-6 lg:p-8 overflow-auto">
        <div class="layout-content-container flex flex-col flex-1 gap-6">
          
          <!-- Page Header -->
          @hasSection('page-title')
          <div class="flex flex-col gap-2">
            <p class="text-[#111418] dark:text-white text-4xl font-black leading-tight tracking-[-0.033em]">@yield('page-title')</p>
            @hasSection('page-description')
            <p class="text-[#617589] dark:text-gray-400 text-base font-normal leading-normal">@yield('page-description')</p>
            @endif
          </div>
          @endif
          
          <!-- Flash Messages -->
          @if(session('success'))
          <div class="bg-green-100 dark:bg-green-900/30 border-l-4 border-green-500 text-green-700 dark:text-green-300 p-4 rounded-lg" role="alert">
            <div class="flex items-center gap-2">
              <span class="material-symbols-outlined">check_circle</span>
              <p class="font-medium">{{ session('success') }}</p>
            </div>
          </div>
          @endif
          
          @if(session('error') || $errors->any())
          <div class="bg-red-100 dark:bg-red-900/30 border-l-4 border-red-500 text-red-700 dark:text-red-300 p-4 rounded-lg" role="alert">
            <div class="flex items-center gap-2">
              <span class="material-symbols-outlined">error</span>
              <div>
                @if(session('error'))
                <p class="font-medium">{{ session('error') }}</p>
                @endif
                @if($errors->any())
                <ul class="mt-2 list-disc list-inside text-sm">
                  @foreach($errors->all() as $error)
                  <li>{{ $error }}</li>
                  @endforeach
                </ul>
                @endif
              </div>
            </div>
          </div>
          @endif
          
          <!-- Main Content Area -->
          @yield('content')
          
        </div>
      </main>
      
    </div>
  </div>
  
  <!-- jQuery (Required for DataTables) -->
  <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
  
  <!-- DataTables Core -->
  <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
  
  <!-- DataTables Buttons -->
  <script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
  <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>
  <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.print.min.js"></script>
  
  <!-- JSZip (for Excel export) -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
  
  <!-- PDFMake (for PDF export) -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
  
  @stack('scripts')
</body>
</html>