<?php

namespace App\Http\Requests\client\profile;

use Illuminate\Foundation\Http\FormRequest;

class WithdrawRequest extends FormRequest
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
     */
    public function rules(): array
    {
        return [
            'fullname' => 'required|string|max:255',
            'bank' => 'required|string|max:255',
            'account' => 'required|string|max:50',
            'balance' => 'required|numeric|min:0.01',
            'note' => 'nullable|string',
        ];
    }

    /**
     * Get the error messages for the defined validation rules.
     */
    public function messages(): array
    {
        return [
            'fullname.required' => 'Họ và tên là bắt buộc.',
            'fullname.string' => 'Họ và tên phải là chuỗi ký tự.',
            'fullname.max' => 'Họ và tên không được vượt quá 255 ký tự.',
            'bank.required' => 'Ngân hàng là bắt buộc.',
            'bank.string' => 'Ngân hàng phải là chuỗi ký tự.',
            'bank.max' => 'Ngân hàng không được vượt quá 255 ký tự.',
            'account.required' => 'Số tài khoản là bắt buộc.',
            'account.string' => 'Số tài khoản phải là chuỗi ký tự.',
            'account.max' => 'Số tài khoản không được vượt quá 50 ký tự.',
            'balance.required' => 'Số tiền rút là bắt buộc.',
            'balance.numeric' => 'Số tiền rút phải là số.',
            'balance.min' => 'Số tiền rút phải lớn hơn 0.',
            'note.string' => 'Ghi chú phải là chuỗi ký tự.',
        ];
    }
}