<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use App\Models\Penghuni;
use Illuminate\Http\Request;

class PembayaranController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $pembayaran = Pembayaran::with('penghuni.kamar')->get();
        return view('pembayaran.index', compact('pembayaran'));
    }

    public function create()
    {
        $penghuni = Penghuni::where('status', 'aktif')->get();
        return view('pembayaran.create', compact('penghuni'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'penghuni_id' => 'required',
            'tanggal_bayar' => 'required|date',
            'bulan_bayar' => 'required',
            'jumlah_bayar' => 'required|numeric',
            'status_bayar' => 'required',
        ]);

        Pembayaran::create($request->all());
        return redirect()->route('pembayaran.index')->with('success', 'Pembayaran berhasil dicatat!');
    }

    public function show(Pembayaran $pembayaran)
    {
        return redirect()->route('pembayaran.index');
    }

    public function edit(Pembayaran $pembayaran)
    {
        $penghuni = Penghuni::where('status', 'aktif')->get();
        return view('pembayaran.edit', compact('pembayaran', 'penghuni'));
    }

    public function update(Request $request, Pembayaran $pembayaran)
    {
        $request->validate([
            'penghuni_id' => 'required',
            'tanggal_bayar' => 'required|date',
            'bulan_bayar' => 'required',
            'jumlah_bayar' => 'required|numeric',
            'status_bayar' => 'required',
        ]);

        $pembayaran->update($request->all());
        return redirect()->route('pembayaran.index')->with('success', 'Pembayaran berhasil diupdate!');
    }

    public function destroy(Pembayaran $pembayaran)
    {
        $pembayaran->delete();
        return redirect()->route('pembayaran.index')->with('success', 'Pembayaran berhasil dihapus!');
    }
}
