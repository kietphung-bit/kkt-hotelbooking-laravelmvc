<?php

namespace App\Services;

use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Hash;

class UserService
{
    /**
     * Khởi tạo mã khách hàng duy nhất (KH + 8 chữ số) cho vai trò CUS
     */
    public function generateCustomerCode(): string
    {
        do {
            $randomNumber = str_pad(mt_rand(0, 99999999), 8, '0', STR_PAD_LEFT);
            $userCode = 'KH' . $randomNumber;
        } while (User::where('UserCode', $userCode)->exists());
        
        return $userCode;
    }

    /**
     * Khởi tạo mã nhân viên duy nhất (NV + 8 chữ số) cho vai trò ADM/EMP
     */
    public function generateEmployeeCode(): string
    {
        do {
            $randomNumber = str_pad(mt_rand(0, 99999999), 8, '0', STR_PAD_LEFT);
            $userCode = 'NV' . $randomNumber;
        } while (User::where('UserCode', $userCode)->exists());
        
        return $userCode;
    }

    /**
     * Tạo người dùng mới với việc khởi tạo mã phù hợp
     */
    public function createUser(array $data): User
    {
        $role = Role::findOrFail($data['role_id']);
        
        // Khởi tạo mã người dùng phù hợp dựa trên vai trò
        $userCode = ($role->RoleCode === 'CUS') 
            ? $this->generateCustomerCode() 
            : $this->generateEmployeeCode();

        return User::create([
            'UserCode' => $userCode,
            'UserName' => $data['fullname'],
            'UserEmail' => $data['email'],
            'UserPassword' => Hash::make($data['password'] ?? 'P@ssword!'),
            'UserGender' => $data['gender'],
            'UserPhone' => $data['phone'] ?? null,
            'UserAddress' => $data['address'] ?? null,
            'UserBirthDate' => $data['birth_date'] ?? null,
            'AvatarURL' => $data['avatar_url'] ?? '/images/users/default.png',
            'RoleID' => $data['role_id'],
            'is_google_user' => $data['is_google_user'] ?? false,
            'password_changed' => $data['password_changed'] ?? false,
        ]);
    }

    /**
     * Cập nhật người dùng trong khi giữ nguyên các quy tắc nghiệp vụ (ví dụ: hạn chế người dùng Google)
     */
    public function updateUser(User $user, array $data): User
    {
        $updateData = [
            'UserGender' => $data['gender'],
            'UserPhone' => $data['phone'] ?? null,
            'UserAddress' => $data['address'] ?? null,
            'UserBirthDate' => $data['birth_date'] ?? null,
            'RoleID' => $data['role_id'],
        ];

        // Giữ nguyên quy tắc nghiệp vụ: không cập nhật tên/email cho người dùng Google
        if (!$user->is_google_user) {
            $updateData['UserName'] = $data['fullname'];
            $updateData['UserEmail'] = $data['email'];
        }

        $user->update($updateData);
        
        return $user->fresh();
    }

    /**
     * Đặt lại mật khẩu người dùng với kiểm tra quy tắc nghiệp vụ
     */
    public function resetPassword(User $user, string $newPassword = 'P@ssword!'): bool
    {
        // Giữ nguyên quy tắc nghiệp vụ: không thể đặt lại mật khẩu cho người dùng Google
        if ($user->is_google_user) {
            return false;
        }

        $user->update([
            'UserPassword' => Hash::make($newPassword),
            'password_changed' => false // Buộc thay đổi mật khẩu khi đăng nhập lần sau
        ]);

        return true;
    }

    /**
     * Cập nhật avatar người dùng với quy tắc nghiệp vụ
     * Quy tắc đặt tên file: {UserCode}_{timestamp}.{extension}
     * 
     * @param User $user
     * @param \Illuminate\Http\UploadedFile $file
     * @return User
     */
    public function updateAvatar(User $user, $file): User
    {
        // Xóa avatar cũ nếu không phải là mặc định
        if ($user->AvatarURL && $user->AvatarURL !== '/images/users/default.png') {
            $oldPath = public_path($user->AvatarURL);
            if (file_exists($oldPath)) {
                unlink($oldPath);
            }
        }

        // Khởi tạo tên file mới theo quy tắc nghiệp vụ: {UserCode}_{timestamp}.{extension}
        $timestamp = time();
        $extension = $file->getClientOriginalExtension();
        $filename = "{$user->UserCode}_{$timestamp}.{$extension}";

        // Lưu file vào public/images/users/
        $file->move(public_path('images/users'), $filename);

        // Cập nhật bản ghi trong cơ sở dữ liệu
        $user->update([
            'AvatarURL' => '/images/users/' . $filename
        ]);

        return $user->fresh();
    }

    /**
     * Reset avatar người dùng về mặc định
     * Quy tắc nghiệp vụ: Chỉ admin mới có thể đặt lại avatar về mặc định
     * 
     * @param User $user
     * @return User
     */
    public function resetAvatar(User $user): User
    {
        // Xóa avatar hiện tại nếu không phải là mặc định
        if ($user->AvatarURL && $user->AvatarURL !== '/images/users/default.png') {
            $oldPath = public_path($user->AvatarURL);
            if (file_exists($oldPath)) {
                unlink($oldPath);
            }
        }

        // Đặt lại về mặc định
        $user->update([
            'AvatarURL' => '/images/users/default.png'
        ]);

        return $user->fresh();
    }
}