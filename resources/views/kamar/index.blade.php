@extends('layouts.app')
@section('title', 'Data Kamar')
@section('content')

<div class="flex items-center justify-between mb-6">
    <h3 class="text-lg font-bold text-gray-700">Daftar Kamar</h3>
    <a href="{{ route('kamar.create') }}" class="px-5 py-2.5 rounded-xl text-white text-sm font-semibold hover:opacity-90 transition-all flex items-center gap-2" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
        <i class="fas fa-plus"></i> Tambah Kamar
    </a>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    @forelse($kamar as $k)
    <div class="bg-white rounded-2xl shadow-sm overflow-hidden hover:shadow-md transition-all">
        <div class="h-48 bg-gray-100 overflow-hidden">
            @if($k->foto)
                <img src="{{ asset('storage/'.$k->foto) }}" alt="Foto Kamar" class="w-full h-full object-cover">
            @else
                <div class="w-full h-full flex items-center justify-center text-gray-300">
                    <i class="fas fa-image text-5xl"></i>
                </div>
            @endif
        </div>

        <div class="p-5">
            <div class="flex items-center justify-between mb-2">
                <h4 class="font-bold text-gray-800">Kamar {{ $k->nomor_kamar }}</h4>
                <span class="px-2 py-1 rounded-lg text-xs font-semibold
                    {{ $k->status == 'tersedia' ? 'bg-green-100 text-green-700' : ($k->status == 'terisi' ? 'bg-red-100 text-red-700' : 'bg-yellow-100 text-yellow-700') }}">
                    {{ ucfirst($k->status) }}
                </span>
            </div>
            <p class="text-xs text-gray-500 mb-1"><i class="fas fa-tag mr-1"></i> {{ ucfirst($k->tipe) }}</p>
            <p class="text-xs text-gray-500 mb-1"><i class="fas fa-wifi mr-1"></i> {{ $k->fasilitas->nama_fasilitas ?? '-' }}</p>
            <p class="text-sm font-bold text-purple-600 mt-2">Rp {{ number_format($k->harga_per_bulan, 0, ',', '.') }}/bulan</p>

            <div class="flex gap-2 mt-4">
                <a href="{{ route('kamar.edit', $k->id) }}" class="flex-1 text-center py-2 rounded-xl bg-yellow-100 text-yellow-700 text-xs font-semibold hover:bg-yellow-200 transition-all">
                    <i class="fas fa-edit"></i> Edit
                </a>
                <form action="{{ route('kamar.destroy', $k->id) }}" method="POST" onsubmit="return confirm('Hapus kamar ini?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="px-4 py-2 rounded-xl bg-red-100 text-red-700 text-xs font-semibold hover:bg-red-200 transition-all">
                        <i class="fas fa-trash"></i>
                    </button>
                </form>
            </div>
        </div>
    </div>
    @empty
        <div class="col-span-3 text-center py-16 text-gray-400">
            <i class="fas fa-door-open text-5xl mb-3 block"></i>
            <p>Belum ada data kamar</p>
        </div>
    @endforelse
</div>

@endsection
