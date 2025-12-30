@extends('layouts.client')

@section('title', 'KKT - Tìm kiếm phòng')

@section('content')
<!-- Search Header -->
<section class="bg-primary/5 dark:bg-primary/10 py-8">
    <div class="mx-auto max-w-7xl px-4">
        <h1 class="text-2xl font-bold mb-6">Tìm kiếm phòng khách sạn</h1>
        
        <!-- Search Form -->
        <form action="{{ route('search') }}" method="GET" class="bg-white dark:bg-background-dark rounded-lg p-6 shadow-lg border border-neutral-light dark:border-neutral-dark">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div>
                    <label class="block text-sm font-medium mb-2">Nhận phòng</label>
                    <div class="relative">
                        <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-gray-400">calendar_month</span>
                        <input name="checkin" value="{{ request('checkin') }}" class="w-full pl-10 pr-4 py-3 border border-neutral-light dark:border-neutral-dark rounded-lg focus:border-primary focus:ring-2 focus:ring-primary/20" type="date" required>
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-2">Trả phòng</label>
                    <div class="relative">
                        <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-gray-400">calendar_month</span>
                        <input name="checkout" value="{{ request('checkout') }}" class="w-full pl-10 pr-4 py-3 border border-neutral-light dark:border-neutral-dark rounded-lg focus:border-primary focus:ring-2 focus:ring-primary/20" type="date" required>
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-2">Số lượng khách</label>
                    <div class="relative">
                        <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-gray-400">group</span>
                        <input name="guests" value="{{ request('guests', 2) }}" class="w-full pl-10 pr-4 py-3 border border-neutral-light dark:border-neutral-dark rounded-lg focus:border-primary focus:ring-2 focus:ring-primary/20" type="number" min="1" max="10">
                    </div>
                </div>
                <div class="flex items-end">
                    <button type="submit" class="w-full py-3 bg-primary text-white rounded-lg font-medium hover:opacity-90 transition-opacity">
                        <!-- <span class="material-symbols-outlined mr-2">search</span> -->
                        Tìm kiếm
                    </button>
                </div>
            </div>
        </form>
    </div>
</section>

<!-- Search Results -->
<section class="py-8">
    <div class="mx-auto max-w-7xl px-4">
        <!-- Results Summary -->
        @if(isset($rooms))
        <div class="flex items-center justify-between mb-6">
            <p class="text-text-light/60 dark:text-text-dark/60">
                Tìm thấy {{ $rooms->count() }} phòng
                @if(request('checkin') && request('checkout'))
                từ {{ \Carbon\Carbon::parse(request('checkin'))->format('d/m/Y') }} 
                đến {{ \Carbon\Carbon::parse(request('checkout'))->format('d/m/Y') }}
                @endif
            </p>
            
            <!-- Sort Options -->
            <div class="flex items-center gap-4">
                <label class="text-sm font-medium">Sắp xếp theo:</label>
                <select name="sort" onchange="updateSort(this.value)" class="border border-neutral-light dark:border-neutral-dark rounded-lg px-3 py-2 text-sm">
                    <option value="price_asc" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>Giá thấp đến cao</option>
                    <option value="price_desc" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>Giá cao đến thấp</option>
                    <option value="capacity" {{ request('sort') == 'capacity' ? 'selected' : '' }}>Sức chứa</option>
                </select>
            </div>
        </div>
        @endif

        <!-- Filters Sidebar and Results Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
            <!-- Filters -->
            <div class="lg:col-span-1">
                <div class="bg-white dark:bg-background-dark rounded-lg p-6 shadow-lg border border-neutral-light dark:border-neutral-dark sticky top-24">
                    <h3 class="text-lg font-bold mb-4">Bộ lọc</h3>
                    
                    <!-- Price Range -->
                    <div class="mb-6">
                        <h4 class="font-medium mb-3">Khoảng giá</h4>
                        <div class="space-y-2">
                            <label class="flex items-center">
                                <input type="radio" name="price_range" value="0-1000000" class="mr-2">
                                <span class="text-sm">Dưới 1,000,000đ</span>
                            </label>
                            <label class="flex items-center">
                                <input type="radio" name="price_range" value="1000000-2000000" class="mr-2">
                                <span class="text-sm">1,000,000đ - 2,000,000đ</span>
                            </label>
                            <label class="flex items-center">
                                <input type="radio" name="price_range" value="2000000-5000000" class="mr-2">
                                <span class="text-sm">2,000,000đ - 5,000,000đ</span>
                            </label>
                            <label class="flex items-center">
                                <input type="radio" name="price_range" value="5000000+" class="mr-2">
                                <span class="text-sm">Trên 5,000,000đ</span>
                            </label>
                        </div>
                    </div>

                    <!-- Room Types -->
                    <div class="mb-6">
                        <h4 class="font-medium mb-3">Loại phòng</h4>
                        <div class="space-y-2">
                            @forelse($roomTypes ?? [] as $type)
                            <label class="flex items-center">
                                <input type="checkbox" name="room_types[]" value="{{ $type->RoomTypeID }}" class="mr-2">
                                <span class="text-sm">{{ $type->RoomTypeName }}</span>
                            </label>
                            @empty
                            <label class="flex items-center">
                                <input type="checkbox" name="room_types[]" value="1" class="mr-2">
                                <span class="text-sm">Phòng Standard</span>
                            </label>
                            <label class="flex items-center">
                                <input type="checkbox" name="room_types[]" value="2" class="mr-2">
                                <span class="text-sm">Phòng Deluxe</span>
                            </label>
                            <label class="flex items-center">
                                <input type="checkbox" name="room_types[]" value="3" class="mr-2">
                                <span class="text-sm">Phòng Suite</span>
                            </label>
                            @endforelse
                        </div>
                    </div>

                    <button type="button" onclick="applyFilters()" class="w-full py-2 bg-primary text-white rounded-lg font-medium hover:opacity-90">
                        Áp dụng bộ lọc
                    </button>
                </div>
            </div>

            <!-- Results -->
            <div class="lg:col-span-3">
                @if(isset($rooms) && $rooms->count() > 0)
                <div class="space-y-6">
                    @foreach($rooms as $room)
                    <div class="bg-white dark:bg-background-dark rounded-lg shadow-lg border border-neutral-light dark:border-neutral-dark overflow-hidden hover:shadow-xl transition-shadow">
                        <div class="md:flex">
                            <!-- Room Image -->
                            <div class="md:w-1/3">
                                <div class="h-48 md:h-full bg-gray-200 dark:bg-gray-700 flex items-center justify-center">
                                    <span class="text-gray-500">Hình ảnh phòng</span>
                                </div>
                            </div>
                            
                            <!-- Room Info -->
                            <div class="md:w-2/3 p-6">
                                <div class="flex justify-between items-start mb-4">
                                    <div>
                                        <h3 class="text-xl font-bold mb-2">{{ $room->RoomCode }}</h3>
                                        <p class="text-text-light/60 dark:text-text-dark/60 mb-2">{{ $room->roomType->RoomTypeName ?? 'Phòng tiêu chuẩn' }}</p>
                                        <div class="flex items-center gap-4 text-sm text-text-light/60 dark:text-text-dark/60">
                                            <span><span class="material-symbols-outlined text-sm mr-1">group</span>{{ $room->MaxCapacity }} khách</span>
                                            <span><span class="material-symbols-outlined text-sm mr-1">apartment</span>Tầng {{ $room->FloorNum }}</span>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <p class="text-2xl font-bold text-primary">{{ number_format($room->CurrentPrice, 0, ',', '.') }}đ</p>
                                        <p class="text-sm text-text-light/60 dark:text-text-dark/60">/ đêm</p>
                                    </div>
                                </div>
                                
                                <!-- Room Status -->
                                <div class="mb-4">
                                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium
                                        {{ $room->RoomStatus === 'Sẵn sàng' ? 'bg-green-100 text-green-800' : 
                                           ($room->RoomStatus === 'Đã cho thuê' ? 'bg-red-100 text-red-800' : 'bg-yellow-100 text-yellow-800') }}">
                                        {{ $room->RoomStatus }}
                                    </span>
                                </div>
                                
                                <!-- Actions -->
                                <div class="flex items-center justify-between">
                                    <a href="{{ route('client.rooms.show', $room->RoomID) }}" class="text-primary hover:underline font-medium">
                                        Xem chi tiết
                                    </a>
                                    @if($room->RoomStatus === 'Sẵn sàng')
                                    <a href="{{ route('client.rooms.show', $room->RoomID) }}?book=1" class="px-6 py-2 bg-primary text-white rounded-lg font-medium hover:opacity-90 transition-opacity">
                                        Đặt ngay
                                    </a>
                                    @else
                                    <button disabled class="px-6 py-2 bg-gray-400 text-white rounded-lg font-medium cursor-not-allowed">
                                        Không khả dụng
                                    </button>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>

                <!-- Pagination -->
                @if(method_exists($rooms, 'links'))
                <div class="mt-8">
                    {{ $rooms->appends(request()->query())->links() }}
                </div>
                @endif
                
                @elseif(isset($rooms))
                <!-- No Results -->
                <div class="text-center py-12">
                    <span class="material-symbols-outlined text-6xl text-gray-400 mb-4">search_off</span>
                    <h3 class="text-xl font-bold mb-2">Không tìm thấy phòng nào</h3>
                    <p class="text-text-light/60 dark:text-text-dark/60 mb-6">
                        Thử thay đổi tiêu chí tìm kiếm hoặc ngày khác
                    </p>
                    <a href="{{ route('home') }}" class="inline-flex items-center px-6 py-3 bg-primary text-white rounded-lg font-medium hover:opacity-90">
                        <span class="material-symbols-outlined mr-2">home</span>
                        Về trang chủ
                    </a>
                </div>
                @else
                <!-- Default Content -->
                <div class="text-center py-12">
                    <span class="material-symbols-outlined text-6xl text-gray-400 mb-4">search</span>
                    <h3 class="text-xl font-bold mb-2">Tìm kiếm phòng khách sạn</h3>
                    <p class="text-text-light/60 dark:text-text-dark/60">
                        Nhập thông tin tìm kiếm để xem các phòng có sẵn
                    </p>
                </div>
                @endif
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
function updateSort(value) {
    const url = new URL(window.location);
    url.searchParams.set('sort', value);
    window.location = url;
}

function applyFilters() {
    const form = new FormData();
    
    // Get current search params
    const url = new URL(window.location);
    url.searchParams.forEach((value, key) => {
        if (['checkin', 'checkout', 'guests'].includes(key)) {
            form.append(key, value);
        }
    });
    
    // Add filter params
    const priceRange = document.querySelector('input[name="price_range"]:checked');
    if (priceRange) {
        form.append('price_range', priceRange.value);
    }
    
    const roomTypes = document.querySelectorAll('input[name="room_types[]"]:checked');
    roomTypes.forEach(type => {
        form.append('room_types[]', type.value);
    });
    
    // Build query string
    const params = new URLSearchParams();
    for (const [key, value] of form) {
        params.append(key, value);
    }
    
    window.location = '{{ route("search") }}?' + params.toString();
}

// Set minimum dates
document.addEventListener('DOMContentLoaded', function() {
    const checkinInput = document.querySelector('input[name="checkin"]');
    const checkoutInput = document.querySelector('input[name="checkout"]');
    
    const today = new Date().toISOString().split('T')[0];
    checkinInput.min = today;
    
    checkinInput.addEventListener('change', function() {
        const checkinDate = new Date(this.value);
        checkinDate.setDate(checkinDate.getDate() + 1);
        checkoutInput.min = checkinDate.toISOString().split('T')[0];
        
        if (checkoutInput.value && new Date(checkoutInput.value) <= new Date(this.value)) {
            checkoutInput.value = '';
        }
    });
});
</script>
@endpush