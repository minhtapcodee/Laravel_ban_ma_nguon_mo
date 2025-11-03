<?php

namespace App\Http\Requests\admin\setting;

use Illuminate\Foundation\Http\FormRequest;

class GeneralRequest extends FormRequest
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
            'site_title' => 'required|string|max:255',
            'site_logo' => 'nullable|url|max:255',
            'site_favicon' => 'nullable|url|max:255',
            'site_description' => 'nullable|string|max:500',
            'site_keywords' => 'nullable|string|max:255',
            'site_company' => 'nullable|string|max:255',
            'site_time' => 'nullable|string|max:255',
            'contact_email' => 'nullable|email|max:255',
            'contact_phone' => 'nullable|string|max:20|regex:/^[0-9+\-()\s]+$/',
            'facebook_link' => 'nullable|url|max:255',
            'telegram_link' => 'nullable|url|max:255',
            'zalo_link' => 'nullable|url|max:255',
            'google_analytics' => 'nullable|string|max:500',
            'client_id' => 'nullable|string|max:255',
        ];
    }

    public function messages()
    {
        return [
            'site_title.required' => 'Tiêu đề trang không được để trống.',
            'site_logo.url' => 'Logo phải là một URL hợp lệ.',
            'site_favicon.url' => 'Favicon phải là một URL hợp lệ.',
            'contact_email.email' => 'Email không hợp lệ.',
            'contact_phone.regex' => 'Số điện thoại không đúng định dạng.',
            'facebook_link.url' => 'Facebook link phải là URL hợp lệ.',
            'telegram_link.url' => 'Telegram link phải là URL hợp lệ.',
            'zalo_link.url' => 'Zalo link phải là URL hợp lệ.',
        ];
    }

}
