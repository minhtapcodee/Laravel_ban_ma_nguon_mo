<?php

namespace App\Http\Requests\client\product;

use Illuminate\Foundation\Http\FormRequest;

class OrdersRequest extends FormRequest
{
    public function authorize()
    {
        return true; // Cho phép tất cả người dùng gửi request này, có thể sửa thành logic phân quyền nếu cần
    }

    public function rules()
    {
        return [
            'voucher' => 'nullable|string|exists:vouchers,code', // Cho phép voucher bỏ trống, nếu có thì kiểm tra tồn tại trong DB
        ];
    }

    public function messages()
    {
        return [
            'voucher.string' => 'Mã voucher phải là một chuỗi ký tự.',
            'voucher.exists' => 'Mã voucher không tồn tại trong hệ thống.',
        ];
    }
}
