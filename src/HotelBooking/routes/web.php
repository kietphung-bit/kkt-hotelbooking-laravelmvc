<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\RoomController;
use App\Http\Controllers\Admin\RoomTypeController;
use App\Http\Controllers\Admin\BookingController;
use App\Http\Controllers\Client\HomeController;
use App\Http\Controllers\Client\BookingController as ClientBookingController;
use App\Http\Controllers\Client\ClientController;
use App\Http\Controllers\Employee\DashboardController as EmployeeDashboardController;
use App\Http\Controllers\Employee\BookingProcessingController;

// Áp dụng giới hạn tốc độ toàn cục (60 yêu cầu mỗi phút)
Route::middleware('throttle:global')->group(function () {

    // Đường dẫn client công khai
    Route::get('/', [HomeController::class, 'index'])->name('home');
    Route::get('/search', [HomeController::class, 'search'])->name('search');
    Route::get('/about', [HomeController::class, 'about'])->name('about');
    Route::get('/contact', [HomeController::class, 'contact'])->name('contact');

    // Đường dẫn khách vãng lai (đăng nhập/đăng ký) - Giới hạn tốc độ 5 lần mỗi phút
    Route::middleware(['guest', 'throttle:auth'])->group(function () {
        Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
        Route::post('/login', [AuthController::class, 'login']);
        Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
        Route::post('/register', [AuthController::class, 'register']);
    });

    // Đường dẫn Google OAuth
    Route::get('/auth/google', [AuthController::class, 'redirectToGoogle'])->name('auth.google');
    Route::get('/auth/google/callback', [AuthController::class, 'handleGoogleCallback'])->name('auth.google.callback');

    // Đường dẫn client (công khai và đã xác thực)
    Route::name('client.')->group(function () {
        // Đường dẫn client công khai
        Route::get('/rooms/{id}', [HomeController::class, 'showRoom'])->name('rooms.show');
        
        // Đường dẫn client đã xác thực
        Route::middleware('auth')->group(function () {
            // Đường dẫn hồ sơ (giữ nguyên ClientController hiện tại để quản lý hồ sơ)
            Route::get('/profile', [ClientController::class, 'profile'])->name('profile');
            Route::put('/profile', [ClientController::class, 'updateProfile'])->name('profile.update');
            Route::post('/profile/avatar', [ClientController::class, 'updateAvatar'])->name('profile.avatar.update');
            Route::post('/profile/avatar/reset', [ClientController::class, 'resetAvatar'])->name('profile.avatar.reset');
            Route::post('/change-password', [ClientController::class, 'changePassword'])->name('change-password');
            
            // Đường dẫn đặt phòng (BookingController mới cho client)
            Route::get('/booking-history', [ClientBookingController::class, 'history'])->name('booking-history');
            Route::get('/bookings/{id}', [ClientBookingController::class, 'show'])->name('bookings.show');
            Route::post('/rooms/{room}/book', [ClientBookingController::class, 'store'])->name('rooms.book');
            
            // Hành động nhạy cảm với giới hạn tốc độ nghiêm ngặt hơn (10 yêu cầu mỗi phút)
            Route::middleware('throttle:10,1')->group(function () {
                Route::put('/bookings/{id}/cancel', [ClientBookingController::class, 'cancel'])->name('bookings.cancel');
            });
        });
    });

    // Đường dẫn đã xác thực chung cho Admin và Employee
    Route::middleware('auth')->group(function () {
        Route::get('/dashboard', [AuthController::class, 'dashboard'])->name('dashboard');
        Route::get('/logout', [AuthController::class, 'logout'])->name('logout');
        Route::post('/change-password', [AuthController::class, 'changePassword'])->name('change.password');
        
        // Đường dẫn Admin
        Route::prefix('admin')->name('admin.')->middleware('admin')->group(function () {
            Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
            
            Route::resource('users', UserController::class);
            Route::patch('/users/{user}/reset-password', [UserController::class, 'resetPassword'])->name('users.reset-password');
            Route::post('/users/{user}/avatar/reset', [UserController::class, 'resetAvatar'])->name('users.avatar.reset');
            
            Route::resource('rooms', RoomController::class);
            Route::patch('/rooms/{room}/change-status', [RoomController::class, 'changeStatus'])->name('rooms.changeStatus');
            Route::resource('room_types', RoomTypeController::class);
            Route::resource('bookings', BookingController::class);
            Route::put('/bookings/{booking}/change-status', [BookingController::class, 'changeStatus'])->name('bookings.changeStatus');
            Route::delete('/bookings/{booking}/cancel', [BookingController::class, 'cancel'])->name('bookings.cancel');
        });
        
        // Đường dẫn Employee
        Route::prefix('employee')->name('employee.')->middleware('employee')->group(function () {
            Route::get('/dashboard', [EmployeeDashboardController::class, 'index'])->name('dashboard');
            Route::get('/booking-processing', [BookingProcessingController::class, 'index'])->name('booking-processing');
            Route::get('/booking-processing/{booking}', [BookingProcessingController::class, 'show'])->name('booking-processing.show');
            Route::post('/booking-processing/{booking}/checkin', [BookingProcessingController::class, 'checkin'])->name('booking-processing.checkin');
            Route::post('/booking-processing/{booking}/checkout', [BookingProcessingController::class, 'checkout'])->name('booking-processing.checkout');
        }); 
    });

}); // Kết thúc nhóm giới hạn tốc độ toàn cục
