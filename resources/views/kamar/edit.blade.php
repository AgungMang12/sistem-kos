@extends('layouts.app')
@section('title', 'Edit Kamar')
@section('content')

<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-2xl shadow-sm p-8">
        <h3 class="text-lg font-bold text-gray-800 mb-6">Edit Kamar {{ $kamar->nomor_kamar }}</h3>

        @if($errors->any())
            <div class="mb-4 bg-red-50 border border-red-200 text-red-600 px-4 py-3 rounded-xl text-sm">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('kamar.update', $kamar->id) }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf @method('PUT')

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Nomor Kamar</label>
                    <input type="text" name="nomor_kamar" value="{{ old('nomor_kamar', $kamar->nomor_kamar) }}"
                        class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-purple-400 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Tipe Kamar</label>
                    <select name="tipe" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-purple-400 text-sm">
                        <option value="standar" {{ $kamar->tipe=='standar'?'selected':'' }}>Standar</option>
                        <option value="deluxe" {{ $kamar->tipe=='deluxe'?'selected':'' }}>Deluxe</option>
                        <option value="vip" {{ $kamar->tipe=='vip'?'selected':'' }}>VIP</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Harga per Bulan (Rp)</label>
                    <input type="number" name="harga_per_bulan" value="{{ old('harga_per_bulan', $kamar->harga_per_bulan) }}"
                        class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-purple-400 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Status</label>
                    <select name="status" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-purple-400 text-sm">
                        <option value="tersedia" {{ $kamar->status=='tersedia'?'selected':'' }}>Tersedia</option>
                        <option value="terisi" {{ $kamar->status=='terisi'?'selected':'' }}>Terisi</option>
                        <option value="maintenance" {{ $kamar->status=='maintenance'?'selected':'' }}>Maintenance</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Fasilitas</label>
                <select name="fasilitas_id" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-purple-400 text-sm">
                    @foreach($fasilitas as $f)
                        <option value="{{ $f->id }}" {{ $kamar->fasilitas_id==$f->id?'selected':'' }}>{{ $f->nama_fasilitas }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Foto Kamar (JPEG)</label>
                @if($kamar->foto)
                    <img src="{{ asset('storage/'.$kamar->foto) }}" class="w-32 h-24 object-cover rounded-xl mb-2">
                @endif
                <input type="file" name="foto" accept="image/jpeg"
                    class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-purple-400 text-sm">
                <p class="text-xs text-gray-400 mt-1">Kosongkan jika tidak ingin mengganti foto</p>
            </div>

            <div class="flex gap-3 pt-2">
                <button type="submit" class="px-6 py-3 rounded-xl text-white font-semibold text-sm hover:opacity-90 transition-all" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                    <i class="fas fa-save mr-2"></i>Update
                </button>
                <a href="{{ route('kamar.index') }}" class="px-6 py-3 rounded-xl bg-gray-100 text-gray-700 font-semibold text-sm hover:bg-gray-200 transition-all">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>

@endsection
