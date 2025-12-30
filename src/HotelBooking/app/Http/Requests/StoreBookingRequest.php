<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBookingRequest extends FormRequest
{
    /**
     * Xác thực nếu người dùng được phép thực hiện yêu cầu này.
     */
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->role && auth()->user()->role->RoleCode === 'CUS';
    }

    /**
     * Trả về các quy tắc xác thực áp dụng cho yêu cầu.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'room_id' => 'required|integer|exists:rooms,RoomID',
            'checkin_date' => 'required|date|after_or_equal:today',
            'checkout_date' => 'required|date|after:checkin_date',
            'customer_number' => 'required|integer|min:1|max:10',
            'payment_method' => 'required|in:Tại quầy,Thẻ ghi nợ,Thẻ tín dụng,Ví điện tử',
        ];
    }

    /**
     * Trả về các thông báo lỗi xác thực.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'room_id.required' => 'Vui lòng chọn phòng.',
            'room_id.exists' => 'Phòng không tồn tại.',
            'checkin_date.required' => 'Vui lòng chọn ngày nhận phòng.',
            'checkin_date.after_or_equal' => 'Ngày nhận phòng không thể là ngày trong quá khứ.',
            'checkout_date.required' => 'Vui lòng chọn ngày trả phòng.',
            'checkout_date.after' => 'Ngày trả phòng phải sau ngày nhận phòng.',
            'customer_number.required' => 'Vui lòng nhập số lượng khách.',
            'customer_number.min' => 'Số lượng khách tối thiểu là 1.',
            'customer_number.max' => 'Số lượng khách tối đa là 10.',
            'payment_method.required' => 'Vui lòng chọn phương thức thanh toán.',
            'payment_method.in' => 'Phương thức thanh toán không hợp lệ.',
        ];
    }

    /**
     * Trả về dữ liệu đã được xác thực với ánh xạ trường phù hợp
     */
    public function getBookingData(): array
    {
        $validated = $this->validated();
        
        return [
            'room_id' => $validated['room_id'],
            'checkin_date' => $validated['checkin_date'],
            'checkout_date' => $validated['checkout_date'],
            'customer_number' => $validated['customer_number'],
            'payment_method' => $validated['payment_method'], // Bây giờ là bắt buộc, không cần mặc định
        ];
    }
}