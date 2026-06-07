<?php

namespace App\Http\Controllers;

use App\Models\Penghuni;
use App\Models\Kamar;
use Illuminate\Http\Request;

class PenghuniController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $penghuni = Penghuni::with('kamar')->get();
        return view('penghuni.index', compact('penghuni'));
    }

    public function create()
    {
        $kamar = Kamar::where('status', 'tersedia')->get();
        return view('penghuni.create', compact('kamar'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'nik' => 'required|unique:penghuni,nik|digits:16',
            'no_telepon' => 'required',
            'alamat_asal' => 'required',
            'tanggal_masuk' => 'required|date',
            'kamar_id' => 'required',
        ]);

        Penghuni::create($request->all());
        Kamar::findOrFail($request->kamar_id)->update(['status' => 'terisi']);
        return redirect()->route('penghuni.index')->with('success', 'Penghuni berhasil ditambahkan!');
    }

    public function show(Penghuni $penghuni)
    {
        return redirect()->route('penghuni.index');
    }

    public function edit(Penghuni $penghuni)
    {
        $kamar = Kamar::where('status', 'tersedia')->orWhere('id', $penghuni->kamar_id)->get();
        return view('penghuni.edit', compact('penghuni', 'kamar'));
    }

    public function update(Request $request, Penghuni $penghuni)
    {
        $request->validate([
            'nama' => 'required',
            'nik' => 'required|digits:16|unique:penghuni,nik,' . $penghuni->id,
            'no_telepon' => 'required',
            'alamat_asal' => 'required',
            'tanggal_masuk' => 'required|date',
            'kamar_id' => 'required',
        ]);

        if ($penghuni->kamar_id != $request->kamar_id) {
            Kamar::findOrFail($penghuni->kamar_id)->update(['status' => 'tersedia']);
            Kamar::findOrFail($request->kamar_id)->update(['status' => 'terisi']);
        }

        $penghuni->update($request->all());
        return redirect()->route('penghuni.index')->with('success', 'Data penghuni berhasil diupdate!');
    }

    public function destroy(Penghuni $penghuni)
    {
        Kamar::findOrFail($penghuni->kamar_id)->update(['status' => 'tersedia']);
        $penghuni->delete();
        return redirect()->route('penghuni.index')->with('success', 'Penghuni berhasil dihapus!');
    }
}
