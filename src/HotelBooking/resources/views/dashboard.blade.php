@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="dashboard-container">
    <h2>Chào mừng, {{ $user->FullName }}!</h2>

    @if(session('password_change_required'))
        <div class="alert alert-warning">
            <strong>Thông báo:</strong> 
            @if($user->is_google_user)
                Vì bạn đăng nhập bằng Google lần đầu, vui lòng đổi mật khẩu để bảo mật tài khoản.
            @else
                Tài khoản của bạn được tạo bởi admin với mật khẩu mặc định. Vui lòng đổi mật khẩu để bảo mật tài khoản.
            @endif
        </div>
    @endif

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="user-info">
        <h3>Thông tin tài khoản:</h3>
        
        @if($user->Avatar)
            <div style="margin-bottom: 15px;">
                <strong>Avatar:</strong><br>
                <img src="{{ $user->is_google_user ? $user->Avatar : asset($user->Avatar) }}" 
                     alt="Avatar" class="img-thumbnail" 
                     style="max-width: 100px; max-height: 100px; border-radius: 50%;">
            </div>
        @endif
        
        <div><strong>Mã người dùng:</strong> {{ $user->UserCode }}</div>
        <div><strong>Họ và tên:</strong> {{ $user->FullName }}</div>
        <div><strong>Email:</strong> {{ $user->Email }}</div>
        <div><strong>Giới tính:</strong> {{ $user->Gender }}</div>
        <div><strong>Quyền:</strong> {{ $user->role->RoleName }}</div>
        <!-- <div><strong>Loại tài khoản:</strong> {{ $user->is_google_user ? 'Tài khoản Google' : 'Tài khoản thường' }}</div> -->
    </div>

    @if(!$user->password_changed)
        <div class="password-form">
            <h3>Đổi mật khẩu</h3>
            <form method="POST" action="{{ route('change.password') }}">
                @csrf
                <input type="password" class="input" name="new_password" placeholder="Mật khẩu mới" required>
                @error('new_password')
                    <div class="error">{{ $message }}</div>
                @enderror
                
                <input type="password" class="input" name="new_password_confirmation" placeholder="Xác nhận mật khẩu mới" required>
                
                <button type="submit" class="btn-login">Đổi mật khẩu</button>
            </form>
        </div>
    @endif

    <div style="margin-top: 30px;">
        <a href="{{ route('logout') }}" class="btn-login" style="display: inline-block; text-decoration: none; width: auto; padding: 12px 24px;">Đăng xuất</a>
    </div>
</div>
@endsection