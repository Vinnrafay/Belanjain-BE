<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Transaksi;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProduk = Product::count();
        $totalPesanan = Transaksi::count();
        $totalPendapatan = Transaksi::sum('total_harga');

        return view('admin.dashboard', compact(
            'totalProduk',
            'totalPesanan',
            'totalPendapatan'
        ));
    }
}