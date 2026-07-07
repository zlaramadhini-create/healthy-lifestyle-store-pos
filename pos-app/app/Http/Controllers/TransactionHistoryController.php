<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;

class TransactionHistoryController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;
        $payment = $request->payment;

        $transactions = Transaction::with('user')

            ->when($search, function ($query) use ($search) {

                $query->where('invoice_number', 'like', "%{$search}%");

            })

            ->when($payment, function ($query) use ($payment) {

                $query->where('payment_method', $payment);

            })

            ->latest()

            ->get();

        return view('transactions.index', compact(

            'transactions',
            'search',
            'payment'

        ));
    }
}