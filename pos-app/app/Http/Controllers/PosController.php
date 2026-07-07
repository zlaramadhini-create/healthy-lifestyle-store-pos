<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PosController extends Controller
{
    public function index(Request $request)
{
    $search = $request->search;
    $category = $request->category;

    $products = Product::with('category')

        ->when($search, function ($query) use ($search) {
            $query->where('name', 'like', "%{$search}%");
        })

        ->when($category, function ($query) use ($category) {
            $query->where('category_id', $category);
        })

        ->get();

    $categories = \App\Models\Category::orderBy('name')->get();

    $cart = session()->get('cart', []);

    return view('pos.index', compact(
        'products',
        'categories',
        'cart',
        'search',
        'category'
    ));
}

    public function addToCart(Product $product)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$product->id])) {

            $cart[$product->id]['qty']++;

        } else {

            $cart[$product->id] = [
                'name' => $product->name,
                'price' => $product->price,
                'qty' => 1
            ];
        }

        session()->put('cart', $cart);

        return redirect()->route('pos.index');
    }

        public function checkout(Request $request)
    {
        $request->validate([
        'payment_method' => 'required|in:Cash,QRIS,Debit Card,E-Wallet',
        ]);

        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->back();
        }

        DB::beginTransaction();

        try {

            $total = 0;

            foreach ($cart as $item) {
                $total += $item['price'] * $item['qty'];
            }

            $transaction = Transaction::create([
                 'user_id' => auth()->id(),
                 'invoice_number' => 'INV-' . Str::random(10),
                 'total_price' => $total,
                 'payment_method' => $request->payment_method,
                 'date' => now(),
            ]);

            foreach ($cart as $productId => $item) {

                TransactionDetail::create([
                    'transaction_id' => $transaction->id,
                    'product_id' => $productId,
                    'qty' => $item['qty'],
                    'price' => $item['price'],
                    'subtotal' => $item['price'] * $item['qty'],
                ]);

                Product::find($productId)
                    ->decrement('stock', $item['qty']);
            }

            DB::commit();

            session()->forget('cart');

            return redirect()->route('pos.invoice', $transaction);

        } catch (\Exception $e) {

            DB::rollBack();

            return redirect()
                   ->route('pos.index')
                   ->with('error', 'Checkout failed.');
        }
        
    }
    
    public function increaseQty($id)
    {
    $cart = session()->get('cart', []);

    if (isset($cart[$id])) {
        $cart[$id]['qty']++;
    }

    session()->put('cart', $cart);

    return redirect()->back();
    }

    public function decreaseQty($id)
    {
    $cart = session()->get('cart', []);

    if (isset($cart[$id])) {

        $cart[$id]['qty']--;

        if ($cart[$id]['qty'] <= 0) {
            unset($cart[$id]);
        }
    }

    session()->put('cart', $cart);

    return redirect()->back();
    }

    public function removeFromCart($id)
    {
    $cart = session()->get('cart', []);

    if(isset($cart[$id]))
    {
        unset($cart[$id]);

        session()->put('cart', $cart);
    }

    return redirect()->back();
    }

    public function invoice(Transaction $transaction)
    {
    $transaction->load('user', 'transactionDetails.product');

    return view('pos.invoice', compact('transaction'));
    }

    public function print(Transaction $transaction)
    {
    $transaction->load('user', 'transactionDetails.product');

    return view('pos.invoice-print', compact('transaction'));
    }
}