<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use App\Models\Layanan;
use App\Models\Transaksi;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        return view('dashboard', [
            'totalPelanggan' => Pelanggan::count(),
            'totalLayanan'   => Layanan::count(),
            'totalTransaksi' => Transaksi::count(),
            'totalPendapatan'=> Transaksi::sum('total_harga')
        ]);
    }
}
