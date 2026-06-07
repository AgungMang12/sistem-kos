<?php

namespace App\Http\Controllers;

use App\Models\Kamar;
use App\Models\Fasilitas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class KamarController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $kamar = Kamar::with('fasilitas')->get();
        return view('kamar.index', compact('kamar'));
    }

    public function create()
    {
        $fasilitas = Fasilitas::all();
        return view('kamar.create', compact('fasilitas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nomor_kamar' => 'required',
            'tipe' => 'required',
            'harga_per_bulan' => 'required|numeric',
            'status' => 'required',
            'fasilitas_id' => 'required',
            'foto' => 'nullable|image|mimes:jpeg,jpg|max:2048',
        ]);

        $data = $request->all();

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('kamar', 'public');
        }

        Kamar::create($data);
        return redirect()->route('kamar.index')->with('success', 'Kamar berhasil ditambahkan!');
    }

    public function show(Kamar $kamar)
    {
        return redirect()->route('kamar.index');
    }

    public function edit(Kamar $kamar)
    {
        $fasilitas = Fasilitas::all();
        return view('kamar.edit', compact('kamar', 'fasilitas'));
    }

    public function update(Request $request, Kamar $kamar)
    {
        $request->validate([
            'nomor_kamar' => 'required',
            'tipe' => 'required',
            'harga_per_bulan' => 'required|numeric',
            'status' => 'required',
            'fasilitas_id' => 'required',
            'foto' => 'nullable|image|mimes:jpeg,jpg|max:2048',
        ]);

        $data = $request->all();

        if ($request->hasFile('foto')) {
            if ($kamar->foto) Storage::disk('public')->delete($kamar->foto);
            $data['foto'] = $request->file('foto')->store('kamar', 'public');
        }

        $kamar->update($data);
        return redirect()->route('kamar.index')->with('success', 'Kamar berhasil diupdate!');
    }

    public function destroy(Kamar $kamar)
    {
        if ($kamar->foto) Storage::disk('public')->delete($kamar->foto);
        $kamar->delete();
        return redirect()->route('kamar.index')->with('success', 'Kamar berhasil dihapus!');
    }
}
