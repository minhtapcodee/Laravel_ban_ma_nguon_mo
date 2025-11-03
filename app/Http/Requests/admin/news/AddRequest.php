<?php

namespace App\Http\Requests\admin\news;

use Illuminate\Foundation\Http\FormRequest;

class AddRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }
    public function rules()
    {
        return [
            'title' => 'required|string|max:255',
            'thumbnail' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'content' => 'required|string',
        ];
    }

    public function messages()
    {
        return [
            'title.required' => 'Tiêu đề là bắt buộc.',
            'title.string' => 'Tiêu đề phải là một chuỗi ký tự.',
            'title.max' => 'Tiêu đề không được vượt quá 255 ký tự.',
            'content.required' => 'Nội dung là bắt buộc.',
            'content.string' => 'Nội dung phải là một chuỗi ký tự.',
            'thumbnail.required' => 'Ảnh bìa là bắt buộc.',
            'thumbnail.image' => 'Ảnh bìa phải là một tệp hình ảnh.',
            'thumbnail.mimes' => 'Ảnh bìa phải có định dạng jpeg, png, jpg, gif hoặc webp.',
            'thumbnail.max' => 'Ảnh bìa không được vượt quá 2MB.',
        ];
    }
}
