<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class PembeliController extends Controller
{
    public function index()
    {
        $products = Product::latest()->paginate(20);
        return view('pembeli.index', compact('products'));
    }

public function show(Request $request, Product $product)
{
    $qty   = max(1, min($request->qty ?? 1, $product->stok));
    $total = $product->harga * $qty;
    return view('pembeli.products.show', compact('product', 'qty', 'total'));
}
}
