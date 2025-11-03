@extends('client.app')

@section('title', 'Quét QR để thanh toán')

@section('content')
<div class="flex flex-col items-center justify-center mt-10">
    <h2 class="text-xl font-bold mb-4">Nạp tiền: {{ number_format($amount) }} VND</h2>
    <img src="{{ $qrUrl }}" alt="QR PayOS" class="rounded-lg shadow-md">
    <p class="mt-4">
        Hoặc bấm vào link: 
        <a href="{{ $paymentUrl }}" target="_blank" class="text-blue-600 underline">{{ $paymentUrl }}</a>
    </p>
</div>
@endsection
 