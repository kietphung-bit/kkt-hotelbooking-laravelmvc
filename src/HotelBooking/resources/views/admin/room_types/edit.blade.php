@extends('admin.layout')

@section('title', 'Chỉnh sửa loại phòng')

@section('content')
<div class="flex flex-col gap-6">
  <div class="flex flex-col gap-2">
    <h1 class="text-[#111418] dark:text-white text-4xl font-black leading-tight tracking-[-0.033em]">Chỉnh sửa Loại Phòng</h1>
    <p class="text-[#617589] dark:text-gray-400 text-base font-normal leading-normal">Cập nhật thông tin loại phòng <span class="font-semibold">{{ $roomType->RoomTypeName }}</span></p>
  </div>

  <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2">
      <div class="bg-white dark:bg-background-dark/70 dark:backdrop-blur-sm rounded-xl border border-gray-200/80 dark:border-gray-700/60 shadow-lg overflow-hidden">
        <div class="p-6 sm:p-8">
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

          <form action="{{ route('admin.room_types.update', $roomType->RoomTypeID) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-6">
              <label for="RoomTypeName" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
                Tên loại phòng <span class="text-red-500">*</span>
              </label>
              <input type="text" name="RoomTypeName" id="RoomTypeName" 
                     class="block w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 px-4 py-3 text-gray-900 dark:text-white focus:border-primary focus:ring-2 focus:ring-primary/20 transition-colors @error('RoomTypeName') border-red-500 @enderror"
                     value="{{ old('RoomTypeName', $roomType->RoomTypeName) }}"
                     placeholder="Ví dụ: Phòng Standard, Phòng Deluxe..."
                     required>
              @error('RoomTypeName')
                <p class="mt-1.5 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
              @enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
              <div>
                <label for="BaseCapacity" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
                  Sức chứa cơ bản <span class="text-red-500">*</span>
                </label>
                <input type="number" name="BaseCapacity" id="BaseCapacity" 
                       class="block w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 px-4 py-3 text-gray-900 dark:text-white focus:border-primary focus:ring-2 focus:ring-primary/20 transition-colors @error('BaseCapacity') border-red-500 @enderror"
                       value="{{ old('BaseCapacity', $roomType->BaseCapacity) }}"
                       min="1" max="20"
                       placeholder="Số người tối đa"
                       required>
                @error('BaseCapacity')
                  <p class="mt-1.5 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                @enderror
                <p class="mt-1.5 text-sm text-gray-500 dark:text-gray-400">Số người có thể ở trong phòng loại này (1-20 người)</p>
              </div>

              <div>
                <label for="BasePrice" class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">
                  Giá cơ bản (VNĐ) <span class="text-red-500">*</span>
                </label>
                <input type="number" name="BasePrice" id="BasePrice" 
                       class="block w-full rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 px-4 py-3 text-gray-900 dark:text-white focus:border-primary focus:ring-2 focus:ring-primary/20 transition-colors @error('BasePrice') border-red-500 @enderror"
                       value="{{ old('BasePrice', $roomType->BasePrice) }}"
                       min="0.01" step="1000"
                       placeholder="0"
                       required>
                @error('BasePrice')
                  <p class="mt-1.5 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                @enderror
                <p class="mt-1.5 text-sm text-gray-500 dark:text-gray-400">Giá cơ bản cho loại phòng này (tối thiểu 1,000 VNĐ)</p>
              </div>
            </div>

            <div class="flex flex-col sm:flex-row gap-3 mt-8">
              <button type="submit" 
                      class="flex-1 sm:flex-initial inline-flex items-center justify-center gap-2 rounded-lg h-12 px-6 text-sm font-bold bg-gradient-to-br from-primary to-blue-600 text-white hover:shadow-lg hover:shadow-primary/30 transition-all duration-200">
                <span class="material-symbols-outlined text-base">save</span>
                Cập nhật
              </button>
              <a href="{{ route('admin.room_types.index') }}" 
                 class="flex-1 sm:flex-initial inline-flex items-center justify-center gap-2 rounded-lg h-12 px-6 text-sm font-bold bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-300 border border-gray-300 dark:border-gray-600 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                <span class="material-symbols-outlined text-base">close</span>
                Hủy
              </a>
              <a href="{{ route('admin.room_types.show', $roomType->RoomTypeID) }}" 
                 class="flex-1 sm:flex-initial inline-flex items-center justify-center gap-2 rounded-lg h-12 px-6 text-sm font-bold bg-blue-600 text-white hover:bg-blue-700 transition-colors">
                <span class="material-symbols-outlined text-base">visibility</span>
                Xem chi tiết
              </a>
            </div>
          </form>
        </div>
      </div>
    </div>

    <div class="lg:col-span-1 space-y-6">
      <div class="bg-white dark:bg-background-dark/70 dark:backdrop-blur-sm rounded-xl border border-gray-200/80 dark:border-gray-700/60 shadow-md overflow-hidden">
        <div class="p-6">
          <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4 flex items-center gap-2">
            <span class="material-symbols-outlined text-primary">info</span>
            Thông tin hiện tại
          </h3>
          <dl class="space-y-3">
            <div>
              <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">ID</dt>
              <dd class="mt-1 text-sm font-mono font-semibold text-gray-900 dark:text-white">{{ $roomType->RoomTypeID }}</dd>
            </div>
            <div>
              <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Tên loại phòng</dt>
              <dd class="mt-1 text-sm font-semibold text-gray-900 dark:text-white">{{ $roomType->RoomTypeName }}</dd>
            </div>
            <div>
              <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Sức chứa</dt>
              <dd class="mt-1 text-sm font-semibold text-gray-900 dark:text-white">{{ $roomType->BaseCapacity }} người</dd>
            </div>
            <div>
              <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Giá</dt>
              <dd class="mt-1 text-sm font-semibold text-gray-900 dark:text-white">{{ number_format($roomType->BasePrice, 0, ',', '.') }}đ</dd>
            </div>
            <div>
              <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Số phòng</dt>
              <dd class="mt-1">
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 dark:bg-blue-900/50 text-blue-800 dark:text-blue-300">
                  {{ $roomType->rooms()->count() }} phòng
                </span>
              </dd>
            </div>
          </dl>
        </div>
      </div>

      @if($roomType->rooms()->count() > 0)
      <div class="bg-yellow-50 dark:bg-yellow-900/20 rounded-xl border border-yellow-200/80 dark:border-yellow-700/60 shadow-md overflow-hidden">
        <div class="p-6">
          <h3 class="text-lg font-semibold text-yellow-900 dark:text-yellow-300 mb-3 flex items-center gap-2">
            <span class="material-symbols-outlined">warning</span>
            Cảnh báo
          </h3>
          <p class="text-sm font-semibold text-yellow-800 dark:text-yellow-300 mb-2">
            Loại phòng này đang được sử dụng bởi {{ $roomType->rooms()->count() }} phòng.
          </p>
          <p class="text-sm text-yellow-800 dark:text-yellow-300">
            Thay đổi thông tin sẽ ảnh hưởng đến tất cả phòng thuộc loại này. Hãy cân nhắc kỹ trước khi cập nhật.
          </p>
        </div>
      </div>
      @endif

      <div class="bg-blue-50 dark:bg-blue-900/20 rounded-xl border border-blue-200/80 dark:border-blue-700/60 shadow-md overflow-hidden">
        <div class="p-6">
          <h3 class="text-lg font-semibold text-blue-900 dark:text-blue-300 mb-4 flex items-center gap-2">
            <span class="material-symbols-outlined">lightbulb</span>
            Hướng dẫn
          </h3>
          <div class="space-y-2">
            <div class="flex gap-2">
              <span class="material-symbols-outlined text-blue-600 dark:text-blue-400 text-base mt-0.5">check_circle</span>
              <p class="text-sm text-blue-800 dark:text-blue-300"><strong>Tên loại phòng</strong> phải là duy nhất</p>
            </div>
            <div class="flex gap-2">
              <span class="material-symbols-outlined text-blue-600 dark:text-blue-400 text-base mt-0.5">check_circle</span>
              <p class="text-sm text-blue-800 dark:text-blue-300"><strong>Sức chứa</strong> từ 1-20 người</p>
            </div>
            <div class="flex gap-2">
              <span class="material-symbols-outlined text-blue-600 dark:text-blue-400 text-base mt-0.5">check_circle</span>
              <p class="text-sm text-blue-800 dark:text-blue-300"><strong>Giá</strong> phải lớn hơn 0</p>
            </div>
            <div class="flex gap-2">
              <span class="material-symbols-outlined text-blue-600 dark:text-blue-400 text-base mt-0.5">check_circle</span>
              <p class="text-sm text-blue-800 dark:text-blue-300">Thay đổi sẽ ảnh hưởng đến phòng hiện có</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection