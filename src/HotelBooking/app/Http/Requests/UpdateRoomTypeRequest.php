<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateRoomTypeRequest extends FormRequest
{
    /**
     * Xác thực nếu người dùng được phép thực hiện yêu cầu này.
     */
    public function authorize(): bool
    {
        // Chỉ cho phép quản trị viên cập nhật loại phòng
        return auth()->check() && auth()->user()->role?->RoleCode === 'ADM';
    }

    /**
     * Trả về các quy tắc xác thực áp dụng cho yêu cầu.
     */
    public function rules(): array
    {
        return [
            'RoomTypeName' => [
                'required',
                'string',
                'max:255',
                Rule::unique('roomtypes', 'RoomTypeName')->ignore($this->route('room_type'), 'RoomTypeID')
            ],
            'BaseCapacity' => 'required|integer|min:1|max:20',
            'BasePrice' => 'required|numeric|min:0.01|max:999999999.99'
        ];
    }

    /**
     * Trả về các thông báo lỗi xác thực.
     */
    public function messages(): array
    {
        return [
            'RoomTypeName.required' => 'Tên loại phòng là bắt buộc.',
            'RoomTypeName.string' => 'Tên loại phòng phải là chuỗi ký tự.',
            'RoomTypeName.max' => 'Tên loại phòng không được quá 255 ký tự.',
            'RoomTypeName.unique' => 'Tên loại phòng đã tồn tại.',
            
            'BaseCapacity.required' => 'Sức chứa cơ bản là bắt buộc.',
            'BaseCapacity.integer' => 'Sức chứa cơ bản phải là số nguyên.',
            'BaseCapacity.min' => 'Sức chứa cơ bản phải lớn hơn 0.',
            'BaseCapacity.max' => 'Sức chứa cơ bản không được quá 20.',
            
            'BasePrice.required' => 'Giá cơ bản là bắt buộc.',
            'BasePrice.numeric' => 'Giá cơ bản phải là số.',
            'BasePrice.min' => 'Giá cơ bản phải lớn hơn 0.',
            'BasePrice.max' => 'Giá cơ bản không được quá 999,999,999.99.'
        ];
    }
}