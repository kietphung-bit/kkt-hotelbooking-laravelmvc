@extends('layouts.client')

@section('title', 'Hỗ trợ khách hàng - KKT')

@section('content')
<main class="flex-1 px-4 sm:px-6 lg:px-8 py-10 sm:py-16">
    <div class="mx-auto max-w-5xl">
        <!-- Header Section -->
        <div class="text-center mb-12 sm:mb-16">
            <div class="flex flex-col gap-4">
                <h1 class="text-slate-900 dark:text-white text-4xl font-black leading-tight tracking-tight sm:text-5xl">
                    Chúng tôi có thể giúp gì cho bạn?
                </h1>
                <h2 class="text-slate-600 dark:text-slate-300 text-base font-normal leading-normal sm:text-lg">
                    Tìm kiếm câu trả lời hoặc liên hệ trực tiếp với chúng tôi.
                </h2>
            </div>
            
            <!-- Search Bar -->
            <div class="mt-8 max-w-[560px] mx-auto">
                <div class="flex w-full items-stretch rounded-xl h-14 sm:h-16 shadow-lg border border-neutral-light dark:border-neutral-dark overflow-hidden">
                    <div class="flex bg-white dark:bg-slate-800 items-center justify-center pl-4 sm:pl-5">
                        <span class="material-symbols-outlined text-2xl text-gray-500">search</span>
                    </div>
                    <input 
                        class="flex w-full min-w-0 flex-1 resize-none overflow-hidden text-slate-900 dark:text-white focus:outline-0 focus:ring-2 focus:ring-primary/50 bg-white dark:bg-slate-800 h-full placeholder:text-slate-500 dark:placeholder:text-slate-400 px-2 text-sm font-normal leading-normal sm:text-base border-0" 
                        placeholder="Nhập từ khóa của bạn..." 
                    />
                    <div class="flex items-center justify-center bg-white dark:bg-slate-800 pr-2">
                        <button class="flex min-w-[84px] cursor-pointer items-center justify-center overflow-hidden rounded-lg h-10 px-4 sm:h-12 sm:px-5 bg-primary text-white text-sm font-bold leading-normal tracking-[0.015em] sm:text-base hover:opacity-90">
                            <span class="truncate">Tìm kiếm</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Contact Options -->
        <div class="bg-white/50 dark:bg-slate-800/50 backdrop-blur-sm rounded-xl p-4 sm:p-8 border border-neutral-light dark:border-neutral-dark shadow-lg">
            <section>
                <h2 class="text-slate-800 dark:text-white text-xl sm:text-[22px] font-bold leading-tight tracking-tight mb-4">
                    Liên hệ nhanh
                </h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                    <!-- Phone -->
                    <div class="flex flex-1 gap-3 rounded-lg border border-neutral-light dark:border-neutral-dark bg-white dark:bg-slate-800/30 p-4 flex-col hover:shadow-md transition-shadow">
                        <div class="text-primary">
                            <span class="material-symbols-outlined text-3xl">phone</span>
                        </div>
                        <div class="flex flex-col gap-1">
                            <h3 class="text-slate-800 dark:text-white text-base font-bold leading-tight">Gọi điện thoại</h3>
                            <p class="text-slate-600 dark:text-slate-300 text-sm font-normal leading-normal">Hỗ trợ 24/7</p>
                            <p class="text-primary font-semibold mt-1">1900 1234</p>
                        </div>
                    </div>
                    
                    <!-- Email -->
                    <div class="flex flex-1 gap-3 rounded-lg border border-neutral-light dark:border-neutral-dark bg-white dark:bg-slate-800/30 p-4 flex-col hover:shadow-md transition-shadow">
                        <div class="text-primary">
                            <span class="material-symbols-outlined text-3xl">mail</span>
                        </div>
                        <div class="flex flex-col gap-1">
                            <h3 class="text-slate-800 dark:text-white text-base font-bold leading-tight">Gửi Email</h3>
                            <p class="text-slate-600 dark:text-slate-300 text-sm font-normal leading-normal">Phản hồi trong 24 giờ</p>
                            <p class="text-primary font-semibold mt-1">support@kkt.com</p>
                        </div>
                    </div>
                    
                    <!-- Chat -->
                    <div class="flex flex-1 gap-3 rounded-lg border border-neutral-light dark:border-neutral-dark bg-white dark:bg-slate-800/30 p-4 flex-col hover:shadow-md transition-shadow">
                        <div class="text-primary">
                            <span class="material-symbols-outlined text-3xl">chat</span>
                        </div>
                        <div class="flex flex-col gap-1">
                            <h3 class="text-slate-800 dark:text-white text-base font-bold leading-tight">Chat trực tuyến</h3>
                            <p class="text-slate-600 dark:text-slate-300 text-sm font-normal leading-normal">Bắt đầu Chat</p>
                        </div>
                    </div>
                </div>
            </section>

            <!-- FAQ Section -->
            <section class="mt-10">
                <h2 class="text-slate-800 dark:text-white text-xl sm:text-[22px] font-bold leading-tight tracking-tight mb-5">
                    Các câu hỏi thường gặp
                </h2>
                <div class="space-y-3">
                    <!-- FAQ Item 1 -->
                    <details class="group rounded-lg bg-white dark:bg-slate-800/30 p-4 border border-neutral-light dark:border-neutral-dark" open>
                        <summary class="flex cursor-pointer items-center justify-between font-semibold text-slate-800 dark:text-white list-none">
                            Làm thế nào để đặt phòng khách sạn?
                            <span class="material-symbols-outlined transition-transform duration-300 group-open:rotate-180">expand_more</span>
                        </summary>
                        <p class="mt-3 text-sm text-slate-600 dark:text-slate-300">
                            Bạn có thể dễ dàng đặt phòng bằng cách sử dụng thanh tìm kiếm trên trang chủ của chúng tôi. Chỉ cần nhập điểm đến, ngày nhận phòng và trả phòng, và số lượng khách, sau đó nhấp vào "Tìm kiếm".
                        </p>
                    </details>
                    
                    <!-- FAQ Item 2 -->
                    <details class="group rounded-lg bg-white dark:bg-slate-800/30 p-4 border border-neutral-light dark:border-neutral-dark">
                        <summary class="flex cursor-pointer items-center justify-between font-semibold text-slate-800 dark:text-white list-none">
                            Tôi có thể thay đổi ngày đặt phòng không?
                            <span class="material-symbols-outlined transition-transform duration-300 group-open:rotate-180">expand_more</span>
                        </summary>
                        <p class="mt-3 text-sm text-slate-600 dark:text-slate-300">
                            Có, bạn có thể thay đổi ngày đặt phòng của mình tùy thuộc vào chính sách của khách sạn. Vui lòng truy cập mục "Lịch sử đặt phòng" và chọn booking cần thay đổi.
                        </p>
                    </details>
                    
                    <!-- FAQ Item 3 -->
                    <details class="group rounded-lg bg-white dark:bg-slate-800/30 p-4 border border-neutral-light dark:border-neutral-dark">
                        <summary class="flex cursor-pointer items-center justify-between font-semibold text-slate-800 dark:text-white list-none">
                            Chính sách hủy phòng là gì?
                            <span class="material-symbols-outlined transition-transform duration-300 group-open:rotate-180">expand_more</span>
                        </summary>
                        <p class="mt-3 text-sm text-slate-600 dark:text-slate-300">
                            Chính sách hủy phòng khác nhau tùy theo từng khách sạn và loại phòng bạn đã chọn. Thông tin chi tiết về chính sách hủy sẽ được hiển thị trong quá trình đặt phòng và trong thông tin booking của bạn.
                        </p>
                    </details>

                    <!-- FAQ Item 4 -->
                    <details class="group rounded-lg bg-white dark:bg-slate-800/30 p-4 border border-neutral-light dark:border-neutral-dark">
                        <summary class="flex cursor-pointer items-center justify-between font-semibold text-slate-800 dark:text-white list-none">
                            Phương thức thanh toán nào được chấp nhận?
                            <span class="material-symbols-outlined transition-transform duration-300 group-open:rotate-180">expand_more</span>
                        </summary>
                        <p class="mt-3 text-sm text-slate-600 dark:text-slate-300">
                            Hiện tại, chúng tôi chấp nhận thanh toán tại quầy khi check-in. Các phương thức thanh toán trực tuyến khác đang được phát triển.
                        </p>
                    </details>
                </div>
            </section>
        </div>

        <!-- Contact Form -->
        <section class="mt-12">
            <div class="bg-white/50 dark:bg-slate-800/50 backdrop-blur-sm rounded-xl p-4 sm:p-8 border border-neutral-light dark:border-neutral-dark shadow-lg">
                <div class="max-w-2xl mx-auto">
                    <h2 class="text-slate-800 dark:text-white text-xl sm:text-[22px] font-bold leading-tight tracking-tight mb-1 text-center">
                        Gửi yêu cầu hỗ trợ
                    </h2>
                    <p class="text-slate-600 dark:text-slate-300 text-sm text-center mb-6">
                        Điền vào biểu mẫu dưới đây và chúng tôi sẽ liên hệ lại với bạn sớm nhất.
                    </p>
                    
                    <form class="space-y-5" action="#" method="POST">
                        @csrf
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                            <div>
                                <label class="block font-medium text-slate-700 dark:text-slate-300 text-sm mb-1.5" for="name">
                                    Họ và Tên <span class="text-red-500">*</span>
                                </label>
                                <input 
                                    class="w-full rounded-lg border border-neutral-light dark:border-neutral-dark bg-white dark:bg-slate-800 text-slate-900 dark:text-white placeholder:text-slate-500 dark:placeholder:text-slate-400 focus:ring-primary/50 focus:border-primary px-4 py-2" 
                                    id="name" 
                                    name="name"
                                    placeholder="Nhập họ và tên của bạn" 
                                    type="text"
                                    required
                                />
                            </div>
                            <div>
                                <label class="block font-medium text-slate-700 dark:text-slate-300 text-sm mb-1.5" for="email">
                                    Email <span class="text-red-500">*</span>
                                </label>
                                <input 
                                    class="w-full rounded-lg border border-neutral-light dark:border-neutral-dark bg-white dark:bg-slate-800 text-slate-900 dark:text-white placeholder:text-slate-500 dark:placeholder:text-slate-400 focus:ring-primary/50 focus:border-primary px-4 py-2" 
                                    id="email" 
                                    name="email"
                                    placeholder="Nhập địa chỉ email" 
                                    type="email"
                                    required
                                />
                            </div>
                        </div>
                        <div>
                            <label class="block font-medium text-slate-700 dark:text-slate-300 text-sm mb-1.5" for="subject">
                                Chủ đề <span class="text-red-500">*</span>
                            </label>
                            <input 
                                class="w-full rounded-lg border border-neutral-light dark:border-neutral-dark bg-white dark:bg-slate-800 text-slate-900 dark:text-white placeholder:text-slate-500 dark:placeholder:text-slate-400 focus:ring-primary/50 focus:border-primary px-4 py-2" 
                                id="subject" 
                                name="subject"
                                placeholder="Chủ đề tin nhắn của bạn" 
                                type="text"
                                required
                            />
                        </div>
                        <div>
                            <label class="block font-medium text-slate-700 dark:text-slate-300 text-sm mb-1.5" for="message">
                                Nội dung tin nhắn <span class="text-red-500">*</span>
                            </label>
                            <textarea 
                                class="w-full rounded-lg border border-neutral-light dark:border-neutral-dark bg-white dark:bg-slate-800 text-slate-900 dark:text-white placeholder:text-slate-500 dark:placeholder:text-slate-400 focus:ring-primary/50 focus:border-primary px-4 py-2" 
                                id="message" 
                                name="message"
                                placeholder="Nội dung bạn cần hỗ trợ..." 
                                rows="4"
                                required
                            ></textarea>
                        </div>
                        <div class="flex flex-col items-center">
                            <button 
                                class="flex w-full sm:w-auto min-w-[120px] cursor-pointer items-center justify-center gap-2 overflow-hidden rounded-lg h-12 px-5 bg-primary text-white text-base font-bold tracking-[0.015em] hover:opacity-90 transition-opacity" 
                                type="submit"
                            >
                                <span class="material-symbols-outlined">send</span>
                                <span class="truncate">Gửi</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </section>
    </div>
</main>
@endsection
