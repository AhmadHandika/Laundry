<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Member;
use Barryvdh\DomPDF\Facade\Pdf; // Import Facade PDF

class MemberController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        //Filter search
        $members = Member::query()
            ->when($request->search, function ($query, $search) {
                $query->where('nama_member', 'like', "%{$search}%")
                      ->orWhere('no_hp', 'like', "%{$search}%");
            })
            ->paginate(10); 

        return view('member.index', compact('members'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('member.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validasi sekaligus simpan hasilnya ke variabel $data
        $data = $request->validate([
            'nama_member'      => 'required|string|max:255',
            'no_hp'               => 'required|string|unique:members|max:20',
            'alamat'              => 'required|string|max:100',
        ]);

        // Simpan data langsung (tanpa perlu definisikan satu-satu)
        Member::create($data);

        return redirect()->route('member.index')->with('success', 'Data member berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Member $member)
    {
        return view('member.show', compact('member'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Member $member)
    {
        return view('member.edit',compact('member'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Member $member)
    {
        // Validasi data
        $data = $request->validate([
            'nama_member'      => 'required|string|max:255',
            'no_hp'               => 'required|string|max:20|unique:members,no_hp,'.$member->id, 
            'alamat'              => 'required|string|max:100',
        ]);

        // Update data langsung
        $member->update($data);

        return redirect()->route('member.index')->with('success', 'Data member berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $member->delete();

        return redirect()->route('member.index')->with('success', 'Data member berhasil dihapus.');
    }

    public function cetakPdf()
    {
        // 1. Ambil semua data member
        $members = Member::all();

        // 2. Load view khusus untuk PDF dan kirim datanya
        // Kita set ukuran kertas A4 dan orientasi landscape agar tabel muat
        $pdf = Pdf::loadView('member.pdf', compact('members'))
                  ->setPaper('a4', 'landscape');

        // 3. Stream pdf ke browser (agar bisa dipreview dulu sebelum download)
        return $pdf->stream('laporan-data-member.pdf');
    }
}
