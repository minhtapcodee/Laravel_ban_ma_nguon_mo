@extends('client.app')

@section('title', 'Thanh toán bị hủy')

@section('content')
<div class="max-w-2xl mx-auto mt-8 p-6 bg-white rounded-lg shadow-md">
    <div class="text-center">
        <div class="mx-auto flex items-center justify-center w-16 h-16 rounded-full bg-red-100 mb-4">
            <svg class="w-8 h-8 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
            </svg>
        </div>
        
        <h1 class="text-2xl font-bold text-gray-900 mb-2">Giao dịch bị hủy</h1>
        <p class="text-gray-600 mb-4">{{ $message }}</p>
        
        @if($orderCode)
        <div class="bg-gray-50 rounded-lg p-4 mb-6">
            <p class="text-sm text-gray-600">Mã giao dịch: <span class="font-mono">{{ $orderCode }}</span></p>
        </div>
        @endif
        
        <div class="space-x-3">
            <a href="{{ route('payment.index') }}" class="inline-block px-6 py-2 bg-blue-600 text-white rounded-lg">
                Thử lại
            </a>
            <a href="{{ route('profile.info') }}" class="inline-block px-6 py-2 border border-gray-300 text-gray-700 rounded-lg">
                Quay lại
            </a>
        </div>
    </div>
</div>
@endsection