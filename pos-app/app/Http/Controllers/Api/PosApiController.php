<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class PosApiController extends Controller
{
    public function products()
    {
        $products = Product::all();
        return response()->json([
            'status' => 'success',
            'message' => 'Data produk berhasil diambil dari Cloud Database',
            'data' => $products
        ], 200);
    }

    public function categories()
    {
        $categories = Category::all();
        return response()->json([
            'status' => 'success',
            'data' => $categories
        ], 200);
    }
}