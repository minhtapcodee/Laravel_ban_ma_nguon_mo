<?php

namespace App\Http\Requests\admin\bank;

use Illuminate\Foundation\Http\FormRequest;

class AddRequest extends FormRequest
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
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:255|unique:bank',
            'account_number' => 'required|string|max:255',
            'account_name' => 'required|string|max:255',
            'address' => 'required|string|max:255',
            'note' => 'required|string|max:255',
            'status' => 'required|in:active,lock'
        ];
    }


    public function messages(): array
    {
        return [
            'name.required' => 'Tên ngân hàng là bắt buộc.',
            'code.required' => 'Mã ngân hàng là bắt buộc.',
            'code.unique' => 'Mã ngân hàng đã tồn tại',
            'account_number.required' => 'Số tài khoản là bắt buộc.',
            'account_name.required' => 'Tên tài khoản là bắt buộc.',
            'address.required' => 'Chi nhánh là bắt buộc.',
            'note.required' => 'Nội dung là bắt buộc.',
            'status.required' => 'Vui lòng chọn trạng thái.',
            'status.in' => 'Trạng thái không hợp lệ.',
        ];
    }
}
