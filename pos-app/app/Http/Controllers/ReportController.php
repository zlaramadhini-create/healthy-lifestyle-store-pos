<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index()
    {
        $todaySales = Transaction::whereDate('date', today())
            ->sum('total_price');

        $todayTransactions = Transaction::whereDate('date', today())
            ->count();

        $totalRevenue = Transaction::sum('total_price');

        $bestSeller = Product::withSum('transactionDetails', 'qty')
            ->orderByDesc('transaction_details_sum_qty')
            ->first();

        $lowStock = Product::where('stock', '<=', 5)
            ->orderBy('stock')
            ->get();

        $recentTransactions = Transaction::latest()
            ->take(5)
            ->get();

        return view('reports.index', compact(
            'todaySales',
            'todayTransactions',
            'totalRevenue',
            'bestSeller',
            'lowStock',
            'recentTransactions'
        ));
    }
}