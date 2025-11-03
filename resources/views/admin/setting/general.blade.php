@extends('admin.app')

@section('title', 'Welcome')

@section('content')
<div class="card pb-4 mt-8">
    <div class="my-3 flex h-5 items-center justify-between px-4 sm:px-5">
        <h1 class="font-medium tracking-wide text-slate-700 line-clamp-1 dark:text-navy-100 lg:text-base">
            Cấu hình website
        </h1>
    </div>
    <form class="px-5" method="POST" action="/api/admin/setting/general" submit-ajax="true">
        @csrf
        <div class="space-y-4"> 
            <label class="block">
                <span class="mb-3 text-gray-700 dark:text-navy-200">Tiêu đề website</span>
                <input class="form-input w-full rounded-lg bg-slate-150 px-3 py-2 ring-primary/50 placeholder:text-slate-400 hover:bg-slate-200 focus:ring dark:bg-navy-900/90 dark:ring-accent/50 dark:placeholder:text-navy-300 dark:hover:bg-navy-900 dark:focus:bg-navy-900" name="site_title" placeholder="Nhập tiêu đề website" type="text" value="{{ $get->site_title }}" />
            </label>

            {{-- <label class="block">
                <span class="mb-3 text-gray-700 dark:text-navy-200">Logo website</span>
                <input class="form-input w-full rounded-lg bg-slate-150 px-3 py-2 ring-primary/50 placeholder:text-slate-400 hover:bg-slate-200 focus:ring dark:bg-navy-900/90 dark:ring-accent/50 dark:placeholder:text-navy-300 dark:hover:bg-navy-900 dark:focus:bg-navy-900" name="site_logo" type="text" value="{{ $get->site_logo }}"/>
                <small class="text-gray-500">Chỉ chấp nhận định dạng PNG, JPG, JPEG.</small>
            </label>

            <label class="block">
                <span class="mb-3 text-gray-700 dark:text-navy-200">Favicon</span>
                <input class="form-input w-full rounded-lg bg-slate-150 px-3 py-2 ring-primary/50 placeholder:text-slate-400 hover:bg-slate-200 focus:ring dark:bg-navy-900/90 dark:ring-accent/50 dark:placeholder:text-navy-300 dark:hover:bg-navy-900 dark:focus:bg-navy-900" name="site_favicon" type="text"  value="{{ $get->site_favicon }}"/>
                <small class="text-gray-500">Chỉ chấp nhận định dạng ICO hoặc PNG.</small>
            </label> --}}
            <label class="block">
                <span class="mb-3 text-gray-700 dark:text-navy-200">Mô tả website</span>
                <textarea class="form-input w-full rounded-lg bg-slate-150 px-3 py-2 ring-primary/50 placeholder:text-slate-400 hover:bg-slate-200 focus:ring dark:bg-navy-900/90 dark:ring-accent/50 dark:placeholder:text-navy-300 dark:hover:bg-navy-900 dark:focus:bg-navy-900" name="site_description" placeholder="Nhập mô tả website" rows="3">{{ $get->site_description }}</textarea>
            </label>
            <label class="block">
                <span class="mb-3 text-gray-700 dark:text-navy-200">Trụ sở công ty</span>
                <textarea class="form-input w-full rounded-lg bg-slate-150 px-3 py-2 ring-primary/50 placeholder:text-slate-400 hover:bg-slate-200 focus:ring dark:bg-navy-900/90 dark:ring-accent/50 dark:placeholder:text-navy-300 dark:hover:bg-navy-900 dark:focus:bg-navy-900" name="site_company" placeholder="Nhập mô tả website" rows="3">{{ $get->site_company }}</textarea>
            </label>
            <label class="block">
                <span class="mb-3 text-gray-700 dark:text-navy-200">Thời gian làm việc</span>
                <textarea class="form-input w-full rounded-lg bg-slate-150 px-3 py-2 ring-primary/50 placeholder:text-slate-400 hover:bg-slate-200 focus:ring dark:bg-navy-900/90 dark:ring-accent/50 dark:placeholder:text-navy-300 dark:hover:bg-navy-900 dark:focus:bg-navy-900" name="site_time" placeholder="Nhập mô tả website" rows="3">{{ $get->site_time }}</textarea>
            </label>
            <label class="block">
                <span class="mb-3 text-gray-700 dark:text-navy-200">Từ khóa</span>
                <input class="form-input w-full rounded-lg bg-slate-150 px-3 py-2 ring-primary/50 placeholder:text-slate-400 hover:bg-slate-200 focus:ring dark:bg-navy-900/90 dark:ring-accent/50 dark:placeholder:text-navy-300 dark:hover:bg-navy-900 dark:focus:bg-navy-900" name="site_keywords" value="{{ $get->site_keywords }}" placeholder="Nhập từ khóa SEO (phân cách bằng dấu phẩy)" type="text" />
            </label>
            <label class="block">
                <span class="mb-3 text-gray-700 dark:text-navy-200">Email liên hệ</span>
                <input class="form-input w-full rounded-lg bg-slate-150 px-3 py-2 ring-primary/50 placeholder:text-slate-400 hover:bg-slate-200 focus:ring dark:bg-navy-900/90 dark:ring-accent/50 dark:placeholder:text-navy-300 dark:hover:bg-navy-900 dark:focus:bg-navy-900" value="{{ $get->contact_email }}" name="contact_email" placeholder="Nhập email liên hệ" type="email" />
            </label>
            <label class="block">
                <span class="mb-3 text-gray-700 dark:text-navy-200">Số điện thoại hỗ trợ</span>
                <input class="form-input w-full rounded-lg bg-slate-150 px-3 py-2 ring-primary/50 placeholder:text-slate-400 hover:bg-slate-200 focus:ring dark:bg-navy-900/90 dark:ring-accent/50 dark:placeholder:text-navy-300 dark:hover:bg-navy-900 dark:focus:bg-navy-900"value="{{ $get->contact_phone }}"  name="contact_phone" placeholder="Nhập số điện thoại" type="text" />
            </label>
            <label class="block">
                <span class="mb-3 text-gray-700 dark:text-navy-200">Liên kết Facebook</span>
                <input class="form-input w-full rounded-lg bg-slate-150 px-3 py-2 ring-primary/50 placeholder:text-slate-400 hover:bg-slate-200 focus:ring dark:bg-navy-900/90 dark:ring-accent/50 dark:placeholder:text-navy-300 dark:hover:bg-navy-900 dark:focus:bg-navy-900"  value="{{ $get->facebook_link }}"  name="facebook_link" placeholder="Nhập URL Facebook" type="url" />
            </label>
            <label class="block">
                <span class="mb-3 text-gray-700 dark:text-navy-200">Liên kết Telegram</span>
                <input class="form-input w-full rounded-lg bg-slate-150 px-3 py-2 ring-primary/50 placeholder:text-slate-400 hover:bg-slate-200 focus:ring dark:bg-navy-900/90 dark:ring-accent/50 dark:placeholder:text-navy-300 dark:hover:bg-navy-900 dark:focus:bg-navy-900"  value="{{ $get->telegram_link }}"  name="telegram_link" placeholder="Nhập URL telegram" type="url" />
            </label>
            <label class="block">
                <span class="mb-3 text-gray-700 dark:text-navy-200">Liên kết Zalo</span>
                <input class="form-input w-full rounded-lg bg-slate-150 px-3 py-2 ring-primary/50 placeholder:text-slate-400 hover:bg-slate-200 focus:ring dark:bg-navy-900/90 dark:ring-accent/50 dark:placeholder:text-navy-300 dark:hover:bg-navy-900 dark:focus:bg-navy-900"  value="{{ $get->zalo_link }}"  name="zalo_link" placeholder="Nhập URL Zalo" type="url" />
            </label>

            <label class="block">
                <span class="mb-3 text-gray-700 dark:text-navy-200">Google Analytics ID</span>
                <input class="form-input w-full rounded-lg bg-slate-150 px-3 py-2 ring-primary/50 placeholder:text-slate-400 hover:bg-slate-200 focus:ring dark:bg-navy-900/90 dark:ring-accent/50 dark:placeholder:text-navy-300 dark:hover:bg-navy-900 dark:focus:bg-navy-900"  value="{{ $get->google_analytics }}" name="google_analytics" placeholder="Nhập mã Google Analytics" type="text" />
            </label>
            <label class="block">
                <span class="mb-3 text-gray-700 dark:text-navy-200">Client ID imgur</span>
                <input class="form-input w-full rounded-lg bg-slate-150 px-3 py-2 ring-primary/50 placeholder:text-slate-400 hover:bg-slate-200 focus:ring dark:bg-navy-900/90 dark:ring-accent/50 dark:placeholder:text-navy-300 dark:hover:bg-navy-900 dark:focus:bg-navy-900"value="{{ $get->client_id }}"   name="client_id" placeholder="Nhập Client ID imgur" type="text" />
            </label>
        </div>

        <div class="mt-6">
            <button class="w-full px-4 py-3 bg-primary text-white rounded-lg">
                Cập nhật cấu hình
            </button>
        </div>
    </form>
</div>
@endsection

@section('script')

@endsection