<?php

namespace App\Http\Requests\admin\account;

use Illuminate\Foundation\Http\FormRequest;

class EditRequest extends FormRequest
{
    public function authorize()
    {
        return true; // Adjust authorization logic as needed
    }

    public function rules()
    {
        $userId = $this->id; // Lấy id của user từ request

        return [
            'fullname' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $userId,
            'phone' => 'nullable|string|max:20|unique:users,phone,' . $userId,
            'balance' => 'required|numeric|min:0',
            'role' => 'required|in:admin,member',
            'status' => 'required|in:active,lock',
        ];
    }

    public function messages()
    {
        return [
            'fullname.required' => 'Họ và tên là bắt buộc.',

            'phone.unique' => 'Số điện thoại đã tồn tại trong hệ thống.',
            'phone.string' => 'Số điện thoại phải là chuỗi ký tự.',
            'phone.max' => 'Số điện thoại không được vượt quá 20 ký tự.',

            'email.required' => 'Địa chỉ email là trường bắt buộc.',
            'email.string' => 'Địa chỉ email phải là chuỗi ký tự.',
            'email.email' => 'Địa chỉ email phải là địa chỉ email hợp lệ.',
            'email.max' => 'Địa chỉ email không được vượt quá 255 ký tự.',
            'email.unique' => 'Địa chỉ email đã tồn tại trong hệ thống.',

            'balance.required' => 'Vui lòng nhập số dư.',
            'balance.numeric' => 'Số dư phải là số.',
            'balance.min' => 'Số dư không được nhỏ hơn :min.',

            'role.required' => 'Vui lòng chọn cấp bậc.',
            'role.in' => 'Cấp bậc không hợp lệ.',

            'status.required' => 'Vui lòng chọn trạng thái.',
            'status.in' => 'Trạng thái không hợp lệ.',
        ];
    }

}