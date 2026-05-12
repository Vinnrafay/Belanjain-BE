<?php

namespace App\Http\Controllers;

use App\Models\OrderUpdate;
use App\Models\Transaksi;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Transaksi ::with(['user', 'product', 'orderUpdates'])
            ->latest()
            ->paginate(10);

        return view('admin.orders.index', compact('orders'));
    }

    public function updateStatus(Request $request, Transaksi $transaction)
    {
        $request->validate([
            'status' => 'required|in:Proses,Packing,Pengantaran,Selesai',
        ]);

        OrderUpdate::create([
            'transaksi_id' => $transaction->id,
            'status'         => $request->status,
        ]);

        return redirect()->route('admin.orders')->with('success', 'Status pesanan berhasil diupdate!');
    }
}