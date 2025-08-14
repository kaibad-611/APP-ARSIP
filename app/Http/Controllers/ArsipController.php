<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Arsip;
use Barryvdh\DomPDF\Facade\Pdf;

class ArsipController extends Controller
{
    // Tampilkan semua arsip
    // public function index()
    // {
    //     $arsip = Arsip::all();
    //     return view('arsip.index', compact('arsip'));
    // }
    public function index(Request $request)
    {
        $search = $request->input('search');

        $arsip = Arsip::when($search, function ($query, $search) {
            return $query->where('no_arsip', 'like', "%{$search}%")
                ->orWhere('id_rak', 'like', "%{$search}%")
                ->orWhere('peg_nama', 'like', "%{$search}%")
                ->orWhere('peg_nip', 'like', "%{$search}%");
        })
        ->orderBy('no_arsip','ASC')
        ->paginate(10);

        return view('arsip.index', compact('arsip', 'search'));
    }


    // Form tambah arsip
    public function create()
    {
        return view('arsip.create');
    }

    // Simpan data baru
    public function store(Request $request)
    {
        $request->validate([
            'no_arsip' => 'required',
            'id_rak'   => 'required',
            'peg_nip'  => 'required',
            'peg_nama' => 'required',
        ]);

        Arsip::create($request->all());

        return redirect()->route('arsip.index')->with('success', 'Data arsip berhasil ditambahkan');
    }

    // Form edit arsip
    public function edit($id)
    {
        $arsip = Arsip::findOrFail($id);
        return view('arsip.edit', compact('arsip'));
    }

    // Update data
    public function update(Request $request, $id)
    {
        $request->validate([
            'no_arsip' => 'required',
            'id_rak'   => 'required',
            'peg_nip'  => 'required',
            'peg_nama' => 'required',
        ]);

        $arsip = Arsip::findOrFail($id);
        $arsip->update($request->all());

        return redirect()->route('arsip.index')->with('success', 'Data arsip berhasil diupdate');
    }

    // Hapus data
    public function destroy($id)
    {
        $arsip = Arsip::findOrFail($id);
        $arsip->delete();

        return redirect()->route('arsip.index')->with('success', 'Data arsip berhasil dihapus');
    }
    public function cetak(Request $request)
    {
        $selectedIds = $request->all();
        // dd($selectedIds);
        if (empty($selectedIds)) {
            return redirect()->route('arsip.index')->with('error', 'Pilih minimal 1 data untuk dicetak!');
        }

        $arsip = Arsip::whereIn('id', $selectedIds)->get();

        return view('arsip.cetak', compact('arsip'));
    }

    public function cetakKelompok()
    {
        $arsip = Arsip::orderBy('no_arsip')
            ->get()
            ->groupBy('no_arsip'); // kelompokkan berdasarkan no_arsip

        return view('arsip.cetak-kelompok', compact('arsip'));
    }
}
