<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Transaksi;
use Illuminate\Http\Request;

class TransaksiApiController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'jumlah'     => 'required|integer|min:1',
        ]);

        $product = Product::findOrFail($request->product_id);

        if ($request->jumlah > $product->stok) {
            return response()->json(['message' => 'Stok tidak mencukupi'], 400);
        }

        $transaksi = Transaksi::create([
            'user_id'           => auth()->id(),
            'product_id'        => $product->id,
            'jumlah'            => $request->jumlah,
            'total_harga'       => $product->harga * $request->jumlah,
            'status_pembayaran' => 'pending',
        ]);

        $product->decrement('stok', $request->jumlah);

        return response()->json(['message' => 'Pesanan berhasil', 'transaksi' => $transaksi], 201);
    }

    public function index()
    {
        $transaksis = Transaksi::with('product')
            ->where('user_id', auth()->id())
            ->latest()
            ->get();

        return response()->json($transaksis);
    }
}