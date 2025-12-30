<?php

namespace App\Policies;

use App\Models\Booking;
use App\Models\User;

class BookingPolicy
{
    /**
     * Xác thực nếu người dùng có thể xem đặt phòng.
     * Người dùng có thể xem các đặt phòng của chính họ.
     * Quản trị viên và Nhân viên có thể xem tất cả các đặt phòng.
     */
    public function view(User $user, Booking $booking): bool
    {
        // Tải quan hệ vai trò nếu chưa được tải
        if (!$user->relationLoaded('role')) {
            $user->load('role');
        }

        // Quản trị viên và Nhân viên có thể xem tất cả các đặt phòng
        if ($user->role && in_array($user->role->RoleCode, ['ADM', 'EMP'])) {
            return true;
        }

        // Khách hàng chỉ có thể xem các đặt phòng của chính họ
        return $user->UserID === $booking->UserID;
    }

    /**
     * Xác thực nếu người dùng có thể hủy đặt phòng.
     * Chỉ chủ đặt phòng mới có thể hủy đặt phòng của họ.
     */
    public function cancel(User $user, Booking $booking): bool
    {
        // Chỉ chủ đặt phòng mới có thể hủy đặt phòng của họ
        return $user->UserID === $booking->UserID;
    }

    /**
     * Xác thực nếu người dùng có thể cập nhật đặt phòng.
     * Quản trị viên và Nhân viên có thể cập nhật đặt phòng.
     */
    public function update(User $user, Booking $booking): bool
    {
        // Tải quan hệ vai trò nếu chưa được tải
        if (!$user->relationLoaded('role')) {
            $user->load('role');
        }

        // Quản trị viên và Nhân viên có thể cập nhật đặt phòng
        return $user->role && in_array($user->role->RoleCode, ['ADM', 'EMP']);
    }
}
