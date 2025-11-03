@extends('client.app')

@section('title', 'Thanh toán thành công')

@section('content')
<div class="max-w-2xl mx-auto mt-8 p-6 bg-white rounded-lg shadow-md">
    <div class="text-center">
        <div class="mx-auto flex items-center justify-center w-16 h-16 rounded-full bg-green-100 mb-4">
            <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
            </svg>
        </div>
        
        <h1 class="text-2xl font-bold text-gray-900 mb-2">Thanh toán thành công!</h1>
        <p class="text-gray-600 mb-4">Cảm ơn bạn đã nạp tiền.</p>
        
        @if($transaction)
        <div class="bg-gray-50 rounded-lg p-4 mb-6">
            <h3 class="font-semibold text-gray-900 mb-2">Chi tiết giao dịch</h3>
            <div class="space-y-2 text-sm">
                <div class="flex justify-between">
                    <span>Mã giao dịch:</span>
                    <span class="font-mono">{{ $transaction->order_code ?? $orderCode }}</span>
                </div>
                @if($transaction->bank)
                <div class="flex justify-between">
                    <span>Ngân hàng:</span>
                    <span>{{ $transaction->bank->name }}</span>
                </div>
                @endif
                @if($transaction->amount)
                <div class="flex justify-between">
                    <span>Số tiền:</span>
                    <span class="text-green-600 font-semibold">{{ $transaction->formatted_amount }}</span>
                </div>
                @endif
            </div>
        </div>
        @endif
        
        <div class="space-x-3">
            <a href="{{ route('payment.index') }}" class="inline-block px-6 py-2 bg-blue-600 text-white rounded-lg">
                Nạp thêm tiền
            </a>
            <a href="{{ route('profile.info') }}" class="inline-block px-6 py-2 border border-gray-300 text-gray-700 rounded-lg">
                Xem tài khoản
            </a>
        </div>
    </div>
</div>
@endsection