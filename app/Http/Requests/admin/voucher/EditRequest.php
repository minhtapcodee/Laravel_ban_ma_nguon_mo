<?php

namespace App\Http\Requests\admin\voucher;

use Illuminate\Foundation\Http\FormRequest;

class EditRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\Rule|array|string>
     */
    public function rules()
    {
        return [
            'code'       => 'required|string|unique:vouchers,code,' . $this->id,
            'discount'   => 'required|numeric|min:0|max:100',
            'expires_at' => 'nullable|date|after:today',
            'max_uses'   => 'nullable|integer|min:1',
        ];
    }

    public function messages()
    {
        return [
            'code.required' => 'Mã giảm giá là bắt buộc.',
            'code.unique'   => 'Mã giảm giá đã tồn tại.',
            'discount.required' => 'Giá trị giảm giá là bắt buộc.',
            'expires_at.date'   => 'Ngày hết hạn phải là định dạng ngày hợp lệ.',
            'expires_at.after'  => 'Ngày hết hạn phải sau ngày hôm nay.',
            'max_uses.integer'  => 'Số lượt sử dụng tối đa phải là số nguyên.',
        ];
    }
    
}
