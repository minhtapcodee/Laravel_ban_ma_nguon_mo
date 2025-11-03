<?php

namespace App\Http\Controllers\admin\transactions;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use Illuminate\Http\Request;

class ShowController extends Controller
{
    public function show($id)
    {
        $transaction = Transaction::with(['bank', 'user'])->findOrFail($id);

        return view('admin.transactions.show', compact('transaction'));
    }
}