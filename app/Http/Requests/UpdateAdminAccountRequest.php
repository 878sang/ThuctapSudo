<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateAdminAccountRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $adminId = $this->route('id');

        return [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:admins,email,' . $adminId,
            'phone' => 'nullable|string|max:20|regex:/^0[0-9]{9}$/',
            'password' => 'nullable|string|min:6',
            'role' => 'required|string|in:super_admin,staff',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Họ và tên là bắt buộc.',
            'email.required' => 'Email là bắt buộc.',
            'email.email' => 'Email không đúng định dạng.',
            'email.unique' => 'Email này đã được sử dụng.',
            'password.min' => 'Mật khẩu phải có ít nhất 6 ký tự.',
            'role.required' => 'Vai trò là bắt buộc.',
            'role.in' => 'Vai trò chọn không hợp lệ.',
            'phone.regex' => 'Số điện thoại không hợp lệ.',
        ];
    }
}
