@extends('layouts.client')

@section('title', 'KKT - Trang chủ')

@section('content')
<!-- Hero Section -->
<section class="relative flex min-h-[560px] w-full flex-col items-center justify-center bg-cover bg-center bg-no-repeat py-20" style='background-image: linear-gradient(rgba(0, 0, 0, 0.4), rgba(0, 0, 0, 0.6)), url("{{ asset('assets/client/images/background.jpg') }}");'>
    <div class="container mx-auto flex max-w-7xl flex-col items-center gap-6 px-4 text-center">
        <h1 class="text-4xl font-black leading-tight tracking-tighter text-white md:text-6xl">Tìm kiếm kỳ nghỉ hoàn hảo của bạn</h1>
        <p class="max-w-2xl text-lg font-normal text-white/90">Đặt phòng từ hàng ngàn khách sạn và điểm đến độc đáo trên toàn thế giới.</p>
    </div>
    
    <!-- Booking Form -->
    <div class="absolute -bottom-24 w-full px-4">
        <div class="mx-auto w-full max-w-5xl">
            <div class="flex flex-col items-stretch justify-start rounded-xl shadow-2xl bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700">
                <form action="{{ route('search') }}" method="GET" class="flex w-full flex-col items-stretch justify-center gap-1 p-4 md:flex-row md:p-6 lg:gap-4 lg:p-4">
                    <div class="flex flex-1 flex-col gap-2 md:flex-row md:gap-4">
                        <label class="flex flex-col flex-1">
                            <p class="text-base font-medium pb-2 text-text-light dark:text-text-dark">Nhận phòng</p>
                            <div class="relative">
                                <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-text-light/70 dark:text-text-dark/70">calendar_month</span>
                                <input name="checkin" class="form-input flex w-full min-w-0 flex-1 resize-none overflow-hidden rounded-lg border border-gray-300 dark:border-gray-600 bg-gray-50 dark:bg-gray-700 h-14 placeholder:text-text-light/70 dark:placeholder:text-text-dark/70 text-text-light dark:text-text-dark pl-10 pr-4 text-base font-normal leading-normal focus:border-primary focus:ring-2 focus:ring-primary/20" placeholder="Chọn ngày" type="date" required/>
                            </div>
                        </label>
                        <label class="flex flex-col flex-1">
                            <p class="text-base font-medium pb-2 text-text-light dark:text-text-dark">Trả phòng</p>
                            <div class="relative">
                                <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-text-light/70 dark:text-text-dark/70">calendar_month</span>
                                <input name="checkout" class="form-input flex w-full min-w-0 flex-1 resize-none overflow-hidden rounded-lg border border-gray-300 dark:border-gray-600 bg-gray-50 dark:bg-gray-700 h-14 placeholder:text-text-light/70 dark:placeholder:text-text-dark/70 text-text-light dark:text-text-dark pl-10 pr-4 text-base font-normal leading-normal focus:border-primary focus:ring-2 focus:ring-primary/20" placeholder="Chọn ngày" type="date" required/>
                            </div>
                        </label>
                    </div>
                    <div class="flex-1">
                        <label class="flex flex-col">
                            <p class="text-base font-medium pb-2 text-text-light dark:text-text-dark">Số lượng khách</p>
                            <div class="relative">
                                <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-text-light/70 dark:text-text-dark/70">group</span>
                                <input name="guests" class="form-input flex w-full min-w-0 flex-1 resize-none overflow-hidden rounded-lg border border-gray-300 dark:border-gray-600 bg-gray-50 dark:bg-gray-700 h-14 placeholder:text-text-light/70 dark:placeholder:text-text-dark/70 text-text-light dark:text-text-dark pl-10 pr-4 text-base font-normal leading-normal focus:border-primary focus:ring-2 focus:ring-primary/20" placeholder="2 người lớn, 0 trẻ em" type="number" min="1" value="2"/>
                            </div>
                        </label>
                    </div>
                    <div class="flex items-end">
                        <button type="submit" class="flex w-full min-w-[84px] cursor-pointer items-center justify-center overflow-hidden rounded-lg h-14 px-5 bg-primary text-white text-base font-bold transition-opacity hover:opacity-90">
                            <span class="material-symbols-outlined mr-2">search</span>
                            Tìm kiếm
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<!-- Room Listings Section -->
<section class="py-32 px-4">
    <div class="mx-auto max-w-7xl">
        <div class="text-center mb-16">
            <h2 class="text-3xl font-bold mb-4">{{ $pageTitle ?? 'Các loại phòng nổi bật' }}</h2>
            <p class="text-text-light/60 dark:text-text-dark/60">
                @if(isset($isSearchMode) && $isSearchMode)
                    Tìm thấy {{ $rooms->count() }} phòng phù hợp
                @else
                    Khám phá các loại phòng tại khách sạn của chúng tôi
                @endif
            </p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($rooms ?? [] as $room)
            <div class="destination-card overflow-hidden rounded-xl bg-white dark:bg-background-dark shadow-lg border border-neutral-light dark:border-neutral-dark hover:shadow-xl transition-shadow">
                @php
                    // Check if room has images and get first one
                    $firstImage = ($room->images && $room->images->count() > 0) ? $room->images->first() : null;
                @endphp
                <div class="h-48 bg-gray-200 dark:bg-gray-700 overflow-hidden">
                    @if($firstImage)
                        <img src="{{ asset($firstImage->ImageURL) }}" 
                             alt="{{ $room->roomType->RoomTypeName ?? 'Room' }}" 
                             class="w-full h-full object-cover hover:scale-110 transition-transform duration-300"
                             onerror="this.src='{{ asset('/images/rooms/default.jpg') }}'">
                    @else
                        <img src="{{ asset('/images/rooms/default.jpg') }}" 
                             alt="Default room image" 
                             class="w-full h-full object-cover hover:scale-110 transition-transform duration-300">
                    @endif
                </div>
                <div class="p-6">
                    @if(isset($isSearchMode) && $isSearchMode)
                        <!-- Search Mode: Show Room Code -->
                        <div class="flex items-start justify-between mb-2">
                            <h3 class="text-lg font-bold">{{ $room->RoomCode }}</h3>
                            <span class="px-2 py-1 bg-green-100 text-green-800 text-xs rounded-full">
                                {{ $room->RoomStatus }}
                            </span>
                        </div>
                        <p class="text-text-light/60 dark:text-text-dark/60 text-sm mb-2">
                            {{ $room->roomType->RoomTypeName ?? 'Phòng tiêu chuẩn' }}
                        </p>
                    @else
                        <!-- Default Mode: Show Room Type Name -->
                        <h3 class="text-xl font-bold mb-2">{{ $room->roomType->RoomTypeName ?? 'Phòng tiêu chuẩn' }}</h3>
                        <p class="text-text-light/60 dark:text-text-dark/60 text-sm mb-3">
                            Mã phòng mẫu: {{ $room->RoomCode }}
                        </p>
                    @endif
                    <div class="flex items-center gap-3 text-sm text-text-light/70 dark:text-text-dark/70 mb-4">
                        <span class="flex items-center gap-1">
                            <span class="material-symbols-outlined text-sm">group</span>
                            {{ $room->MaxCapacity }} khách
                        </span>
                        @if(isset($isSearchMode) && $isSearchMode)
                        <span class="flex items-center gap-1">
                            <span class="material-symbols-outlined text-sm">apartment</span>
                            Tầng {{ $room->FloorNum }}
                        </span>
                        @endif
                    </div>
                    <div class="flex items-center justify-between">
                        @if(isset($isSearchMode) && $isSearchMode)
                            <!-- Search Mode: Show actual room price -->
                            <span class="text-xl font-bold text-primary">
                                {{ number_format($room->CurrentPrice, 0, ',', '.') }}đ<span class="text-sm font-normal text-text-light/60 dark:text-text-dark/60">/đêm</span>
                            </span>
                        @else
                            <!-- Default Mode: Show base price from room type -->
                            <div>
                                <p class="text-sm text-text-light/60 dark:text-text-dark/60 mb-1">Giá từ</p>
                                <span class="text-xl font-bold text-primary">
                                    {{ number_format($room->roomType->BasePrice ?? $room->CurrentPrice, 0, ',', '.') }}đ<span class="text-sm font-normal text-text-light/60 dark:text-text-dark/60">/đêm</span>
                                </span>
                            </div>
                        @endif
                        <a href="{{ route('client.rooms.show', $room->RoomID) }}" 
                           class="px-4 py-2 bg-primary text-white rounded-lg text-sm font-medium hover:opacity-90 transition-opacity">
                            Xem chi tiết
                        </a>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-span-full text-center py-12">
                <span class="material-symbols-outlined text-6xl text-gray-400 mb-4">hotel</span>
                <p class="text-xl text-text-light/60 dark:text-text-dark/60">Không tìm thấy phòng nào</p>
                <p class="text-sm text-text-light/50 dark:text-text-dark/50 mt-2">Vui lòng thử lại với tiêu chí tìm kiếm khác</p>
            </div>
            @endforelse
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="py-20 bg-neutral-light/50 dark:bg-neutral-dark/20">
    <div class="mx-auto max-w-7xl px-4">
        <div class="text-center mb-16">
            <h2 class="text-3xl font-bold mb-4">Tại sao chọn KKT?</h2>
            <p class="text-text-light/60 dark:text-text-dark/60">Những lý do khiến bạn tin tưởng đặt phòng với chúng tôi</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="text-center">
                <div class="w-16 h-16 mx-auto mb-4 bg-primary/10 rounded-full flex items-center justify-center">
                    <span class="material-symbols-outlined text-primary text-2xl">verified_user</span>
                </div>
                <h3 class="text-lg font-bold mb-2">Đặt phòng an toàn</h3>
                <p class="text-text-light/60 dark:text-text-dark/60 text-sm">Hệ thống bảo mật cao, thông tin cá nhân được bảo vệ tuyệt đối</p>
            </div>
            <div class="text-center">
                <div class="w-16 h-16 mx-auto mb-4 bg-primary/10 rounded-full flex items-center justify-center">
                    <span class="material-symbols-outlined text-primary text-2xl">support_agent</span>
                </div>
                <h3 class="text-lg font-bold mb-2">Hỗ trợ 24/7</h3>
                <p class="text-text-light/60 dark:text-text-dark/60 text-sm">Đội ngũ tư vấn chuyên nghiệp luôn sẵn sàng hỗ trợ bạn</p>
            </div>
            <div class="text-center">
                <div class="w-16 h-16 mx-auto mb-4 bg-primary/10 rounded-full flex items-center justify-center">
                    <span class="material-symbols-outlined text-primary text-2xl">local_offer</span>
                </div>
                <h3 class="text-lg font-bold mb-2">Giá tốt nhất</h3>
                <p class="text-text-light/60 dark:text-text-dark/60 text-sm">Cam kết giá tốt nhất thị trường với nhiều ưu đãi hấp dẫn</p>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Set minimum date to today for check-in
    const checkinInput = document.querySelector('input[name="checkin"]');
    const checkoutInput = document.querySelector('input[name="checkout"]');
    
    const today = new Date().toISOString().split('T')[0];
    checkinInput.min = today;
    
    // Update checkout minimum date when checkin changes
    checkinInput.addEventListener('change', function() {
        const checkinDate = new Date(this.value);
        checkinDate.setDate(checkinDate.getDate() + 1);
        checkoutInput.min = checkinDate.toISOString().split('T')[0];
        
        // Clear checkout if it's before new minimum
        if (checkoutInput.value && new Date(checkoutInput.value) <= new Date(this.value)) {
            checkoutInput.value = '';
        }
    });
});
</script>
@endpush