<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\BookingDetail;
use App\Models\User;
use App\Models\Room;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class BookingService
{
    /**
     * Khởi tạo mã đặt phòng duy nhất (DD + 8 chữ số ngẫu nhiên)
     */
    public function generateBookingCode(): string
    {
        do {
            $randomNumber = str_pad(mt_rand(0, 99999999), 8, '0', STR_PAD_LEFT);
            $bookingCode = 'DD' . $randomNumber;
        } while (Booking::where('BookingCode', $bookingCode)->exists());
        
        return $bookingCode;
    }

    /**
     * Tạo đặt phòng mới cho khách hàng (đơn giản cho đặt phòng một phòng)
     *
     * @param User $user
     * @param array $data
     * @return Booking
     * @throws \Exception
     */
    public function createClientBooking(User $user, array $data): Booking
    {
        return DB::transaction(function () use ($user, $data) {
            // Bước 1: Xác thực trạng thái phòng
            $room = Room::findOrFail($data['room_id']);
            
            if ($room->RoomStatus !== Room::STATUS_AVAILABLE) {
                throw new \Exception('Phòng này hiện không khả dụng.');
            }

            // Bước 2: Kiểm tra trùng lặp đặt phòng
            $checkInDate = Carbon::parse($data['checkin_date']);
            $checkOutDate = Carbon::parse($data['checkout_date']);
            
            $hasOverlap = BookingDetail::where('RoomID', $room->RoomID)
                ->where(function ($query) use ($checkInDate, $checkOutDate) {
                    $query->where('CheckinDate', '<', $checkOutDate)
                          ->where('CheckoutDate', '>', $checkInDate);
                })
                ->exists();

            if ($hasOverlap) {
                throw new \Exception('Phòng đã được đặt trong thời gian này.');
            }

            // Bước 3: Tính toán giá
            $nights = $checkInDate->diffInDays($checkOutDate);
            $totalPrice = $nights * $room->CurrentPrice;

            // Bước 4: Tạo bản ghi đặt phòng
            $booking = Booking::create([
                'BookingCode' => $this->generateBookingCode(),
                'BookingDate' => now()->toDateString(),
                'TotalPrice' => $totalPrice,
                'PaymentMethod' => $data['payment_method'], // Sử dụng phương thức thanh toán được cung cấp
                'PaymentDate' => null, // Sẽ được đặt khi thanh toán hoàn tất
                'BookingStatus' => Booking::STATUS_BOOKED,
                'UserID' => $user->UserID,
            ]);

            // Bước 5: Tạo bản ghi chi tiết đặt phòng
            BookingDetail::create([
                'BookingID' => $booking->BookingID,
                'RoomID' => $room->RoomID,
                'CustomerNumber' => $data['customer_number'],
                'CheckinDate' => $data['checkin_date'],
                'CheckoutDate' => $data['checkout_date'],
                'UnitPrice' => $room->CurrentPrice,
            ]);

            // Bước 6: Cập nhật trạng thái phòng thành đã được đặt
            $room->update(['RoomStatus' => Room::STATUS_OCCUPIED]);

            return $booking->load('bookingDetails.room');
        });
    }

    /**
     * Tạo đặt phòng mới với chi tiết
     */
    public function createBooking(array $bookingData, array $bookingDetails): Booking
    {
        $booking = Booking::create([
            'BookingCode' => $this->generateBookingCode(),
            'BookingDate' => $bookingData['booking_date'] ?? Carbon::now(),
            'TotalPrice' => $bookingData['total_price'],
            'PaymentMethod' => $bookingData['payment_method'],
            'PaymentDate' => $bookingData['payment_date'] ?? null,
            'BookingStatus' => $bookingData['booking_status'] ?? Booking::STATUS_BOOKED,
            'UserID' => $bookingData['user_id'],
        ]);

        // Tạo chi tiết đặt phòng
        foreach ($bookingDetails as $detail) {
            $booking->bookingDetails()->create([
                'RoomID' => $detail['room_id'],
                'CustomerNumber' => $detail['customer_number'],
                'CheckinDate' => $detail['checkin_date'],
                'CheckoutDate' => $detail['checkout_date'],
                'UnitPrice' => $detail['unit_price'],
            ]);
        }

        return $booking->load('bookingDetails');
    }

    /**
     * Tính tổng giá dựa trên chi tiết đặt phòng
     */
    public function calculateTotalPrice(array $bookingDetails): float
    {
        $total = 0;

        foreach ($bookingDetails as $detail) {
            $checkinDate = Carbon::parse($detail['checkin_date']);
            $checkoutDate = Carbon::parse($detail['checkout_date']);
            $days = $checkinDate->diffInDays($checkoutDate);
            $total += $days * $detail['unit_price'];
        }

        return $total;
    }

    /**
     * Thay đổi trạng thái đặt phòng
     */
    public function changeBookingStatus(Booking $booking, string $status): bool
    {
        $validStatuses = [
            Booking::STATUS_BOOKED,
            Booking::STATUS_PAID
        ];

        if (!in_array($status, $validStatuses)) {
            return false;
        }

        $updateData = ['BookingStatus' => $status];
        
        // Đặt ngày thanh toán khi được đánh dấu là đã thanh toán
        if ($status === Booking::STATUS_PAID && !$booking->PaymentDate) {
            $updateData['PaymentDate'] = Carbon::now();
        }

        $booking->update($updateData);
        
        return true;
    }

    /**
     * Lấy danh sách đặt phòng với các bộ lọc
     */
    public function getBookingsWithFilters(array $filters = [])
    {
        $query = Booking::with(['user', 'bookingDetails.room.roomType']);

        if (isset($filters['user_id'])) {
            $query->where('UserID', $filters['user_id']);
        }

        if (isset($filters['booking_status'])) {
            $query->where('BookingStatus', $filters['booking_status']);
        }

        if (isset($filters['booking_date_from'])) {
            $query->whereDate('BookingDate', '>=', $filters['booking_date_from']);
        }

        if (isset($filters['booking_date_to'])) {
            $query->whereDate('BookingDate', '<=', $filters['booking_date_to']);
        }

        return $query->orderBy('BookingDate', 'desc')
                    ->orderBy('BookingID', 'desc')
                    ->get();
    }

    /**
     * Lấy đặt phòng theo ID với các quan hệ cần thiết
     * Được sử dụng để kiểm tra ủy quyền trước khi hiển thị chi tiết đặt phòng
     *
     * @param int $id
     * @return Booking|null
     */
    public function getBookingById($id): ?Booking
    {
        return Booking::with(['user', 'bookingDetails.room.roomType'])
            ->where('BookingID', $id)
            ->first();
    }

    /**
     * Hủy đặt phòng
     * Chỉ các đặt phòng có trạng thái 'Đã đặt' mới có thể bị hủy
     *
     * @param Booking $booking
     * @return bool
     * @throws \Exception
     */
    public function cancelBooking(Booking $booking): bool
    {
        return DB::transaction(function () use ($booking) {
            // Kiểm tra xem đặt phòng có thể bị hủy không
            if ($booking->BookingStatus !== Booking::STATUS_BOOKED) {
                throw new \Exception('Chỉ có thể hủy đặt phòng đang ở trạng thái "Đã đặt".');
            }

            // Kiểm tra xem ngày nhận phòng đã qua chưa
            $checkInDate = $booking->bookingDetails->min('CheckinDate');
            if ($checkInDate && Carbon::parse($checkInDate)->isPast()) {
                throw new \Exception('Không thể hủy đặt phòng đã qua ngày check-in.');
            }

            // Cập nhật trạng thái đặt phòng thành đã hủy
            $booking->update([
                'BookingStatus' => Booking::STATUS_CANCELLED
            ]);

            // Cập nhật trạng thái phòng trở lại sẵn có
            foreach ($booking->bookingDetails as $detail) {
                $room = $detail->room;
                if ($room && $room->RoomStatus === Room::STATUS_OCCUPIED) {
                    $room->update(['RoomStatus' => Room::STATUS_AVAILABLE]);
                }
            }

            return true;
        });
    }
}