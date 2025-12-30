@extends('layouts.client')

@section('title', 'Về Chúng Tôi - KKT')

@section('content')
<!-- Hero Section -->
<section class="relative bg-gradient-to-br from-blue-900 to-indigo-900 text-white">
    <div class="absolute inset-0 bg-navy-dark/50"></div>
    <div class="relative w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex min-h-[400px] flex-col gap-6 items-center justify-center text-center py-16">
            <div class="max-w-3xl">
                <h1 class="text-4xl font-black leading-tight tracking-tight sm:text-6xl">
                    Về Chúng Tôi
                </h1>
                <h2 class="mt-4 text-lg font-normal leading-normal sm:text-xl">
                    Kiến tạo những kỳ nghỉ đáng nhớ.
                </h2>
            </div>
        </div>
    </div>
</section>

<div class="w-full max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-16 sm:py-24">
    <!-- Mission & Vision Section -->
    <section class="flex flex-col gap-10">
        <div class="flex flex-col gap-4 text-center">
            <h2 class="text-navy-dark dark:text-white text-3xl font-bold leading-tight tracking-tight sm:text-4xl">
                Sứ mệnh & Tầm nhìn
            </h2>
            <p class="text-gray-600 dark:text-gray-400 text-base font-normal leading-normal max-w-3xl mx-auto">
                Chúng tôi cam kết mang đến những trải nghiệm lưu trú vượt trội, kết hợp giữa sự sang trọng và lòng hiếu khách chân thành.
            </p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Mission Card -->
            <div class="flex flex-col gap-3 rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800/20 p-6 text-center items-center">
                <div class="text-primary text-5xl">
                    <span class="material-symbols-outlined text-5xl">target</span>
                </div>
                <div class="flex flex-col gap-1">
                    <h3 class="text-navy-dark dark:text-white text-lg font-bold leading-tight">Sứ mệnh của chúng tôi</h3>
                    <p class="text-gray-600 dark:text-gray-400 text-sm font-normal leading-normal">
                        Mang đến dịch vụ hoàn hảo và không gian nghỉ dưỡng đẳng cấp, tạo ra những kỷ niệm khó phai cho mỗi khách hàng.
                    </p>
                </div>
            </div>
            
            <!-- Vision Card -->
            <div class="flex flex-col gap-3 rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800/20 p-6 text-center items-center">
                <div class="text-primary text-5xl">
                    <span class="material-symbols-outlined text-5xl">visibility</span>
                </div>
                <div class="flex flex-col gap-1">
                    <h3 class="text-navy-dark dark:text-white text-lg font-bold leading-tight">Tầm nhìn của chúng tôi</h3>
                    <p class="text-gray-600 dark:text-gray-400 text-sm font-normal leading-normal">
                        Trở thành biểu tượng hàng đầu trong ngành khách sạn, được biết đến với chất lượng dịch vụ và sự đổi mới không ngừng.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Timeline Section -->
    <section class="mt-16 sm:mt-24">
        <h2 class="text-navy-dark dark:text-white text-3xl font-bold leading-tight tracking-tight sm:text-4xl text-center">
            Hành trình phát triển
        </h2>
        <div class="mt-12 grid grid-cols-[auto_1fr] gap-x-4 sm:gap-x-8 max-w-2xl mx-auto">
            <!-- Timeline Item 1 -->
            <div class="flex flex-col items-center gap-1">
                <div class="text-primary bg-primary/20 rounded-full p-2">
                    <span class="material-symbols-outlined text-2xl">flag</span>
                </div>
                <div class="w-px bg-gray-300 dark:bg-gray-600 grow"></div>
            </div>
            <div class="flex flex-1 flex-col pb-10">
                <p class="text-gray-500 dark:text-gray-400 text-sm font-normal leading-normal">2010</p>
                <p class="text-navy-dark dark:text-white text-lg font-medium leading-normal">Thành lập</p>
            </div>
            
            <!-- Timeline Item 2 -->
            <div class="flex flex-col items-center gap-1">
                <div class="text-primary bg-primary/20 rounded-full p-2">
                    <span class="material-symbols-outlined text-2xl">store</span>
                </div>
                <div class="w-px bg-gray-300 dark:bg-gray-600 grow"></div>
            </div>
            <div class="flex flex-1 flex-col pb-10">
                <p class="text-gray-500 dark:text-gray-400 text-sm font-normal leading-normal">2015</p>
                <p class="text-navy-dark dark:text-white text-lg font-medium leading-normal">Mở rộng chi nhánh đầu tiên</p>
            </div>
            
            <!-- Timeline Item 3 -->
            <div class="flex flex-col items-center gap-1">
                <div class="text-primary bg-primary/20 rounded-full p-2">
                    <span class="material-symbols-outlined text-2xl">emoji_events</span>
                </div>
                <div class="w-px bg-gray-300 dark:bg-gray-600 grow"></div>
            </div>
            <div class="flex flex-1 flex-col pb-10">
                <p class="text-gray-500 dark:text-gray-400 text-sm font-normal leading-normal">2019</p>
                <p class="text-navy-dark dark:text-white text-lg font-medium leading-normal">Đạt giải thưởng 'Khách sạn của năm'</p>
            </div>
            
            <!-- Timeline Item 4 -->
            <div class="flex flex-col items-center gap-1">
                <div class="text-primary bg-primary/20 rounded-full p-2">
                    <span class="material-symbols-outlined text-2xl">computer</span>
                </div>
            </div>
            <div class="flex flex-1 flex-col">
                <p class="text-gray-500 dark:text-gray-400 text-sm font-normal leading-normal">2023</p>
                <p class="text-navy-dark dark:text-white text-lg font-medium leading-normal">Ra mắt nền tảng đặt phòng trực tuyến</p>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="mt-16 sm:mt-24">
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-8 text-center">
            <div>
                <p class="text-4xl sm:text-5xl font-bold text-primary">10,000+</p>
                <p class="mt-2 text-gray-600 dark:text-gray-400">Khách hàng hài lòng</p>
            </div>
            <div>
                <p class="text-4xl sm:text-5xl font-bold text-primary">14</p>
                <p class="mt-2 text-gray-600 dark:text-gray-400">Năm kinh nghiệm</p>
            </div>
            <div>
                <p class="text-4xl sm:text-5xl font-bold text-primary">500+</p>
                <p class="mt-2 text-gray-600 dark:text-gray-400">Nhân viên tận tâm</p>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="mt-16 sm:mt-24 text-center">
        <div class="bg-white dark:bg-gray-800/20 rounded-xl p-8 sm:p-12 border border-gray-200 dark:border-gray-700">
            <h2 class="text-3xl font-bold text-navy-dark dark:text-white">Sẵn sàng cho một kỳ nghỉ đáng nhớ?</h2>
            <p class="mt-4 max-w-2xl mx-auto text-gray-600 dark:text-gray-400">
                Khám phá các phòng sang trọng và dịch vụ đẳng cấp của chúng tôi. Trải nghiệm của bạn đang chờ đợi.
            </p>
            <div class="mt-8">
                <a href="{{ route('search') }}" class="inline-flex items-center justify-center rounded-full h-12 px-8 bg-primary text-white text-base font-bold leading-normal tracking-[0.015em] hover:opacity-90 transition-opacity">
                    <span class="truncate">Đặt Phòng Ngay</span>
                </a>
            </div>
        </div>
    </section>
</div>
@endsection
