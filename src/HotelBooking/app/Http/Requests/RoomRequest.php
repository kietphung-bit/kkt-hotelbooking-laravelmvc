<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use App\Models\Room;

class RoomRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'floor_num' => 'required|integer|min:1|max:50',
            'room_type_id' => 'required|exists:room_types,RoomTypeID',
            'current_price' => 'nullable|numeric|min:0',
            'max_capacity' => 'nullable|integer|min:1|max:20',
            'room_status' => [
                'required',
                Rule::in([Room::STATUS_AVAILABLE, Room::STATUS_OCCUPIED, Room::STATUS_MAINTENANCE])
            ]
        ];
    }

    public function messages(): array
    {
        return [
            'floor_num.required' => 'Số tầng là bắt buộc.',
            'floor_num.integer' => 'Số tầng phải là số nguyên.',
            'floor_num.min' => 'Số tầng phải lớn hơn 0.',
            'floor_num.max' => 'Số tầng không được quá 50.',
            'room_type_id.required' => 'Loại phòng là bắt buộc.',
            'room_type_id.exists' => 'Loại phòng không tồn tại.',
            'current_price.numeric' => 'Giá phòng phải là số.',
            'current_price.min' => 'Giá phòng không được âm.',
            'max_capacity.integer' => 'Sức chứa tối đa phải là số nguyên.',
            'max_capacity.min' => 'Sức chứa tối đa phải lớn hơn 0.',
            'max_capacity.max' => 'Sức chứa tối đa không được quá 20.',
            'room_status.required' => 'Trạng thái phòng là bắt buộc.',
            'room_status.in' => 'Trạng thái phòng không hợp lệ.',
        ];
    }
}