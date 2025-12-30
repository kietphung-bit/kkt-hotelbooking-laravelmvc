<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Role;
use App\Services\UserService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Laravel\Socialite\Facades\Socialite;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $user = User::with('role')->where('UserEmail', $request->email)->first();

        if ($user && Hash::check($request->password, $user->UserPassword)) {
            Auth::login($user);
            
            // Kiểm tra admin/employee để chuyển hướng đến dashboard tương ứng
            if ($user->role) {
                if ($user->role->RoleCode == 'ADM') {
                    return redirect()->route('admin.dashboard');
                } elseif ($user->role->RoleCode == 'EMP') {
                    return redirect()->route('employee.dashboard');
                }
            }
            
            // Kiểm tra nếu user cần đổi mật khẩu (chỉ cho khách hàng)
            if (isset($user->password_changed) && !$user->password_changed) {
                return redirect()->route('dashboard')->with('password_change_required', true);
            }
            
            return redirect()->route('home');
        }

        return back()->withErrors(['email' => 'Thông tin đăng nhập không chính xác.']);
    }

    public function register(Request $request)
    {
        $request->validate([
            'fullname' => 'required|string|max:100',
            'email' => 'required|email|unique:users,UserEmail',
            'password' => 'required|min:6|confirmed',
            'gender' => 'required|in:Nam,Nữ',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string'
        ]);

        // Trả về role khách hàng
        $customerRole = Role::where('RoleCode', 'CUS')->first();
        
        if (!$customerRole) {
            return back()->withErrors(['error' => 'Không thể tạo tài khoản khách hàng. Vui lòng thử lại sau.']);
        }

        // Nghiệp vụ: sử dụng UserService để tạo khách hàng
        $userService = new UserService();
        
        $userData = [
            'fullname' => $request->fullname,
            'email' => $request->email,
            'password' => $request->password,
            'gender' => $request->gender,
            'phone' => $request->phone,
            'address' => $request->address,
            'role_id' => $customerRole->RoleID,
            'is_google_user' => false,
            'password_changed' => true,
        ];

        try {
            $user = $userService->createUser($userData);
            Auth::login($user);
            
            return redirect()->route('dashboard')->with('success', 'Đăng ký thành công!');
        } catch (\Exception $e) {
            Log::error('Registration error: ' . $e->getMessage());
            return back()->withErrors(['error' => 'Có lỗi xảy ra trong quá trình đăng ký. Vui lòng thử lại.']);
        }
    }

    // Chuyển hướng đến Google OAuth
    public function redirectToGoogle()
    {
        // Tắt SSL verification cho development - preserve original logic
        if (config('app.env') !== 'production') {
            $guzzle = new \GuzzleHttp\Client([
                'verify' => false
            ]);
            config(['services.google.guzzle' => ['verify' => false]]);
        }

        return Socialite::driver('google')
            ->scopes(['openid', 'email', 'profile'])
            ->redirect();
    }

    // Xử lý callback từ Google
    public function handleGoogleCallback()
    {
        try {
            // Tắt SSL verification cho development - preserve original logic
            if (config('app.env') !== 'production') {
                config(['services.google.guzzle' => ['verify' => false]]);
            }

            // Lấy thông tin user từ Google với stateless để tránh session issues
            $googleUser = Socialite::driver('google')->stateless()->user();

            // Debug: Log thông tin Google user để kiểm tra
            \Log::info('Google User Data:', [
                'id' => $googleUser->id,
                'email' => $googleUser->email,
                'name' => $googleUser->name,
                'avatar' => $googleUser->avatar
            ]);

            // Kiểm tra xem Google user có đủ thông tin không - preserve validation logic
            if (!$googleUser->email || !$googleUser->id) {
                return redirect()->route('login')->with('error', 'Không thể lấy thông tin từ Google. Vui lòng thử lại.');
            }

            // Tìm user trong database theo Google ID hoặc email - chỉ cho phép khách hàng
            $user = User::with('role')->where('google_id', $googleUser->id)
                       ->orWhere('UserEmail', $googleUser->email)
                       ->first();

            if ($user) {
                // Kiểm tra nếu là admin/employee thì không cho phép Google login
                if ($user->role && in_array($user->role->RoleCode, ['ADM', 'EMP'])) {
                    return redirect()->route('login')->with('error', 'Tài khoản quản trị/nhân viên không thể đăng nhập bằng Google.');
                }
                
                // Nếu user đã tồn tại nhưng chưa có Google ID, cập nhật Google ID
                if (!$user->google_id) {
                    $user->update([
                        'google_id' => $googleUser->id,
                        'is_google_user' => true
                    ]);
                }
                
                // Đăng nhập user
                Auth::login($user);
                
                // Kiểm tra xem có cần đổi mật khẩu không (chỉ cho khách hàng Google)
                if ($user->is_google_user && !$user->password_changed) {
                    return redirect()->route('dashboard')->with('password_change_required', true);
                }
                
                return redirect()->route('dashboard');
            } else {
                // Nghiệp vụ: sử dụng UserService để tạo khách hàng Google mới
                $customerRole = Role::where('RoleCode', 'CUS')->first();
                
                if (!$customerRole) {
                    return redirect()->route('login')->with('error', 'Lỗi hệ thống: Không tìm thấy role khách hàng.');
                }
                
                try {
                    $userService = new UserService();
                    
                    $userData = [
                        'fullname' => $googleUser->name ?: 'Google User',
                        'email' => $googleUser->email,
                        'password' => uniqid(), // Random temporary password for Google users
                        'gender' => 'Khác',
                        'phone' => null,
                        'address' => null,
                        'avatar_url' => $googleUser->avatar ?: '/images/users/default.png', // Business rule: Google avatar or default
                        'role_id' => $customerRole->RoleID,
                        'is_google_user' => true,
                        'password_changed' => false, // Require password change on first login
                    ];
                    
                    $newUser = $userService->createUser($userData);
                    
                    // Cập nhật các trường liên quan đến Google
                    $newUser->update(['google_id' => $googleUser->id]);

                    Auth::login($newUser);
                    
                    // Redirect to dashboard with password change requirement
                    return redirect()->route('dashboard')->with('password_change_required', true);
                    
                } catch (\Exception $e) {
                    Log::error('Google user creation error: ' . $e->getMessage());
                    return redirect()->route('login')->with('error', 'Không thể tạo tài khoản Google. Vui lòng thử lại.');
                }
            }
        } catch (\Laravel\Socialite\Two\InvalidStateException $e) {
            // Lỗi state không hợp lệ - thường xảy ra khi refresh trang callback
            \Log::error('Google OAuth Invalid State Exception: ' . $e->getMessage());
            return redirect()->route('login')->with('error', 'Phiên đăng nhập đã hết hạn. Vui lòng thử lại.');
        } catch (\Exception $e) {
            // Xử lý lỗi khi đăng nhập Google thất bại
            \Log::error('Google OAuth Error: ' . $e->getMessage());
            return redirect()->route('login')->with('error', 'Đăng nhập Google thất bại: ' . $e->getMessage());
        }
    }

    public function logout()
    {
        Auth::logout();
        return redirect()->route('login');
    }

    public function dashboard()
    {
        $user = Auth::user();
        return view('dashboard', compact('user'));
    }

    // Xử lý đổi mật khẩu cho user Google
    public function changePassword(Request $request)
    {
        $request->validate([
            'new_password' => 'required|min:6|confirmed',
        ]);

        $user = Auth::user();
        $user->update([
            'UserPassword' => Hash::make($request->new_password), // Updated field name
            'password_changed' => true
        ]);

        return redirect()->route('dashboard')->with('success', 'Đã cập nhật mật khẩu thành công!');
    }
}