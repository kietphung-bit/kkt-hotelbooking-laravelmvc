@extends('admin.layout')

@section('title', 'Thêm phòng mới')

@section('content')
<div class="flex flex-col gap-6">
  <!-- Page Heading -->
  <div class="flex flex-col gap-2">
    <h1 class="text-[#111418] dark:text-white text-4xl font-black leading-tight tracking-[-0.033em]">Thêm Phòng Mới</h1>
    <p class="text-[#617589] dark:text-gray-400 text-base font-normal leading-normal">Tạo phòng mới cho hệ thống khách sạn.</p>
  </div>

  <!-- Form Container -->
  <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Left Column - Form -->
    <div class="lg:col-span-2">
      <div class="bg-white dark:bg-background-dark/70 dark:backdrop-blur-sm rounded-xl border border-gray-200/80 dark:border-gray-700/60 shadow-lg overflow-hidden">
        <div class="p-6 sm:p-8">
          <!-- Validation Errors -->
          @if($errors->any())
          <div class="mb-6 border-l-4 border-red-500 bg-red-50 dark:bg-red-900/30 rounded-lg p-4">
            <div class="flex items-start gap-3">
              <span class="material-symbols-outlined text-red-600 dark:text-red-400 mt-0.5">error</span>
              <div class="flex-1">
                <h3 class="text-red-800 dark:text-red-300 font-semibold mb-2">Có lỗi xảy ra</h3>
                <ul class="text-sm text-red-700 dark:text-red-300 space-y-1 list-disc list-inside">
                  @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                  @endforeach
                </ul>
              </div>
            </div>
          </div>
          @endif

          <form method="POST" action="{{ route('admin.rooms.store') }}">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
              <!-- Floor Number -->
              <div>
                <label for="floor_num" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
                  Số tầng <span class="text-red-500">*</span>
                </label>
                <select name="floor_num" id="floor_num" 
                        class="block w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 px-4 py-3 text-gray-900 dark:text-white focus:border-primary focus:ring-2 focus:ring-primary/20 transition-colors @error('floor_num') border-red-500 @enderror">
                  <option value="">Chọn tầng</option>
                  @for($i = 1; $i <= 10; $i++)
                    <option value="{{ $i }}" {{ old('floor_num') == $i ? 'selected' : '' }}>
                      Tầng {{ $i }}
                    </option>
                  @endfor
                </select>
                @error('floor_num')
                  <p class="mt-1.5 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                @enderror
              </div>

              <!-- Room Type -->
              <div>
                <label for="room_type_id" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
                  Loại phòng <span class="text-red-500">*</span>
                </label>
                <select name="room_type_id" id="room_type_id" 
                        class="block w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 px-4 py-3 text-gray-900 dark:text-white focus:border-primary focus:ring-2 focus:ring-primary/20 transition-colors @error('room_type_id') border-red-500 @enderror">
                  <option value="">Chọn loại phòng</option>
                  @foreach($roomTypes as $type)
                    <option value="{{ $type->RoomTypeID }}" 
                            data-price="{{ $type->BasePrice }}" 
                            data-capacity="{{ $type->BaseCapacity }}"
                            {{ old('room_type_id') == $type->RoomTypeID ? 'selected' : '' }}>
                      {{ $type->RoomTypeName }} - {{ number_format($type->BasePrice, 0, ',', '.') }}đ
                    </option>
                  @endforeach
                </select>
                @error('room_type_id')
                  <p class="mt-1.5 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                @enderror
              </div>

              <!-- Current Price -->
              <div>
                <label for="current_price" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
                  Giá phòng hiện tại (VND)
                </label>
                <input type="number" name="current_price" id="current_price" 
                       class="block w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 px-4 py-3 text-gray-900 dark:text-white focus:border-primary focus:ring-2 focus:ring-primary/20 transition-colors @error('current_price') border-red-500 @enderror"
                       placeholder="Để trống sẽ sử dụng giá gốc từ loại phòng"
                       value="{{ old('current_price') }}" min="0" step="1000">
                @error('current_price')
                  <p class="mt-1.5 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                @enderror
                <p class="mt-1.5 text-sm text-gray-500 dark:text-gray-400">Bỏ trống để sử dụng giá gốc của loại phòng</p>
              </div>

              <!-- Max Capacity -->
              <div>
                <label for="max_capacity" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
                  Sức chứa tối đa (người)
                </label>
                <input type="number" name="max_capacity" id="max_capacity" 
                       class="block w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 px-4 py-3 text-gray-900 dark:text-white focus:border-primary focus:ring-2 focus:ring-primary/20 transition-colors @error('max_capacity') border-red-500 @enderror"
                       placeholder="Để trống sẽ sử dụng sức chứa từ loại phòng"
                       value="{{ old('max_capacity') }}" min="1" max="20">
                @error('max_capacity')
                  <p class="mt-1.5 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                @enderror
                <p class="mt-1.5 text-sm text-gray-500 dark:text-gray-400">Bỏ trống để sử dụng sức chứa mặc định của loại phòng</p>
              </div>
            </div>

            <!-- Room Status -->
            <div class="mt-6">
              <label for="room_status" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
                Trạng thái phòng <span class="text-red-500">*</span>
              </label>
              <select name="room_status" id="room_status" 
                      class="block w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 px-4 py-3 text-gray-900 dark:text-white focus:border-primary focus:ring-2 focus:ring-primary/20 transition-colors @error('room_status') border-red-500 @enderror">
                <option value="Sẵn sàng" {{ old('room_status', 'Sẵn sàng') == 'Sẵn sàng' ? 'selected' : '' }}>
                  Sẵn sàng
                </option>
                <option value="Bảo trì" {{ old('room_status') == 'Bảo trì' ? 'selected' : '' }}>
                  Bảo trì
                </option>
              </select>
              @error('room_status')
                <p class="mt-1.5 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
              @enderror
            </div>

            <!-- Action Buttons -->
            <div class="flex flex-col sm:flex-row gap-3 mt-8">
              <button type="submit" 
                      class="flex-1 sm:flex-initial inline-flex items-center justify-center gap-2 rounded-lg h-12 px-6 text-sm font-bold bg-gradient-to-br from-primary to-blue-600 text-white hover:shadow-lg hover:shadow-primary/30 transition-all duration-200">
                <span class="material-symbols-outlined text-base">save</span>
                Tạo phòng
              </button>
              <a href="{{ route('admin.rooms.index') }}" 
                 class="flex-1 sm:flex-initial inline-flex items-center justify-center gap-2 rounded-lg h-12 px-6 text-sm font-bold bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-300 border border-gray-300 dark:border-gray-600 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                <span class="material-symbols-outlined text-base">close</span>
                Hủy
              </a>
            </div>
          </form>
        </div>
      </div>
    </div>

    <!-- Right Column - Info Card -->
    <div class="lg:col-span-1">
      <div class="bg-blue-50 dark:bg-blue-900/20 rounded-xl border border-blue-200/80 dark:border-blue-700/60 shadow-md overflow-hidden">
        <div class="p-6">
          <h3 class="text-lg font-semibold text-blue-900 dark:text-blue-300 mb-4 flex items-center gap-2">
            <span class="material-symbols-outlined">info</span>
            Thông tin bổ sung
          </h3>
          <div class="space-y-3">
            <div class="flex gap-3">
              <span class="material-symbols-outlined text-blue-600 dark:text-blue-400 mt-0.5 text-base">check_circle</span>
              <p class="text-sm text-blue-800 dark:text-blue-300">Mã phòng sẽ được tạo tự động theo format <code class="px-1.5 py-0.5 bg-blue-100 dark:bg-blue-900/50 rounded text-xs font-mono">PH########</code></p>
            </div>
            <div class="flex gap-3">
              <span class="material-symbols-outlined text-blue-600 dark:text-blue-400 mt-0.5 text-base">check_circle</span>
              <p class="text-sm text-blue-800 dark:text-blue-300">Giá phòng và sức chứa mặc định sẽ được lấy từ loại phòng đã chọn</p>
            </div>
            <div class="flex gap-3">
              <span class="material-symbols-outlined text-blue-600 dark:text-blue-400 mt-0.5 text-base">check_circle</span>
              <p class="text-sm text-blue-800 dark:text-blue-300">Bạn có thể tùy chỉnh giá và sức chứa riêng cho phòng này</p>
            </div>
            <div class="flex gap-3">
              <span class="material-symbols-outlined text-blue-600 dark:text-blue-400 mt-0.5 text-base">check_circle</span>
              <p class="text-sm text-blue-800 dark:text-blue-300">Phòng mới tạo sẽ có trạng thái "Sẵn sàng" mặc định</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
$(function () {
  // Auto-populate price and capacity when room type changes
  $('#room_type_id').on('change', function() {
    var selectedOption = $(this).find('option:selected');
    var basePrice = selectedOption.data('price');
    var baseCapacity = selectedOption.data('capacity');
    
    if (basePrice && !$('#current_price').val()) {
      $('#current_price').attr('placeholder', 'Giá gốc: ' + basePrice.toLocaleString() + 'đ');
    }
    
    if (baseCapacity && !$('#max_capacity').val()) {
      $('#max_capacity').attr('placeholder', 'Sức chứa gốc: ' + baseCapacity + ' người');
    }
  });
});
</script>
@endpush