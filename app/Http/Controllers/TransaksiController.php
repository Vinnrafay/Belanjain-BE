<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaksi;
use Illuminate\Http\Request;

class TransaksiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
       public function show(Request $request)
    {
        $product = Product::findOrFail($request->product_id);
        $qty     = $request->qty ?? 1;
        $total   = $product->harga * $qty;

        return view('pembeli.checkout', compact('product', 'qty', 'total'));
    }

    // Simpan transaksi ke DB
    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'qty'        => 'required|integer|min:1',
        ]);

        $product = Product::findOrFail($request->product_id);

        // Cek stok
        if ($request->qty > $product->stok) {
            return back()->with('error', 'Stok tidak mencukupi.');
        }

        // Simpan transaksi
        Transaksi::create([
            'user_id'           => auth()->id(),
            'product_id'        => $product->id,
            'jumlah'            => $request->qty,
            'total_harga'       => $product->harga * $request->qty,
            'status_pembayaran' => 'pending',
        ]);

        // Kurangi stok
        $product->decrement('stok', $request->qty);

        return redirect()->route('pembeli.home')->with('success', 'Pesanan berhasil dibuat!');
    }
}
