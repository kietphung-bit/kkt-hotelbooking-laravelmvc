@extends('admin.layout')

@section('title', 'Chỉnh sửa phòng')

@section('content')
<div class="flex flex-col gap-6">
  <!-- Page Heading -->
  <div class="flex flex-col gap-2">
    <h1 class="text-[#111418] dark:text-white text-4xl font-black leading-tight tracking-[-0.033em]">Chỉnh sửa Phòng</h1>
    <p class="text-[#617589] dark:text-gray-400 text-base font-normal leading-normal">Cập nhật thông tin phòng <span class="font-semibold">{{ $room->RoomCode }}</span></p>
  </div>

  <!-- Form Container -->
  <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Left Column - Form -->
    <div class="lg:col-span-2">
      <div class="bg-white dark:bg-background-dark/70 dark:backdrop-blur-sm rounded-xl border border-gray-200/80 dark:border-gray-700/60 shadow-lg overflow-hidden">
        <div class="p-6 sm:p-8">
          <!-- Room Code Info -->
          <div class="mb-6 border-l-4 border-blue-500 bg-blue-50 dark:bg-blue-900/30 rounded-lg p-4">
            <div class="flex items-center gap-3">
              <span class="material-symbols-outlined text-blue-600 dark:text-blue-400">info</span>
              <div>
                <p class="text-sm font-semibold text-blue-800 dark:text-blue-300">Mã phòng: <span class="font-mono">{{ $room->RoomCode }}</span></p>
              </div>
            </div>
          </div>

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

          <form method="POST" action="{{ route('admin.rooms.update', $room->RoomID) }}">
            @csrf
            @method('PUT')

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
                    <option value="{{ $i }}" {{ old('floor_num', $room->FloorNum) == $i ? 'selected' : '' }}>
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
                            {{ old('room_type_id', $room->RoomTypeID) == $type->RoomTypeID ? 'selected' : '' }}>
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
                  Giá phòng hiện tại (VND) <span class="text-red-500">*</span>
                </label>
                <input type="number" name="current_price" id="current_price" 
                       class="block w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 px-4 py-3 text-gray-900 dark:text-white focus:border-primary focus:ring-2 focus:ring-primary/20 transition-colors @error('current_price') border-red-500 @enderror"
                       value="{{ old('current_price', $room->CurrentPrice) }}" 
                       min="0" step="1000">
                @error('current_price')
                  <p class="mt-1.5 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                @enderror
                <p class="mt-1.5 text-sm text-gray-500 dark:text-gray-400">Giá gốc: {{ number_format($room->roomType->BasePrice, 0, ',', '.') }}đ</p>
              </div>

              <!-- Max Capacity -->
              <div>
                <label for="max_capacity" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
                  Sức chứa tối đa (người) <span class="text-red-500">*</span>
                </label>
                <input type="number" name="max_capacity" id="max_capacity" 
                       class="block w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 px-4 py-3 text-gray-900 dark:text-white focus:border-primary focus:ring-2 focus:ring-primary/20 transition-colors @error('max_capacity') border-red-500 @enderror"
                       value="{{ old('max_capacity', $room->MaxCapacity) }}" 
                       min="1" max="20">
                @error('max_capacity')
                  <p class="mt-1.5 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                @enderror
                <p class="mt-1.5 text-sm text-gray-500 dark:text-gray-400">Sức chứa gốc: {{ $room->roomType->BaseCapacity }} người</p>
              </div>
            </div>

            <!-- Room Status -->
            <div class="mt-6">
              <label for="room_status" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
                Trạng thái phòng <span class="text-red-500">*</span>
              </label>
              <select name="room_status" id="room_status" 
                      class="block w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 px-4 py-3 text-gray-900 dark:text-white focus:border-primary focus:ring-2 focus:ring-primary/20 transition-colors @error('room_status') border-red-500 @enderror">
                <option value="Sẵn sàng" {{ old('room_status', $room->RoomStatus) == 'Sẵn sàng' ? 'selected' : '' }}>Sẵn sàng</option>
                <option value="Đã cho thuê" {{ old('room_status', $room->RoomStatus) == 'Đã cho thuê' ? 'selected' : '' }}>Đã cho thuê</option>
                <option value="Bảo trì" {{ old('room_status', $room->RoomStatus) == 'Bảo trì' ? 'selected' : '' }}>Bảo trì</option>
              </select>
              @error('room_status')
                <p class="mt-1.5 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
              @enderror
              @if($room->RoomStatus === 'Đã cho thuê')
              <p class="mt-1.5 text-sm text-yellow-600 dark:text-yellow-400 flex items-center gap-1">
                <span class="material-symbols-outlined text-base">warning</span>
                Phòng đang được thuê. Thay đổi trạng thái cần xem xét kỹ.
              </p>
              @endif
            </div>

            <!-- Action Buttons -->
            <div class="flex flex-col sm:flex-row gap-3 mt-8">
              <button type="submit" 
                      class="flex-1 sm:flex-initial inline-flex items-center justify-center gap-2 rounded-lg h-12 px-6 text-sm font-bold bg-gradient-to-br from-primary to-blue-600 text-white hover:shadow-lg hover:shadow-primary/30 transition-all duration-200">
                <span class="material-symbols-outlined text-base">save</span>
                Cập nhật
              </button>
              <a href="{{ route('admin.rooms.show', $room->RoomID) }}" 
                 class="flex-1 sm:flex-initial inline-flex items-center justify-center gap-2 rounded-lg h-12 px-6 text-sm font-bold bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-300 border border-gray-300 dark:border-gray-600 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                <span class="material-symbols-outlined text-base">close</span>
                Hủy
              </a>
            </div>
          </form>
        </div>
      </div>
    </div>

    <!-- Right Column - Info Cards -->
    <div class="lg:col-span-1 space-y-6">
      <!-- Current Info Card -->
      <div class="bg-white dark:bg-background-dark/70 dark:backdrop-blur-sm rounded-xl border border-gray-200/80 dark:border-gray-700/60 shadow-md overflow-hidden">
        <div class="p-6">
          <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4 flex items-center gap-2">
            <span class="material-symbols-outlined text-primary">info</span>
            Thông tin hiện tại
          </h3>
          <dl class="space-y-3">
            <div>
              <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Mã phòng</dt>
              <dd class="mt-1 text-sm font-mono font-semibold text-gray-900 dark:text-white">{{ $room->RoomCode }}</dd>
            </div>
            <div>
              <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Loại phòng</dt>
              <dd class="mt-1 text-sm font-semibold text-gray-900 dark:text-white">{{ $room->roomType->RoomTypeName }}</dd>
            </div>
            <div>
              <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Giá hiện tại</dt>
              <dd class="mt-1 text-sm font-semibold text-gray-900 dark:text-white">{{ number_format($room->CurrentPrice, 0, ',', '.') }}đ</dd>
            </div>
            <div>
              <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Sức chứa</dt>
              <dd class="mt-1 text-sm font-semibold text-gray-900 dark:text-white">{{ $room->MaxCapacity }} người</dd>
            </div>
            <div>
              <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Trạng thái</dt>
              <dd class="mt-1">
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
                  @if($room->RoomStatus == 'Sẵn sàng') bg-green-100 dark:bg-green-900/50 text-green-800 dark:text-green-300
                  @elseif($room->RoomStatus == 'Đã cho thuê') bg-yellow-100 dark:bg-yellow-900/50 text-yellow-800 dark:text-yellow-300
                  @else bg-red-100 dark:bg-red-900/50 text-red-800 dark:text-red-300 @endif">
                  {{ $room->RoomStatus }}
                </span>
              </dd>
            </div>
            <div>
              <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Cập nhật lần cuối</dt>
              <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ $room->updated_at->format('d/m/Y H:i') }}</dd>
            </div>
          </dl>
        </div>
      </div>

      <!-- Warning Card -->
      <div class="bg-yellow-50 dark:bg-yellow-900/20 rounded-xl border border-yellow-200/80 dark:border-yellow-700/60 shadow-md overflow-hidden">
        <div class="p-6">
          <h3 class="text-lg font-semibold text-yellow-900 dark:text-yellow-300 mb-4 flex items-center gap-2">
            <span class="material-symbols-outlined">warning</span>
            Lưu ý khi chỉnh sửa
          </h3>
          <div class="space-y-3">
            <div class="flex gap-3">
              <span class="material-symbols-outlined text-yellow-600 dark:text-yellow-400 mt-0.5 text-base">check_circle</span>
              <p class="text-sm text-yellow-800 dark:text-yellow-300">Mã phòng không thể thay đổi</p>
            </div>
            <div class="flex gap-3">
              <span class="material-symbols-outlined text-yellow-600 dark:text-yellow-400 mt-0.5 text-base">check_circle</span>
              <p class="text-sm text-yellow-800 dark:text-yellow-300">Giá và sức chứa có thể khác với giá gốc của loại phòng</p>
            </div>
            <div class="flex gap-3">
              <span class="material-symbols-outlined text-yellow-600 dark:text-yellow-400 mt-0.5 text-base">check_circle</span>
              <p class="text-sm text-yellow-800 dark:text-yellow-300">Thay đổi loại phòng có thể ảnh hưởng đến giá và sức chứa</p>
            </div>
            <div class="flex gap-3">
              <span class="material-symbols-outlined text-yellow-600 dark:text-yellow-400 mt-0.5 text-base">check_circle</span>
              <p class="text-sm text-yellow-800 dark:text-yellow-300">Cẩn thận khi thay đổi trạng thái phòng đang được thuê</p>
            </div>
          </div>
        </div>
      </div>

      <!-- Room Images Preview -->
      @if($room->images->count() > 0)
      <div class="bg-white dark:bg-background-dark/70 dark:backdrop-blur-sm rounded-xl border border-gray-200/80 dark:border-gray-700/60 shadow-md overflow-hidden">
        <div class="p-6">
          <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4 flex items-center gap-2">
            <span class="material-symbols-outlined text-primary">image</span>
            Hình ảnh phòng
          </h3>
          <div class="grid grid-cols-2 gap-2">
            @foreach($room->images->take(2) as $image)
              <img src="{{ asset($image->ImageURL) }}" 
                   class="w-full h-24 object-cover rounded-lg border-2 border-gray-200 dark:border-gray-700" 
                   alt="Ảnh phòng">
            @endforeach
          </div>
          <a href="{{ route('admin.rooms.show', $room->RoomID) }}" 
             class="mt-3 text-sm text-primary hover:underline flex items-center gap-1">
            Xem tất cả {{ $room->images->count() }} ảnh
            <span class="material-symbols-outlined text-base">arrow_forward</span>
          </a>
        </div>
      </div>
      @endif
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
$(function () {
  // Auto-update price and capacity hints when room type changes
  $('#room_type_id').on('change', function() {
    var selectedOption = $(this).find('option:selected');
    var basePrice = selectedOption.data('price');
    var baseCapacity = selectedOption.data('capacity');
    
    // Optionally update the price and capacity
    if (basePrice && confirm('Bạn có muốn cập nhật giá phòng theo giá gốc của loại phòng mới không?')) {
      $('#current_price').val(basePrice);
    }
    
    if (baseCapacity && confirm('Bạn có muốn cập nhật sức chứa theo sức chứa gốc của loại phòng mới không?')) {
      $('#max_capacity').val(baseCapacity);
    }
  });
});
</script>
@endpush
    
    // Update capacity hint
    if (baseCapacity) {
      var capacityHint = 'Sức chứa gốc từ loại phòng: ' + baseCapacity + ' người';
      $('#max_capacity').siblings('.form-text').text(capacityHint);
      
      // Optionally update the capacity field if user wants
      if (confirm('Bạn có muốn cập nhật sức chứa theo sức chứa gốc của loại phòng mới không?')) {
        $('#max_capacity').val(baseCapacity);
      }
    }
  });
});
</script>
@endpush
