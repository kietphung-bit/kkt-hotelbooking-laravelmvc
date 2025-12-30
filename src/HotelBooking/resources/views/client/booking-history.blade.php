@extends('layouts.client')

@section('title', 'KKT - Lịch sử đặt phòng')

@section('content')
<section class="py-8">
    <div class="mx-auto max-w-6xl px-4">
        <!-- Page Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-text-light dark:text-text-dark mb-2">Lịch sử đặt phòng</h1>
            <p class="text-text-light/60 dark:text-text-dark/60">Xem và quản lý các đặt phòng của bạn</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
            <!-- Profile Navigation -->
            <div class="lg:col-span-1">
                <div class="bg-white dark:bg-background-dark rounded-lg p-6 shadow-lg border border-neutral-light dark:border-neutral-dark">
                    <div class="text-center mb-6">
                        <div class="w-20 h-20 mx-auto mb-4 bg-primary/10 rounded-full flex items-center justify-center">
                            <span class="material-symbols-outlined text-primary text-3xl">account_circle</span>
                        </div>
                        <h3 class="text-lg font-bold">{{ auth()->user()->UserName }}</h3>
                        <p class="text-sm text-text-light/60 dark:text-text-dark/60">{{ auth()->user()->UserCode }}</p>
                    </div>
                    
                    <nav class="space-y-2">
                        <a href="{{ route('client.profile') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-neutral-light/50 dark:hover:bg-neutral-dark/50 transition-colors">
                            <span class="material-symbols-outlined">person</span>
                            Thông tin cá nhân
                        </a>
                        <a href="{{ route('client.booking-history') }}" class="flex items-center gap-3 px-4 py-3 rounded-lg bg-primary/10 text-primary font-medium">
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

            <!-- Booking History -->
            <div class="lg:col-span-3">
                <!-- Filter and Search -->
                <div class="bg-white dark:bg-background-dark rounded-lg p-6 shadow-lg border border-neutral-light dark:border-neutral-dark mb-6">
                    <form action="{{ route('client.booking-history') }}" method="GET" class="flex flex-col md:flex-row gap-4">
                        <div class="flex-1">
                            <label class="block text-sm font-medium mb-2">Tìm kiếm</label>
                            <div class="relative">
                                <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-gray-400">search</span>
                                <input 
                                    name="search" 
                                    value="{{ request('search') }}"
                                    class="w-full pl-10 pr-4 py-2 border border-neutral-light dark:border-neutral-dark rounded-lg focus:border-primary focus:ring-2 focus:ring-primary/20" 
                                    placeholder="Tìm theo mã đặt phòng hoặc mã phòng..."
                                >
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-2">Trạng thái</label>
                            <select name="status" class="w-full px-3 py-2 border border-neutral-light dark:border-neutral-dark rounded-lg focus:border-primary focus:ring-2 focus:ring-primary/20">
                                <option value="">Tất cả</option>
                                <option value="Đã đặt" {{ request('status') == 'Đã đặt' ? 'selected' : '' }}>Đã đặt</option>
                                <option value="Đã thanh toán" {{ request('status') == 'Đã thanh toán' ? 'selected' : '' }}>Đã thanh toán</option>
                            </select>
                        </div>
                        <div class="flex items-end">
                            <button type="submit" class="px-6 py-2 bg-primary text-white rounded-lg font-medium hover:opacity-90 transition-opacity">
                                <span class="material-symbols-outlined mr-2">search</span>
                                Tìm kiếm
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Bookings List -->
                @if(isset($bookings) && $bookings->count() > 0)
                <div class="space-y-6">
                    @foreach($bookings as $booking)
                    <div class="bg-white dark:bg-background-dark rounded-lg shadow-lg border border-neutral-light dark:border-neutral-dark overflow-hidden">
                        <!-- Booking Header -->
                        <div class="p-6 border-b border-neutral-light dark:border-neutral-dark">
                            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                                <div>
                                    <h3 class="text-lg font-bold mb-1">{{ $booking->BookingCode }}</h3>
                                    <p class="text-sm text-text-light/60 dark:text-text-dark/60">
                                        Đặt ngày: {{ $booking->BookingDate->format('d/m/Y H:i') }}
                                    </p>
                                </div>
                                <div class="flex items-center gap-3">
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium
                                        {{ $booking->BookingStatus === 'Đã thanh toán' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                                        {{ $booking->BookingStatus }}
                                    </span>
                                    <p class="text-lg font-bold text-primary">
                                        {{ number_format($booking->TotalPrice, 0, ',', '.') }}đ
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Booking Details -->
                        <div class="p-6">
                            @foreach($booking->bookingDetails ?? [] as $detail)
                            <div class="flex flex-col md:flex-row gap-6 {{ !$loop->last ? 'border-b border-neutral-light dark:border-neutral-dark pb-6 mb-6' : '' }}">
                                <!-- Room Image -->
                                <div class="md:w-1/4">
                                    <div class="aspect-video bg-gray-200 dark:bg-gray-700 rounded-lg flex items-center justify-center">
                                        <span class="text-gray-500 text-sm">Phòng {{ $detail->room->RoomCode ?? '' }}</span>
                                    </div>
                                </div>

                                <!-- Room Info -->
                                <div class="md:w-2/4">
                                    <h4 class="font-bold mb-2">{{ $detail->room->RoomCode ?? 'Phòng khách sạn' }}</h4>
                                    <p class="text-text-light/60 dark:text-text-dark/60 mb-2">
                                        {{ $detail->room->roomType->RoomTypeName ?? 'Phòng tiêu chuẩn' }}
                                    </p>
                                    <div class="flex flex-wrap items-center gap-4 text-sm text-text-light/60 dark:text-text-dark/60">
                                        <span><span class="material-symbols-outlined text-xs mr-1">group</span>{{ $detail->CustomerNumber }} khách</span>
                                        <span><span class="material-symbols-outlined text-xs mr-1">apartment</span>Tầng {{ $detail->room->FloorNum ?? 1 }}</span>
                                    </div>
                                </div>

                                <!-- Check-in/Check-out Info -->
                                <div class="md:w-1/4">
                                    <div class="space-y-2">
                                        <div>
                                            <p class="text-sm text-text-light/60 dark:text-text-dark/60">Nhận phòng</p>
                                            <p class="font-medium">{{ $detail->CheckinDate->format('d/m/Y') }}</p>
                                        </div>
                                        <div>
                                            <p class="text-sm text-text-light/60 dark:text-text-dark/60">Trả phòng</p>
                                            <p class="font-medium">{{ $detail->CheckoutDate->format('d/m/Y') }}</p>
                                        </div>
                                        <div>
                                            <p class="text-sm text-text-light/60 dark:text-text-dark/60">Số đêm</p>
                                            <p class="font-medium">{{ $detail->CheckinDate->diffInDays($detail->CheckoutDate) }} đêm</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>

                        <!-- Booking Actions -->
                        <div class="p-6 bg-gray-50 dark:bg-gray-800 border-t border-neutral-light dark:border-neutral-dark">
                            <div class="flex flex-col md:flex-row items-center justify-between gap-4">
                                <div class="text-sm">
                                    <p class="text-text-light/60 dark:text-text-dark/60 mb-1">Phương thức thanh toán:</p>
                                    <p class="font-medium">{{ $booking->PaymentMethod ?? 'Tại quầy' }}</p>
                                </div>
                                
                                <div class="flex items-center gap-3">
                                    <a href="{{ route('client.bookings.show', $booking->BookingID) }}" class="px-4 py-2 border border-primary text-primary rounded-lg font-medium hover:bg-primary/10 transition-colors">
                                        <span class="material-symbols-outlined mr-2">visibility</span>
                                        Xem chi tiết
                                    </a>
                                    
                                    @if($booking->BookingStatus === 'Đã đặt')
                                    <form action="{{ route('client.bookings.cancel', $booking->BookingID) }}" method="POST" style="display: inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" onclick="return confirm('Bạn có chắc muốn hủy đặt phòng này?')" class="px-4 py-2 bg-red-600 text-white rounded-lg font-medium hover:opacity-90 transition-opacity">
                                            <span class="material-symbols-outlined mr-2">cancel</span>
                                            Hủy đặt phòng
                                        </button>
                                    </form>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>

                <!-- Pagination -->
                @if(method_exists($bookings, 'links'))
                <div class="mt-8">
                    {{ $bookings->appends(request()->query())->links() }}
                </div>
                @endif

                @else
                <!-- No Bookings -->
                <div class="bg-white dark:bg-background-dark rounded-lg shadow-lg border border-neutral-light dark:border-neutral-dark">
                    <div class="text-center py-12">
                        @if(request()->hasAny(['search', 'status']))
                        <!-- No Search Results -->
                        <span class="material-symbols-outlined text-6xl text-gray-400 mb-4">search_off</span>
                        <h3 class="text-xl font-bold mb-2">Không tìm thấy đặt phòng nào</h3>
                        <p class="text-text-light/60 dark:text-text-dark/60 mb-6">
                            Thử thay đổi bộ lọc tìm kiếm
                        </p>
                        <a href="{{ route('client.booking-history') }}" class="inline-flex items-center px-6 py-3 bg-primary text-white rounded-lg font-medium hover:opacity-90">
                            <span class="material-symbols-outlined mr-2">refresh</span>
                            Xem tất cả
                        </a>
                        @else
                        <!-- No Bookings at all -->
                        <span class="material-symbols-outlined text-6xl text-gray-400 mb-4">event_busy</span>
                        <h3 class="text-xl font-bold mb-2">Chưa có đặt phòng nào</h3>
                        <p class="text-text-light/60 dark:text-text-dark/60 mb-6">
                            Bắt đầu khám phá và đặt phòng khách sạn ngay!
                        </p>
                        <a href="{{ route('search') }}" class="inline-flex items-center px-6 py-3 bg-primary text-white rounded-lg font-medium hover:opacity-90">
                            <span class="material-symbols-outlined mr-2">search</span>
                            Tìm kiếm phòng
                        </a>
                        @endif
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</section>
@endsection