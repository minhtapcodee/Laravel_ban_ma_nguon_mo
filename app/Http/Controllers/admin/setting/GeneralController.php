<?php

namespace App\Http\Controllers\admin\setting;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Setting;
use App\Http\Requests\admin\setting\GeneralRequest;

class GeneralController extends Controller
{
    public function view()
    {
        $get = Setting::first();
        return view('admin.setting.general', compact('get'));
    }


    public function post(GeneralRequest $request)
    {
        $setting = Setting::first(); // Lấy bản ghi đầu tiên

        if (!$setting) {
            $setting = new Setting(); // Nếu chưa có, tạo mới
        }

        // Cập nhật dữ liệu từ request
        $setting->fill($request->only([
            'site_title',
            'site_logo',
            'site_favicon',
            'site_description',
            'site_keywords',
            'site_company',
            'site_time',
            'contact_email',
            'contact_phone',
            'facebook_link',
            'telegram_link',
            'zalo_link',
            'google_analytics',
            'client_id',
            'client_secret',
            'api_key',
            'site_status',
        ]));

        $setting->save();

        return response()->json([
            'status' => 'success',
            'message' => 'Cập nhật thành công!',
        ]);
    }
}
