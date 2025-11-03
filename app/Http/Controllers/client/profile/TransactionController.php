<?php

namespace App\Http\Controllers\client\profile;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Transaction;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        $transactions = collect(); // Fallback nếu chưa có Transaction model

        if (class_exists(Transaction::class)) {
            $transactions = Transaction::with('bank')
                ->where('user_id', Auth::id())
                ->latest()
                ->paginate(10);
        }

        return view('client.profile.transactions.index', compact('transactions'));
    }

    public function show($id)
    {
        $transaction = null;

        if (class_exists(Transaction::class)) {
            $transaction = Transaction::with(['bank', 'user'])
                ->where('user_id', Auth::id())
                ->findOrFail($id);
        }

        return view('client.profile.transactions.show', compact('transaction'));
    }
}