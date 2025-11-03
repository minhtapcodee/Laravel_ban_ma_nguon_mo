@extends('client.auth')

@section('title', 'Xác minh email')

@section('content')
<div class="text-center">
    <h2 class="text-xl font-bold">Xác minh email của bạn</h2>
    <p class="mt-2 text-gray-600">
        Chúng tôi đã gửi một email xác minh đến <b>{{ Auth::user()->email }}</b>.
        Vui lòng kiểm tra hộp thư và nhấp vào liên kết để hoàn tất đăng ký.
    </p>

    <form method="POST" action="{{ route('verification.send') }}" class="mt-4">
        @csrf
        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">
            Gửi lại email xác minh
        </button>
    </form>
</div>
@endsection
