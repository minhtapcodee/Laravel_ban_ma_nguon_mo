<?php

namespace App\Http\Requests\client\profile;

use Illuminate\Foundation\Http\FormRequest;

class ReviewRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Hoặc thêm logic kiểm tra quyền nếu cần
    }

    public function rules(): array
    {
        return [
            'rating' => 'required|integer|min:1|max:5',
            'note'   => 'nullable|string|max:1000',
        ];
    }

    public function messages(): array
    {
        return [
            'rating.required' => 'Vui lòng chọn số sao đánh giá.',
            'rating.integer'  => 'Số sao phải là số nguyên.',
            'rating.min'      => 'Số sao tối thiểu là 1.',
            'rating.max'      => 'Số sao tối đa là 5.',
            'note.max'        => 'Nhận xét không được vượt quá 1000 ký tự.',
        ];
    }
}
