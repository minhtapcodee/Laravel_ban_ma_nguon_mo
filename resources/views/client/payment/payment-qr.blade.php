@extends('client.app')

@section('title', 'QR SePay')

@section('content')
<div class="max-w-5xl mx-auto bg-white shadow-md rounded-lg p-6 mt-10">
    <h2 class="text-xl font-bold text-center mb-6">Quét QR để nạp tiền Source House</h2>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-center">
        {{-- Cột trái: QR + Thông tin --}}
        <div class="text-center">
            <img src="{{ $qrUrl }}" alt="QR SePay" class="mx-auto mb-4 rounded-lg shadow-lg border w-72">

            <div class="text-left bg-gray-50 p-4 rounded-lg shadow-sm"> Nội dung chuyển khoản:
                <p><strong>Số tài khoản:</strong> {{ $account }}</p>
                <p><strong>Ngân hàng:</strong> {{ $bank }} (ViettinBank)</p>
                <p><strong>Số tiền:</strong> {{ number_format($amount) }} VND</p>
                <p><strong>Nội dung:</strong> {{ $des }} </p>
            </div>
        </div>

        {{-- Cột phải: Hình ảnh cảm ơn --}}
        <div class="flex justify-center">
            <img src="{{ asset('assets/img/thanktopay.png') }}" 
                 alt="Cảm ơn quý khách" 
           class="rounded-lg shadow-lg w-full md:w-96 lg:w-[420px]">
        </div>
    </div>

    {{-- Nút quay lại --}}
    <div class="text-center mt-6">
        <a href="{{ url()->previous() }}" 
           class="inline-block bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
            Quay lại
        </a>
    </div>
</div>
@endsection
