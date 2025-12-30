<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Models\Booking;
use Illuminate\Validation\Rule;

class BookingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'user_id' => 'required|exists:users,UserID',
            'room_ids' => 'required|array|min:1',
            'room_ids.*' => 'exists:rooms,RoomID',
            'checkin_date' => 'required|date|after_or_equal:today',
            'checkout_date' => 'required|date|after:checkin_date',
            'customer_number' => 'required|integer|min:1',
            'payment_method' => [
                'required',
                Rule::in([
                    Booking::PAYMENT_CASH,
                    Booking::PAYMENT_DEBIT,
                    Booking::PAYMENT_CREDIT,
                    Booking::PAYMENT_EWALLET
                ])
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'user_id.required' => 'Khách hàng là bắt buộc.',
            'user_id.exists' => 'Khách hàng không tồn tại.',
            'room_ids.required' => 'Phòng là bắt buộc.',
            'room_ids.array' => 'Phòng phải là danh sách.',
            'room_ids.min' => 'Phải chọn ít nhất 1 phòng.',
            'room_ids.*.exists' => 'Phòng không tồn tại.',
            'checkin_date.required' => 'Ngày nhận phòng là bắt buộc.',
            'checkin_date.date' => 'Ngày nhận phòng không đúng định dạng.',
            'checkin_date.after_or_equal' => 'Ngày nhận phòng phải từ hôm nay trở đi.',
            'checkout_date.required' => 'Ngày trả phòng là bắt buộc.',
            'checkout_date.date' => 'Ngày trả phòng không đúng định dạng.',
            'checkout_date.after' => 'Ngày trả phòng phải sau ngày nhận phòng.',
            'customer_number.required' => 'Số lượng khách là bắt buộc.',
            'customer_number.integer' => 'Số lượng khách phải là số nguyên.',
            'customer_number.min' => 'Số lượng khách phải lớn hơn 0.',
            'payment_method.required' => 'Phương thức thanh toán là bắt buộc.',
            'payment_method.in' => 'Phương thức thanh toán không hợp lệ.',
        ];
    }
}