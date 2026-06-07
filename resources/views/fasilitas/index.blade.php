@extends('layouts.app')
@section('title', 'Data Fasilitas')
@section('content')

<div class="flex items-center justify-between mb-6">
    <h3 class="text-lg font-bold text-gray-700">Daftar Fasilitas</h3>
    <a href="{{ route('fasilitas.create') }}" class="px-5 py-2.5 rounded-xl text-white text-sm font-semibold hover:opacity-90 transition-all flex items-center gap-2" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
        <i class="fas fa-plus"></i> Tambah Fasilitas
    </a>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-5">
    @forelse($fasilitas as $f)
    <div class="bg-white rounded-2xl shadow-sm p-6 hover:shadow-md transition-all">
        <div class="flex items-start justify-between mb-3">
            <div class="w-10 h-10 rounded-xl flex items-center justify-center bg-blue-100">
                <i class="fas fa-wifi text-blue-500"></i>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('fasilitas.edit', $f->id) }}" class="px-3 py-1.5 rounded-lg bg-yellow-100 text-yellow-700 text-xs font-semibold hover:bg-yellow-200 transition-all">
                    <i class="fas fa-edit"></i>
                </a>
                <form action="{{ route('fasilitas.destroy', $f->id) }}" method="POST" onsubmit="return confirm('Hapus fasilitas ini?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="px-3 py-1.5 rounded-lg bg-red-100 text-red-700 text-xs font-semibold hover:bg-red-200 transition-all">
                        <i class="fas fa-trash"></i>
                    </button>
                </form>
            </div>
        </div>
        <h4 class="font-bold text-gray-800 mb-1">{{ $f->nama_fasilitas }}</h4>
        <p class="text-xs text-gray-500 mb-3">{{ $f->keterangan ?? 'Tidak ada keterangan' }}</p>
        <p class="text-xs text-purple-600 font-semibold">
            <i class="fas fa-door-open mr-1"></i>
            Digunakan di {{ $f->kamar->count() }} kamar
        </p>
    </div>
    @empty
    <div class="col-span-3 text-center py-16 text-gray-400">
        <i class="fas fa-wifi text-5xl mb-3 block"></i>
        Belum ada data fasilitas
    </div>
    @endforelse
</div>

@endsection
