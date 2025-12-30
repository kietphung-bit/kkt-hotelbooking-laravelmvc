<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EmployeeMiddleware
{
    /**
     * Xử lý một yêu cầu đến.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Kiểm tra nếu người dùng chưa đăng nhập
        if (!auth()->check()) {
            return redirect()->route('login')->with('error', 'Vui lòng đăng nhập để tiếp tục.');
        }

        // Lấy vai trò người dùng
        $user = auth()->user();
        $userRole = $user->role?->RoleCode;

        // Kiểm tra nếu người dùng có vai trò EMP
        if ($userRole !== 'EMP') {
            abort(403, 'Bạn không có quyền truy cập trang này. Chỉ nhân viên mới được phép.');
        }

        return $next($request);
    }
}