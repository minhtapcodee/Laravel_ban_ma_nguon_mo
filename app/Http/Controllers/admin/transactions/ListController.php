<?php

namespace App\Http\Controllers\admin\transactions;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use Illuminate\Http\Request;

class ListController extends Controller
{
    public function index(Request $request)
    {
        $query = Transaction::with(['bank', 'user'])->latest();

        // Filter theo status
        if ($request->filled('status') && in_array($request->status, ['pending', 'success', 'failed'])) {
            $query->where('status', $request->status);
        }

        // Filter theo bank
        if ($request->filled('bank_id')) {
            $query->where('bank_id', $request->bank_id);
        }

        // Search theo user hoặc description
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->whereHas('user', function ($userQuery) use ($search) {
                    $userQuery->where('email', 'like', "%{$search}%")
                        ->orWhere('name', 'like', "%{$search}%");
                })->orWhere('description', 'like', "%{$search}%")
                    ->orWhere('order_code', 'like', "%{$search}%");
            });
        }

        $transactions = $query->paginate(20);
        $banks = \App\Models\Bank::active()->get();

        return view('admin.transactions.list', compact('transactions', 'banks'));
    }

    public function pending()
    {
        $transactions = Transaction::with(['bank', 'user'])
            ->where('status', 'pending')
            ->latest()
            ->paginate(20);

        $banks = \App\Models\Bank::active()->get();

        return view('admin.transactions.pending', compact('transactions', 'banks'));
    }
}