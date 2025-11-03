<?php

namespace App\Http\Requests\client\product;

use Illuminate\Foundation\Http\FormRequest;

class ReportRequest extends FormRequest
{
    /**
     * Xác định xem người dùng có quyền gửi yêu cầu này không.
     */
    public function authorize(): bool
    {
        return true; // Cho phép tất cả người dùng gửi report
    }

    /**
     * Quy tắc validate dữ liệu.
     */
    public function rules(): array
    {
        return [
            'content'   => 'required|string',
        ];
    }

    /**
     * Thông báo lỗi tùy chỉnh.
     */
    public function messages(): array
    {
        return [
            'content.required'  => 'Nội dung báo cáo không được để trống.',
        ];
    }
}
