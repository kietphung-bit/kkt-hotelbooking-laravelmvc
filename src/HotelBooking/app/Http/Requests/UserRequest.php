<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use App\Models\User;

class UserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $userId = $this->route('user') ? $this->route('user')->UserID : null;
        
        return [
            'fullname' => 'required|string|max:100',
            'email' => [
                'required',
                'email',
                Rule::unique('users', 'UserEmail')->ignore($userId, 'UserID')
            ],
            'gender' => [
                'required',
                Rule::in([User::GENDER_MALE, User::GENDER_FEMALE, User::GENDER_OTHER])
            ],
            'role_id' => 'required|exists:roles,RoleID',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'birth_date' => 'nullable|date|before:today'
        ];
    }

    public function messages(): array
    {
        return [
            'fullname.required' => 'Tên đầy đủ là bắt buộc.',
            'fullname.max' => 'Tên đầy đủ không được quá 100 ký tự.',
            'email.required' => 'Email là bắt buộc.',
            'email.email' => 'Email không đúng định dạng.',
            'email.unique' => 'Email đã tồn tại trong hệ thống.',
            'gender.required' => 'Giới tính là bắt buộc.',
            'gender.in' => 'Giới tính không hợp lệ.',
            'role_id.required' => 'Quyền người dùng là bắt buộc.',
            'role_id.exists' => 'Quyền người dùng không tồn tại.',
            'phone.max' => 'Số điện thoại không được quá 20 ký tự.',
            'birth_date.date' => 'Ngày sinh không đúng định dạng.',
            'birth_date.before' => 'Ngày sinh phải trước ngày hiện tại.',
        ];
    }
}