@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')

<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <div class="bg-white rounded-2xl p-6 shadow-sm">
        <div class="flex items-center justify-between mb-4">
            <p class="text-sm font-medium text-gray-500">Total Kamar</p>
            <div class="w-10 h-10 rounded-xl flex items-center justify-center" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                <i class="fas fa-door-open text-white text-sm"></i>
            </div>
        </div>
        <p class="text-3xl font-bold text-gray-800">{{ $totalKamar }}</p>
        <p class="text-xs text-gray-400 mt-1">Tersedia: {{ $kamarTersedia }} | Terisi: {{ $kamarTerisi }}</p>
    </div>

    <div class="bg-white rounded-2xl p-6 shadow-sm">
        <div class="flex items-center justify-between mb-4">
            <p class="text-sm font-medium text-gray-500">Total Penghuni Aktif</p>
            <div class="w-10 h-10 rounded-xl flex items-center justify-center bg-green-500">
                <i class="fas fa-users text-white text-sm"></i>
            </div>
        </div>
        <p class="text-3xl font-bold text-gray-800">{{ $totalPenghuni }}</p>
        <p class="text-xs text-gray-400 mt-1">Penghuni aktif saat ini</p>
    </div>

    <div class="bg-white rounded-2xl p-6 shadow-sm">
        <div class="flex items-center justify-between mb-4">
            <p class="text-sm font-medium text-gray-500">Total Pemasukan</p>
            <div class="w-10 h-10 rounded-xl flex items-center justify-center bg-yellow-500">
                <i class="fas fa-money-bill text-white text-sm"></i>
            </div>
        </div>
        <p class="text-3xl font-bold text-gray-800">Rp {{ number_format($totalPemasukan, 0, ',', '.') }}</p>
        <p class="text-xs text-red-400 mt-1"><i class="fas fa-exclamation-circle"></i> {{ $pembayaranBelumLunas }} belum lunas</p>
    </div>
</div>

<div class="grid grid-cols-2 md:grid-cols-4 gap-4">
    <a href="{{ route('kamar.create') }}" class="bg-white rounded-2xl p-5 shadow-sm hover:shadow-md transition-all text-center group">
        <div class="w-12 h-12 rounded-xl mx-auto mb-3 flex items-center justify-center group-hover:scale-110 transition-transform" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
            <i class="fas fa-plus text-white"></i>
        </div>
        <p class="text-sm font-semibold text-gray-700">Tambah Kamar</p>
    </a>
    <a href="{{ route('penghuni.create') }}" class="bg-white rounded-2xl p-5 shadow-sm hover:shadow-md transition-all text-center group">
        <div class="w-12 h-12 rounded-xl mx-auto mb-3 flex items-center justify-center bg-green-500 group-hover:scale-110 transition-transform">
            <i class="fas fa-user-plus text-white"></i>
        </div>
        <p class="text-sm font-semibold text-gray-700">Tambah Penghuni</p>
    </a>
    <a href="{{ route('pembayaran.create') }}" class="bg-white rounded-2xl p-5 shadow-sm hover:shadow-md transition-all text-center group">
        <div class="w-12 h-12 rounded-xl mx-auto mb-3 flex items-center justify-center bg-yellow-500 group-hover:scale-110 transition-transform">
            <i class="fas fa-file-invoice-dollar text-white"></i>
        </div>
        <p class="text-sm font-semibold text-gray-700">Catat Pembayaran</p>
    </a>
    <a href="{{ route('fasilitas.create') }}" class="bg-white rounded-2xl p-5 shadow-sm hover:shadow-md transition-all text-center group">
        <div class="w-12 h-12 rounded-xl mx-auto mb-3 flex items-center justify-center bg-blue-500 group-hover:scale-110 transition-transform">
            <i class="fas fa-wifi text-white"></i>
        </div>
        <p class="text-sm font-semibold text-gray-700">Tambah Fasilitas</p>
    </a>
</div>

@endsection
