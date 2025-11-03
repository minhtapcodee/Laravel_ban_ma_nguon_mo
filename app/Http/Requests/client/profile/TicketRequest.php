<?php

namespace App\Http\Requests\client\profile;

use Illuminate\Foundation\Http\FormRequest;

class TicketRequest extends FormRequest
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
             'title' => 'required|string|max:255',
             'contact' => 'required|string|max:255',
             'content' => 'required|string|min:10',
         ];
     }
 
     public function messages(): array
     {
         return [
             'title.required' => 'Vui lòng nhập tiêu đề.',
             'title.string' => 'Tiêu đề phải là chuỗi ký tự.',
             'title.max' => 'Tiêu đề không được vượt quá 255 ký tự.',
             'contact.required' => 'Vui lòng nhập thông tin liên hệ.',
             'contact.string' => 'Thông tin liên hệ phải là chuỗi ký tự.',
             'contact.max' => 'Thông tin liên hệ không được vượt quá 255 ký tự.',
             'content.required' => 'Vui lòng nhập nội dung yêu cầu.',
             'content.string' => 'Nội dung phải là chuỗi ký tự.',
             'content.min' => 'Nội dung phải có ít nhất 10 ký tự.',
         ];
     }
}