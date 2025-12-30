@extends('layouts.client')

@section('title', 'KKT - Chi tiết phòng')

@section('content')
<!-- Room Detail Section -->
<section class="py-8">
    <div class="mx-auto max-w-7xl px-4">
        <!-- Breadcrumb -->
        <nav class="mb-8">
            <div class="flex items-center space-x-2 text-sm">
                <a href="{{ route('home') }}" class="text-primary hover:underline">Trang chủ</a>
                <span class="material-symbols-outlined text-gray-400">chevron_right</span>
                <a href="{{ route('search') }}" class="text-primary hover:underline">Tìm kiếm</a>
                <span class="material-symbols-outlined text-gray-400">chevron_right</span>
                <span class="text-gray-500">{{ $room->RoomCode ?? 'Chi tiết phòng' }}</span>
            </div>
        </nav>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Room Images and Info -->
            <div class="lg:col-span-2">
                <!-- Room Images Gallery -->
                <div class="mb-8">
                    @php
                        $images = $room->images ?? collect();
                        $mainImage = $images->first();
                    @endphp
                    <!-- Main Image -->
                    <div class="aspect-video bg-gray-200 dark:bg-gray-700 rounded-lg overflow-hidden mb-4">
                        @if($mainImage)
                            <img src="{{ asset($mainImage->ImageURL) }}" 
                                 alt="Room {{ $room->RoomCode }}" 
                                 id="mainRoomImage"
                                 class="w-full h-full object-cover cursor-pointer"
                                 onerror="this.src='{{ asset('/images/rooms/default.jpg') }}'">
                        @else
                            <div class="w-full h-full flex items-center justify-center">
                                <span class="text-gray-500 text-lg">Không có hình ảnh</span>
                            </div>
                        @endif
                    </div>
                    <!-- Thumbnail Grid -->
                    <div class="grid grid-cols-4 gap-2">
                        @forelse($images as $index => $image)
                        <div class="aspect-square bg-gray-200 dark:bg-gray-700 rounded-lg overflow-hidden cursor-pointer hover:opacity-80 border-2 {{ $loop->first ? 'border-primary' : 'border-transparent' }}" 
                             onclick="changeMainImage('{{ asset($image->ImageURL) }}', this)">
                            <img src="{{ asset($image->ImageURL) }}" 
                                 alt="Room image {{ $index + 1 }}" 
                                 class="w-full h-full object-cover"
                                 onerror="this.src='{{ asset('/images/rooms/default.jpg') }}'">
                        </div>
                        @empty
                        @for($i = 1; $i <= 4; $i++)
                        <div class="aspect-square bg-gray-200 dark:bg-gray-700 rounded-lg flex items-center justify-center">
                            <span class="text-gray-500 text-sm">{{ $i }}</span>
                        </div>
                        @endfor
                        @endforelse
                    </div>
                </div>

                <!-- Room Details -->
                <div class="bg-white dark:bg-background-dark rounded-lg p-6 shadow-lg border border-neutral-light dark:border-neutral-dark">
                    <div class="flex items-start justify-between mb-6">
                        <div>
                            <h1 class="text-3xl font-bold mb-2">{{ $room->RoomCode ?? 'Phòng khách sạn' }}</h1>
                            <p class="text-lg text-text-light/60 dark:text-text-dark/60 mb-4">{{ $room->roomType->RoomTypeName ?? 'Phòng tiêu chuẩn' }}</p>
                            
                            <!-- Room Status -->
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium
                                {{ ($room->RoomStatus ?? 'Sẵn sàng') === 'Sẵn sàng' ? 'bg-green-100 text-green-800' : 
                                   (($room->RoomStatus ?? '') === 'Đã cho thuê' ? 'bg-red-100 text-red-800' : 'bg-yellow-100 text-yellow-800') }}">
                                {{ $room->RoomStatus ?? 'Sẵn sàng' }}
                            </span>
                        </div>
                        <div class="text-right">
                            <p class="text-3xl font-bold text-primary">{{ number_format($room->CurrentPrice ?? 1200000, 0, ',', '.') }}đ</p>
                            <p class="text-text-light/60 dark:text-text-dark/60">/ đêm</p>
                        </div>
                    </div>

                    <!-- Room Features -->
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
                        <div class="flex items-center gap-2">
                            <span class="material-symbols-outlined text-primary">group</span>
                            <div>
                                <p class="font-medium">Sức chứa</p>
                                <p class="text-sm text-gray-500">{{ $room->MaxCapacity ?? 2 }} khách</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="material-symbols-outlined text-primary">apartment</span>
                            <div>
                                <p class="font-medium">Tầng</p>
                                <p class="text-sm text-gray-500">Tầng {{ $room->FloorNum ?? 1 }}</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="material-symbols-outlined text-primary">bed</span>
                            <div>
                                <p class="font-medium">Giường</p>
                                <p class="text-sm text-gray-500">{{ ($room->roomType->BaseCapacity ?? 2) <= 2 ? '1 giường đôi' : '2 giường đôi' }}</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="material-symbols-outlined text-primary">square_foot</span>
                            <div>
                                <p class="font-medium">Diện tích</p>
                                <p class="text-sm text-gray-500">25-30 m²</p>
                            </div>
                        </div>
                    </div>

                    <!-- Room Amenities -->
                    <div class="mb-8">
                        <h3 class="text-xl font-bold mb-4">Tiện nghi phòng</h3>
                        <div class="grid grid-cols-2 md:grid-cols-3 gap-3">
                            <div class="flex items-center gap-2">
                                <span class="material-symbols-outlined text-primary text-sm">wifi</span>
                                <span class="text-sm">WiFi miễn phí</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="material-symbols-outlined text-primary text-sm">ac_unit</span>
                                <span class="text-sm">Điều hòa</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="material-symbols-outlined text-primary text-sm">tv</span>
                                <span class="text-sm">TV LCD</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="material-symbols-outlined text-primary text-sm">local_laundry_service</span>
                                <span class="text-sm">Tủ quần áo</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="material-symbols-outlined text-primary text-sm">shower</span>
                                <span class="text-sm">Phòng tắm riêng</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="material-symbols-outlined text-primary text-sm">room_service</span>
                                <span class="text-sm">Dịch vụ phòng</span>
                            </div>
                        </div>
                    </div>

                    <!-- Room Description -->
                    <div>
                        <h3 class="text-xl font-bold mb-4">Mô tả phòng</h3>
                        <p class="text-text-light/80 dark:text-text-dark/80 leading-relaxed">
                            {{ $room->roomType->RoomTypeName ?? 'Phòng' }} rộng rãi và thoải mái với thiết kế hiện đại. 
                            Phòng được trang bị đầy đủ tiện nghi cao cấp, view đẹp và dịch vụ chăm sóc khách hàng tận tình. 
                            Đây là lựa chọn hoàn hảo cho kỳ nghỉ của bạn với không gian yên tĩnh và sang trọng.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Booking Form -->
            <div class="lg:col-span-1">
                <div class="bg-white dark:bg-background-dark rounded-lg p-6 shadow-lg border border-neutral-light dark:border-neutral-dark sticky top-24">
                    <h3 class="text-xl font-bold mb-6">Đặt phòng ngay</h3>
                    
                    @if(($room->RoomStatus ?? 'Sẵn sàng') === 'Sẵn sàng')
                    <form action="{{ route('client.rooms.book', $room->RoomID) }}" method="POST" id="bookingForm">
                        @csrf
                        <input type="hidden" name="room_id" value="{{ $room->RoomID ?? 1 }}">
                        
                        <!-- Check-in Date -->
                        <div class="mb-4">
                            <label class="block text-sm font-medium mb-2">Ngày nhận phòng</label>
                            <div class="relative">
                                <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-gray-400">calendar_month</span>
                                <input name="checkin_date" value="{{ request('checkin') }}" class="w-full pl-10 pr-4 py-3 border border-neutral-light dark:border-neutral-dark rounded-lg focus:border-primary focus:ring-2 focus:ring-primary/20" type="date" required>
                            </div>
                        </div>
                        
                        <!-- Check-out Date -->
                        <div class="mb-4">
                            <label class="block text-sm font-medium mb-2">Ngày trả phòng</label>
                            <div class="relative">
                                <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-gray-400">calendar_month</span>
                                <input name="checkout_date" value="{{ request('checkout') }}" class="w-full pl-10 pr-4 py-3 border border-neutral-light dark:border-neutral-dark rounded-lg focus:border-primary focus:ring-2 focus:ring-primary/20" type="date" required>
                            </div>
                        </div>
                        
                        <!-- Number of Guests -->
                        <div class="mb-4">
                            <label class="block text-sm font-medium mb-2">Số lượng khách</label>
                            <div class="relative">
                                <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-gray-400">group</span>
                                <input name="customer_number" value="{{ request('guests', 2) }}" class="w-full pl-10 pr-4 py-3 border border-neutral-light dark:border-neutral-dark rounded-lg focus:border-primary focus:ring-2 focus:ring-primary/20" type="number" min="1" max="{{ $room->MaxCapacity ?? 4 }}" required>
                            </div>
                            <p class="text-xs text-gray-500 mt-1">Tối đa {{ $room->MaxCapacity ?? 4 }} khách</p>
                        </div>

                        <!-- Payment Method -->
                        <div class="mb-6">
                            <label class="block text-sm font-medium mb-2">Phương thức thanh toán</label>
                            <div class="relative">
                                <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-gray-400">payment</span>
                                <select name="payment_method" class="w-full pl-10 pr-4 py-3 border border-neutral-light dark:border-neutral-dark rounded-lg focus:border-primary focus:ring-2 focus:ring-primary/20 appearance-none bg-white dark:bg-background-dark" required>
                                    <option value="Tại quầy" selected>Tại quầy</option>
                                    <option value="Thẻ ghi nợ" disabled>Thẻ ghi nợ (Bảo trì)</option>
                                    <option value="Thẻ tín dụng" disabled>Thẻ tín dụng (Bảo trì)</option>
                                    <option value="Ví điện tử" disabled>Ví điện tử (Bảo trì)</option>
                                </select>
                                <span class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 pointer-events-none">expand_more</span>
                            </div>
                            <p class="text-xs text-gray-500 mt-1">Hiện tại chỉ hỗ trợ thanh toán tại quầy</p>
                        </div>
                        
                        <!-- Booking Summary -->
                        <div class="mb-6 p-4 bg-gray-50 dark:bg-gray-800 rounded-lg">
                            <div class="flex justify-between items-center mb-2">
                                <span>Giá phòng/đêm:</span>
                                <span>{{ number_format($room->CurrentPrice ?? 1200000, 0, ',', '.') }}đ</span>
                            </div>
                            <div class="flex justify-between items-center mb-2">
                                <span>Số đêm:</span>
                                <span id="nightsCount">-</span>
                            </div>
                            <hr class="my-3 border-gray-300 dark:border-gray-600">
                            <div class="flex justify-between items-center font-bold text-lg">
                                <span>Tổng cộng:</span>
                                <span id="totalPrice">{{ number_format($room->CurrentPrice ?? 1200000, 0, ',', '.') }}đ</span>
                            </div>
                        </div>
                        
                        @auth
                        <!-- If user is logged in -->
                        <button type="submit" class="w-full py-3 bg-primary text-white rounded-lg font-bold hover:opacity-90 transition-opacity">
                            <span class="material-symbols-outlined mr-2">book_online</span>
                            Đặt phòng ngay
                        </button>
                        @else
                        <!-- If user is not logged in -->
                        <div class="space-y-3">
                            <a href="{{ route('login', ['redirect' => url()->current()]) }}" class="block w-full py-3 bg-primary text-white rounded-lg font-bold text-center hover:opacity-90 transition-opacity">
                                <span class="material-symbols-outlined mr-2">login</span>
                                Đăng nhập để đặt phòng
                            </a>
                            <a href="{{ route('register', ['redirect' => url()->current()]) }}" class="block w-full py-3 border border-primary text-primary rounded-lg font-medium text-center hover:bg-primary/10 transition-colors">
                                Đăng ký tài khoản mới
                            </a>
                        </div>
                        @endauth
                    </form>
                    @else
                    <!-- Room not available -->
                    <div class="text-center py-8">
                        <span class="material-symbols-outlined text-4xl text-red-500 mb-4">block</span>
                        <h4 class="font-bold mb-2">Phòng không khả dụng</h4>
                        <p class="text-sm text-gray-500 mb-4">Phòng hiện tại {{ $room->RoomStatus ?? 'không khả dụng' }}</p>
                        <a href="{{ route('search') }}" class="inline-flex items-center px-4 py-2 bg-primary text-white rounded-lg text-sm font-medium hover:opacity-90">
                            <span class="material-symbols-outlined mr-2">search</span>
                            Tìm phòng khác
                        </a>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Similar Rooms Section -->
<section class="py-12 bg-gray-50 dark:bg-gray-900">
    <div class="mx-auto max-w-7xl px-4">
        <h2 class="text-2xl font-bold mb-8">Phòng tương tự</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @for($i = 1; $i <= 3; $i++)
            <div class="bg-white dark:bg-background-dark rounded-lg shadow-lg border border-neutral-light dark:border-neutral-dark overflow-hidden">
                <div class="h-48 bg-gray-200 dark:bg-gray-700 flex items-center justify-center">
                    <span class="text-gray-500">Phòng {{ $i }}</span>
                </div>
                <div class="p-4">
                    <h3 class="font-bold mb-2">Phòng Deluxe {{ $i }}</h3>
                    <p class="text-sm text-gray-500 mb-3">Phòng cao cấp với view đẹp</p>
                    <div class="flex justify-between items-center">
                        <span class="text-lg font-bold text-primary">{{ number_format(1200000 + ($i * 100000), 0, ',', '.') }}đ/đêm</span>
                        <a href="#" class="px-3 py-1 bg-primary text-white rounded text-sm hover:opacity-90">
                            Xem chi tiết
                        </a>
                    </div>
                </div>
            </div>
            @endfor
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const checkinInput = document.querySelector('input[name="checkin_date"]');
    const checkoutInput = document.querySelector('input[name="checkout_date"]');
    const nightsElement = document.getElementById('nightsCount');
    const totalPriceElement = document.getElementById('totalPrice');
    const roomPrice = {{ $room->CurrentPrice ?? 1200000 }};
    
    // Set minimum date to today
    const today = new Date().toISOString().split('T')[0];
    checkinInput.min = today;
    
    // Update calculations when dates change
    function updateBookingSummary() {
        const checkin = new Date(checkinInput.value);
        const checkout = new Date(checkoutInput.value);
        
        if (checkinInput.value && checkoutInput.value && checkout > checkin) {
            const timeDiff = checkout.getTime() - checkin.getTime();
            const nights = Math.ceil(timeDiff / (1000 * 3600 * 24));
            const total = nights * roomPrice;
            
            nightsElement.textContent = nights + ' đêm';
            totalPriceElement.textContent = new Intl.NumberFormat('vi-VN').format(total) + 'đ';
        } else {
            nightsElement.textContent = '-';
            totalPriceElement.textContent = new Intl.NumberFormat('vi-VN').format(roomPrice) + 'đ';
        }
    }
    
    checkinInput.addEventListener('change', function() {
        const checkinDate = new Date(this.value);
        checkinDate.setDate(checkinDate.getDate() + 1);
        checkoutInput.min = checkinDate.toISOString().split('T')[0];
        
        if (checkoutInput.value && new Date(checkoutInput.value) <= new Date(this.value)) {
            checkoutInput.value = '';
        }
        updateBookingSummary();
    });
    
    checkoutInput.addEventListener('change', updateBookingSummary);
    
    // Auto-trigger calculation if dates are pre-filled from URL
    if (checkinInput.value && checkoutInput.value) {
        updateBookingSummary();
    }
    
    // Auto-scroll to booking form if ?book=1 in URL
    if (window.location.search.includes('book=1')) {
        document.querySelector('.sticky').scrollIntoView({ behavior: 'smooth', block: 'start' });
    }
});

// Room image gallery functions
function changeMainImage(imageSrc, thumbnailElement) {
    // Update main image
    const mainImage = document.getElementById('mainRoomImage');
    if (mainImage) {
        mainImage.src = imageSrc;
    }
    
    // Update active thumbnail border
    const thumbnails = document.querySelectorAll('.grid .aspect-square');
    thumbnails.forEach(thumb => {
        thumb.classList.remove('border-primary');
        thumb.classList.add('border-transparent');
    });
    
    if (thumbnailElement) {
        thumbnailElement.classList.remove('border-transparent');
        thumbnailElement.classList.add('border-primary');
    }
}
</script>
@endpush