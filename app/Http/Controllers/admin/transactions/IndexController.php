<?php

namespace App\Http\Controllers\admin\transactions;

use App\Http\Controllers\Controller;
use App\Models\Transaction;

class IndexController extends Controller
{
    public function __invoke()
    {
        // Lấy danh sách giao dịch mới nhất
        $transactions = Transaction::orderBy('id', 'desc')->paginate(10);

        // Trả về view
        return view('admin.transaction.index', compact('transactions'));
    }
    public function deposit()
    {
        $transactions = Transaction::where('transfer_type', 'in')
            ->latest('transaction_date')
            ->paginate(10);

        return view('admin.transaction.deposit', compact('transactions'));
    }

    public function withdraw()
    {
        $transactions = Transaction::where('transfer_type', 'out')
            ->latest('transaction_date')
            ->paginate(10);

        return view('admin.transaction.withdraw', compact('transactions'));
    }
}
