@extends('layouts.app')
@section('title', 'Tambah Kamar')
@section('content')

<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-2xl shadow-sm p-8">
        <h3 class="text-lg font-bold text-gray-800 mb-6">Form Tambah Kamar</h3>

        @if($errors->any())
            <div class="mb-4 bg-red-50 border border-red-200 text-red-600 px-4 py-3 rounded-xl text-sm">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('kamar.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Nomor Kamar</label>
                    <input type="text" name="nomor_kamar" value="{{ old('nomor_kamar') }}"
                        class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-purple-400 text-sm" placeholder="Contoh: A1">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Tipe Kamar</label>
                    <select name="tipe" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-purple-400 text-sm">
                        <option value="">-- Pilih Tipe --</option>
                        <option value="standar" {{ old('tipe')=='standar'?'selected':'' }}>Standar</option>
                        <option value="deluxe" {{ old('tipe')=='deluxe'?'selected':'' }}>Deluxe</option>
                        <option value="vip" {{ old('tipe')=='vip'?'selected':'' }}>VIP</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Harga per Bulan (Rp)</label>
                    <input type="number" name="harga_per_bulan" value="{{ old('harga_per_bulan') }}"
                        class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-purple-400 text-sm" placeholder="500000">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Status</label>
                    <select name="status" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-purple-400 text-sm">
                        <option value="tersedia" {{ old('status')=='tersedia'?'selected':'' }}>Tersedia</option>
                        <option value="terisi" {{ old('status')=='terisi'?'selected':'' }}>Terisi</option>
                        <option value="maintenance" {{ old('status')=='maintenance'?'selected':'' }}>Maintenance</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Fasilitas</label>
                <select name="fasilitas_id" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-purple-400 text-sm">
                    <option value="">-- Pilih Fasilitas --</option>
                    @foreach($fasilitas as $f)
                        <option value="{{ $f->id }}" {{ old('fasilitas_id')==$f->id?'selected':'' }}>{{ $f->nama_fasilitas }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Foto Kamar (JPEG)</label>
                <input type="file" name="foto" accept="image/jpeg"
                    class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-purple-400 text-sm">
            </div>

            <div class="flex gap-3 pt-2">
                <button type="submit" class="px-6 py-3 rounded-xl text-white font-semibold text-sm hover:opacity-90 transition-all" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                    <i class="fas fa-save mr-2"></i>Simpan
                </button>
                <a href="{{ route('kamar.index') }}" class="px-6 py-3 rounded-xl bg-gray-100 text-gray-700 font-semibold text-sm hover:bg-gray-200 transition-all">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>

@endsection
