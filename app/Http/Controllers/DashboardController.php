<?php

namespace App\Http\Controllers;

use App\Models\Kamar;
use App\Models\Penghuni;
use App\Models\Pembayaran;
use App\Models\Fasilitas;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $totalKamar = Kamar::count();
        $kamarTersedia = Kamar::where('status', 'tersedia')->count();
        $kamarTerisi = Kamar::where('status', 'terisi')->count();
        $totalPenghuni = Penghuni::where('status', 'aktif')->count();
        $totalPemasukan = Pembayaran::where('status_bayar', 'lunas')->sum('jumlah_bayar');
        $pembayaranBelumLunas = Pembayaran::where('status_bayar', 'belum_lunas')->count();

        return view('dashboard', compact(
            'totalKamar', 'kamarTersedia', 'kamarTerisi',
            'totalPenghuni', 'totalPemasukan', 'pembayaranBelumLunas'
        ));
    }
}
