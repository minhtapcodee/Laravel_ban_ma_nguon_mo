<?php

namespace App\Http\Requests\client\profile;

use Illuminate\Foundation\Http\FormRequest;
use App\Actions\Type;
use App\Actions\Categorys;

class UploadRequest extends FormRequest
{
    public function authorize()
    {
        return true; // Cho phép tất cả các request
    }

    public function rules()
    {
        return [
            'title'                 => 'required|string|max:255',
            'category'              => ['required', 'integer', function ($attribute, $value, $fail) {
                if (!array_key_exists($value, Categorys::$list)) {
                    $fail("Danh mục không tồn tại. Vui lòng chọn danh mục hợp lệ.");
                }
            }],
            'type'                  => ['required', 'integer', function ($attribute, $value, $fail) {
                if (!array_key_exists($value, Type::$list)) {
                    $fail("Loại không hợp lệ. Vui lòng chọn loại hợp lệ.");
                }
            }],
            'link'             => 'nullable|url',
            'demo'                  => 'nullable|url',
            'price'                 => 'nullable|numeric|min:0',
            'short_description'     => 'nullable|string',
            'commitment'            => 'nullable|string',
            'detailed_description'  => 'nullable|string',
            'installation_guide'    => 'nullable|string',
            'thumbnail'             => 'required|url',
            'subImage'              => 'nullable|array',
            'subImage.*'            => 'nullable|url',
        ];
    }

    public function messages()
    {
        return [
            // Lỗi cho trường title
            'title.required'        => 'Tiêu đề là bắt buộc.',
            'title.string'          => 'Tiêu đề phải là chuỗi ký tự.',
            'title.max'             => 'Tiêu đề không được vượt quá 255 ký tự.',

            // Lỗi cho category
            'category.required'     => 'Danh mục là bắt buộc.',
            'category.integer'      => 'Danh mục phải là một số nguyên hợp lệ.',

            // Lỗi cho type
            'type.required'         => 'Loại sản phẩm là bắt buộc.',
            'type.integer'          => 'Loại sản phẩm phải là một số nguyên hợp lệ.',

            // Lỗi cho downloads
            'link.url'     => 'Đường dẫn tải phải là một URL hợp lệ.',

            // Lỗi cho link
            'demo.url'              => 'Đường dẫn demo phải là một URL hợp lệ.',

            // Lỗi cho price
            'price.numeric'         => 'Giá sản phẩm phải là một số.',
            'price.min'             => 'Giá sản phẩm không được âm.',

            // Lỗi cho short_description
            'short_description.string' => 'Mô tả ngắn phải là chuỗi ký tự.',

            // Lỗi cho commitment
            'commitment.string'     => 'Cam kết phải là chuỗi ký tự.',

            // Lỗi cho detailed_description
            'detailed_description.string' => 'Mô tả chi tiết phải là chuỗi ký tự.',

            // Lỗi cho installation_guide
            'installation_guide.string' => 'Hướng dẫn cài đặt phải là chuỗi ký tự.',

            // Lỗi cho thumbnail
            'thumbnail.required'    => 'Ảnh đại diện là bắt buộc.',
            'thumbnail.url'         => 'Ảnh đại diện phải là một URL hợp lệ.',

            // Lỗi cho subImage
            'subImage.array'        => 'Danh sách ảnh phụ phải là một mảng.',
            'subImage.*.url'        => 'Mỗi ảnh phụ phải là một URL hợp lệ.',
        ];
    }
}
