<?php

namespace App\Http\Requests\client\voucher;

use Illuminate\Foundation\Http\FormRequest;

class CheckRequest extends FormRequest
{
    public function authorize()
    {
        return true; // Cho phép tất cả người dùng gửi request này, có thể sửa thành logic phân quyền nếu cần
    }

    public function rules()
    {
        return [
            'code' => 'required|string|exists:vouchers,code', // Kiểm tra voucher có tồn tại trong DB
        ];
    }

    public function messages()
    {
        return [
            'code.required' => 'Mã voucher không được để trống.',
            'code.string' => 'Mã voucher phải là một chuỗi ký tự.',
            'code.exists' => 'Mã voucher không tồn tại trong hệ thống.',
        ];
    }
}
