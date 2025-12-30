@extends('admin.layout')

@section('title', 'Quản lý User')
@section('page-title', 'Quản lý User')

@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
<li class="breadcrumb-item active">Quản lý User</li>
@endsection

@section('content')
<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Danh sách người dùng</h3>
        <div class="card-tools">
          <button type="button" class="btn btn-primary btn-sm">
            <i class="fas fa-plus"></i> Thêm mới
          </button>
        </div>
      </div>
      <div class="card-body">
        <table class="table table-bordered table-striped">
          <thead>
            <tr>
              <th>ID</th>
              <th>Mã User</th>
              <th>Họ tên</th>
              <th>Email</th>
              <th>Quyền</th>
              <th>Loại tài khoản</th>
              <th>Ngày tạo</th>
              <th>Thao tác</th>
            </tr>
          </thead>
          <tbody>
            @forelse($users as $user)
            <tr>
              <td>{{ $user->UserID }}</td>
              <td>{{ $user->UserCode }}</td>
              <td>{{ $user->FullName }}</td>
              <td>{{ $user->Email }}</td>
              <td>
                <span class="badge badge-{{ $user->role->RoleCode == 'ADMIN' ? 'danger' : ($user->role->RoleCode == 'NV' ? 'warning' : 'info') }}">
                  {{ $user->role->RoleName }}
                </span>
              </td>
              <td>
                @if($user->is_google_user)
                  <span class="badge badge-success">Google</span>
                @else
                  <span class="badge badge-secondary">Thường</span>
                @endif
              </td>
              <td>{{ $user->created_at->format('d/m/Y H:i') }}</td>
              <td>
                <button class="btn btn-info btn-sm">
                  <i class="fas fa-eye"></i>
                </button>
                <button class="btn btn-warning btn-sm">
                  <i class="fas fa-edit"></i>
                </button>
                <button class="btn btn-danger btn-sm">
                  <i class="fas fa-trash"></i>
                </button>
              </td>
            </tr>
            @empty
            <tr>
              <td colspan="8" class="text-center">Không có dữ liệu</td>
            </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
@endsection