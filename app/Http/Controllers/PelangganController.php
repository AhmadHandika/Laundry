<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pelanggan;
use Barryvdh\DomPDF\Facade\Pdf; // Import Facade PDF

class PelangganController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        //Filter search
        $pelanggans = Pelanggan::query()
            ->when($request->search, function ($query, $search) {
                $query->where('nama_pelanggan', 'like', "%{$search}%")
                      ->orWhere('no_hp', 'like', "%{$search}%");
            })
            ->paginate(10); 

        return view('pelanggan.index', compact('pelanggans'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pelanggan.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validasi sekaligus simpan hasilnya ke variabel $data
        $data = $request->validate([
            'nama_pelanggan'      => 'required|string|max:255',
            'no_hp'               => 'required|string|unique:pelanggans|max:20',
            'alamat'              => 'required|string|max:100',
        ]);

        // Simpan data langsung (tanpa perlu definisikan satu-satu)
        Pelanggan::create($data);

        return redirect()->route('pelanggan.index')->with('success', 'Data pelanggan berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Pelanggan $pelanggan)
    {
        return view('pelanggan.show', compact('pelanggan'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Pelanggan $pelanggan)
    {
        return view('pelanggan.edit',compact('pelanggan'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Pelanggan $pelanggan)
    {
        // Validasi data
        $data = $request->validate([
            'nama_pelanggan'      => 'required|string|max:255',
            'no_hp'               => 'required|string|max:20|unique:pelanggans,no_hp,'.$pelanggan->id, 
            'alamat'              => 'required|string|max:100',
        ]);

        // Update data langsung
        $pelanggan->update($data);

        return redirect()->route('pelanggan.index')->with('success', 'Data pelanggan berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $pelanggan->delete();

        return redirect()->route('pelanggan.index')->with('success', 'Data pelanggan berhasil dihapus.');
    }

    public function cetakPdf()
    {
        // 1. Ambil semua data pelanggan
        $pelanggans = Pelanggan::all();

        // 2. Load view khusus untuk PDF dan kirim datanya
        // Kita set ukuran kertas A4 dan orientasi landscape agar tabel muat
        $pdf = Pdf::loadView('pelanggan.pdf', compact('pelanggans'))
                  ->setPaper('a4', 'landscape');

        // 3. Stream pdf ke browser (agar bisa dipreview dulu sebelum download)
        return $pdf->stream('laporan-data-pelanggan.pdf');
    }
}
