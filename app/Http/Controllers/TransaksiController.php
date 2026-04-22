<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use App\Models\Pelanggan;
use App\Models\Service;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf; // Import Facade PDF

class TransaksiController extends Controller
{
    
    public function index()
    {
        $transaksis = Transaksi::with(['pelanggan', 'service'])
            ->latest()
            ->paginate(10);

        return view('transaksi.index', compact('transaksis'));
    }

    public function create()
    {
        $pelanggans = Pelanggan::all();
        $services = Service::all();

        return view('transaksi.create', compact('pelanggans', 'services'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'pelanggan_id' => 'required',
            'service_id' => 'required',
            'berat' => 'required|numeric|min:1',
        ]);

        $service = Service::findOrFail($request->service_id);
        $total = $service->harga * $request->berat;

        Transaksi::create([
            'pelanggan_id' => $request->pelanggan_id,
            'service_id' => $request->service_id,
            'berat' => $request->berat,
            'total_harga' => $total,
            'tanggal_masuk' => now(),
            'status' => 'proses',
            'catatan' => $request->catatan
        ]);

        return redirect()->route('transaksi.index')
            ->with('success', 'Transaksi berhasil ditambahkan');
    }
    public function edit($id)
{
        $transaksi = Transaksi::findOrFail($id);
        $pelanggans = Pelanggan::all();
        $services = Service::all();

        return view('transaksi.edit', compact(
            'transaksi',
            'pelanggans',
            'services'
    ));
}

    public function update(Request $request, $id)
{
    $request->validate([
        'pelanggan_id' => 'required',
        'service_id' => 'required',
        'berat' => 'required|numeric|min:1',
        'status' => 'required',
    ]);

    $transaksi = Transaksi::findOrFail($id);
    $service = Service::findOrFail($request->service_id);

    $transaksi->update([
        'pelanggan_id' => $request->pelanggan_id,
        'service_id' => $request->service_id,
        'berat' => $request->berat,
        'total_harga' => $service->harga * $request->berat,
        'status' => $request->status,
        'catatan' => $request->catatan,
    ]);

    return redirect()->route('transaksi.index')
        ->with('success', 'Transaksi berhasil diupdate');
} 

public function destroy($id)
{
    $transaksi = Transaksi::findOrFail($id);
    $transaksi->delete();

    return redirect()->route('transaksi.index')
        ->with('success', 'Data transaksi berhasil dihapus');
}

public function cetakPdf()
{
    $transaksis = Transaksi::with(['pelanggan', 'service'])->get();

    $pdf = Pdf::loadView('transaksi.pdf', compact('transaksis'))
              ->setPaper('a4', 'landscape');

    return $pdf->stream('laporan-data-transaksi.pdf');
}


 
}
