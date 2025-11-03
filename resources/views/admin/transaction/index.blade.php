@extends('admin.app')

@section('title', 'Danh sách giao dịch')

@section('content')
<div class="container mt-4">
    <h2>Danh sách giao dịch</h2>
    <table class="table table-bordered mt-3">
        <thead>
            <tr>
                <th>ID</th>
                <th>Ngân hàng</th>
                <th>Số tài khoản</th>
                <th>Nội dung</th>
                <th>Số tiền</th>
                <th>Thời gian giao dịch</th>
                <th>Email</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($transactions as $transaction)
                <tr>
                    <td>{{ $transaction->id }}</td>
                    <td>{{ $transaction->gateway }}</td>
                    <td>{{ $transaction->account_number }}</td>
                    <td>{{ $transaction->content }}</td>
                    <td>{{ number_format($transaction->transfer_amount, 0, ',', '.') }} đ</td>
                    <td>{{ $transaction->transaction_date }}</td>
                    <td>{{ $transaction->email }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center">Chưa có giao dịch nào</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="d-flex justify-content-center">
        {{ $transactions->links() }}
    </div>
</div>
@endsection
