<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $todaySales = Transaction::whereDate('date', today())
            ->sum('total_price');

        $todayTransactions = Transaction::whereDate('date', today())
            ->count();

        $totalProducts = Product::count();

        $totalCategories = Category::count();

        $latestTransactions = Transaction::latest()
            ->take(5)
            ->get();

        $lowStocks = Product::where('stock', '<=', 10)
            ->orderBy('stock')
            ->take(5)
            ->get();

        $lowStock = $lowStocks->count();


        $bestSeller = TransactionDetail::select(
                      'product_id',
                       DB::raw('SUM(qty) as total_qty')
                       )
                        ->groupBy('product_id')
                        ->orderByDesc('total_qty')
                        ->with('product')
                        ->take(5)
                        ->get();

        return view('dashboard', compact(
            'todaySales',
            'todayTransactions',
            'totalProducts',
            'totalCategories',
            'latestTransactions',
            'lowStocks',
            'lowStock',
            'bestSeller'
        ));
    }
}