<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use App\Models\Service;
use App\Models\Transaksi;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalPelanggan = Pelanggan::count();
        $totalLayanan   = Service::count(); // 🔥 samakan dengan blade
        $totalTransaksi = Transaksi::count();

        // 🔥 sementara biar tidak error
        $totalPendapatan = 0;

        // 👉 kalau nanti sudah tahu kolomnya, ganti ini:
        // $totalPendapatan = Transaksi::sum('total_harga');

        return view('dashboard', compact(
            'totalPelanggan',
            'totalLayanan',
            'totalTransaksi',
            'totalPendapatan'
        ));
    }
}