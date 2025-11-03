<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaction;
use Illuminate\Support\Facades\Auth;

class TransactionController extends Controller
{
    // Admin xem tất cả
    public function index()
    {
        // Có thể thêm check role admin ở đây
        return Transaction::orderBy('transaction_date', 'desc')->get();
    }

    // User xem của riêng mình
    public function myTransactions()
    {
        $email = Auth::user()->email;
        return Transaction::where('email', $email)
            ->orderBy('transaction_date', 'desc')
            ->get();
    }
}
