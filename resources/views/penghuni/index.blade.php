@extends('layouts.app')
@section('title', 'Data Penghuni')
@section('content')

<div class="flex items-center justify-between mb-6">
    <h3 class="text-lg font-bold text-gray-700">Daftar Penghuni</h3>
    <a href="{{ route('penghuni.create') }}" class="px-5 py-2.5 rounded-xl text-white text-sm font-semibold hover:opacity-90 transition-all flex items-center gap-2" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
        <i class="fas fa-plus"></i> Tambah Penghuni
    </a>
</div>

<div class="bg-white rounded-2xl shadow-sm overflow-hidden">
    <table class="w-full text-sm">
        <thead>
            <tr class="bg-gray-50 border-b border-gray-100">
                <th class="text-left px-6 py-4 font-semibold text-gray-600">No</th>
                <th class="text-left px-6 py-4 font-semibold text-gray-600">Nama</th>
                <th class="text-left px-6 py-4 font-semibold text-gray-600">NIK</th>
                <th class="text-left px-6 py-4 font-semibold text-gray-600">No. Telepon</th>
                <th class="text-left px-6 py-4 font-semibold text-gray-600">Kamar</th>
                <th class="text-left px-6 py-4 font-semibold text-gray-600">Tgl Masuk</th>
                <th class="text-left px-6 py-4 font-semibold text-gray-600">Status</th>
                <th class="text-left px-6 py-4 font-semibold text-gray-600">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-50">
            @forelse($penghuni as $i => $p)
            <tr class="hover:bg-gray-50 transition-all">
                <td class="px-6 py-4 text-gray-500">{{ $i + 1 }}</td>
                <td class="px-6 py-4 font-semibold text-gray-800">{{ $p->nama }}</td>
                <td class="px-6 py-4 text-gray-600">{{ $p->nik }}</td>
                <td class="px-6 py-4 text-gray-600">{{ $p->no_telepon }}</td>
                <td class="px-6 py-4">
                    <span class="px-2 py-1 bg-purple-100 text-purple-700 rounded-lg text-xs font-semibold">
                        Kamar {{ $p->kamar->nomor_kamar ?? '-' }}
                    </span>
                </td>
                <td class="px-6 py-4 text-gray-600">{{ \Carbon\Carbon::parse($p->tanggal_masuk)->format('d M Y') }}</td>
                <td class="px-6 py-4">
                    <span class="px-2 py-1 rounded-lg text-xs font-semibold {{ $p->status == 'aktif' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                        {{ ucfirst($p->status) }}
                    </span>
                </td>
                <td class="px-6 py-4">
                    <div class="flex gap-2">
                        <a href="{{ route('penghuni.edit', $p->id) }}" class="px-3 py-1.5 rounded-lg bg-yellow-100 text-yellow-700 text-xs font-semibold hover:bg-yellow-200 transition-all">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form action="{{ route('penghuni.destroy', $p->id) }}" method="POST" onsubmit="return confirm('Hapus penghuni ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="px-3 py-1.5 rounded-lg bg-red-100 text-red-700 text-xs font-semibold hover:bg-red-200 transition-all">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="8" class="px-6 py-16 text-center text-gray-400">
                    <i class="fas fa-users text-4xl mb-3 block"></i>
                    Belum ada data penghuni
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection
