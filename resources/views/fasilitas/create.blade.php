@extends('layouts.app')
@section('title', 'Tambah Fasilitas')
@section('content')

<div class="max-w-lg mx-auto">
    <div class="bg-white rounded-2xl shadow-sm p-8">
        <h3 class="text-lg font-bold text-gray-800 mb-6">Form Tambah Fasilitas</h3>

        @if($errors->any())
            <div class="mb-4 bg-red-50 border border-red-200 text-red-600 px-4 py-3 rounded-xl text-sm">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('fasilitas.store') }}" method="POST" class="space-y-5">
            @csrf
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Nama Fasilitas</label>
                <input type="text" name="nama_fasilitas" value="{{ old('nama_fasilitas') }}"
                    class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-purple-400 text-sm"
                    placeholder="Contoh: WiFi + AC + Kamar Mandi Dalam">
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Keterangan</label>
                <textarea name="keterangan" rows="3"
                    class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-purple-400 text-sm"
                    placeholder="Deskripsi fasilitas (opsional)">{{ old('keterangan') }}</textarea>
            </div>
            <div class="flex gap-3 pt-2">
                <button type="submit" class="px-6 py-3 rounded-xl text-white font-semibold text-sm hover:opacity-90 transition-all" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                    <i class="fas fa-save mr-2"></i>Simpan
                </button>
                <a href="{{ route('fasilitas.index') }}" class="px-6 py-3 rounded-xl bg-gray-100 text-gray-700 font-semibold text-sm hover:bg-gray-200 transition-all">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>

@endsection
