<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UserRequest;
use App\Models\User;
use App\Models\Role;
use App\Services\UserService;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    protected $userService;

    public function __construct(UserService $userService)
    {
        $this->userService = $userService;
    }
    public function index()
    {
        $users = User::with('role')->orderBy('UserID', 'asc')->get();
        return view('admin.users.index', compact('users'));
    }

    public function create()
    {
        $roles = Role::all();
        return view('admin.users.create', compact('roles'));
    }

    public function store(UserRequest $request)
    {
        try {
            $this->userService->createUser($request->validated());
            
            return redirect()->route('admin.users.index')
                ->with('success', 'Tạo người dùng thành công! Mật khẩu mặc định: P@ssword!');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Có lỗi xảy ra khi tạo người dùng.')
                ->withInput();
        }
    }

    public function show(User $user)
    {
        return view('admin.users.show', compact('user'));
    }

    public function edit(User $user)
    {
        $roles = Role::all();
        return view('admin.users.edit', compact('user', 'roles'));
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'fullname' => 'required|string|max:100',
            'email' => ['required', 'email', Rule::unique('users', 'UserEmail')->ignore($user->UserID, 'UserID')],
            'gender' => 'required|in:Nam,Nữ,Khác',
            'role_id' => 'required|exists:roles,RoleID',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'birth_date' => 'nullable|date'
        ]);

        $updateData = [
            'UserGender' => $request->gender,
            'UserPhone' => $request->phone,
            'UserAddress' => $request->address,
            'UserBirthDate' => $request->birth_date,
            'RoleID' => $request->role_id
        ];

        // Nghiệp vụ: không cập nhật tên/email cho người dùng Google
        if (!$user->is_google_user) {
            $updateData['UserName'] = $request->fullname;
            $updateData['UserEmail'] = $request->email;
        }

        $user->update($updateData);

        return redirect()->route('admin.users.index')->with('success', 'Cập nhật người dùng thành công!');
    }

    public function destroy(User $user)
    {
        $user->delete();
        return redirect()->route('admin.users.index')->with('success', 'Xóa người dùng thành công!');
    }

    public function resetPassword(User $user)
    {
        // Nghiệp vụ: không reset mật khẩu cho người dùng Google
        if ($user->is_google_user) {
            return redirect()->back()->with('error', 'Không thể reset mật khẩu cho tài khoản Google!');
        }

        $user->update([
            'UserPassword' => Hash::make('P@ssword!'),
            'password_changed' => false
        ]);

        return redirect()->route('admin.users.index')
            ->with('success', 'Reset mật khẩu thành công! Mật khẩu mới: P@ssword!');
    }

    public function resetAvatar(User $user)
    {
        try {
            // Nghiệp vụ: sử dụng UserService để đặt lại ảnh đại diện
            app(UserService::class)->resetAvatar($user);
            
            return redirect()->route('admin.users.index')
                ->with('success', 'Đã đặt lại ảnh đại diện về mặc định cho người dùng ' . $user->UserName . '!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Có lỗi xảy ra khi đặt lại ảnh đại diện: ' . $e->getMessage());
        }
    }
}