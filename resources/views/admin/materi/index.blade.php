@extends('layouts.app')

@section('title', 'Manajemen Materi')
@section('header', 'Manajemen Materi Kelas Ibu Balita')

@section('content')
<div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h2 class="text-xl font-bold text-gray-900">Daftar Materi Pembelajaran</h2>
            <p class="text-sm text-gray-500">Kelola modul teks, dokumen file, maupun tautan referensi untuk kelas.</p>
        </div>
        <a href="{{ route('admin.materi.create') }}"
           class="inline-flex items-center justify-center px-4 py-2 bg-emerald-600 text-white text-sm font-medium rounded-lg hover:bg-emerald-700 transition">
            + Tambah Materi
        </a>
    </div>

    <form method="GET" action="{{ route('admin.materi.index') }}" class="grid grid-cols-1 sm:grid-cols-4 gap-3 mb-6">
        <input type="text" name="search" value="{{ request('search') }}"
               placeholder="Cari judul atau kategori..."
               class="sm:col-span-2 rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none">
        <select name="tipe_konten" class="rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none">
            <option value="">Semua Tipe Konten</option>
            <option value="teks" @selected(request('tipe_konten') === 'teks')>Artikel Teks</option>
            <option value="file" @selected(request('tipe_konten') === 'file')>Dokumen / File</option>
            <option value="link" @selected(request('tipe_konten') === 'link')>Tautan Luar (Link)</option>
        </select>
        <div class="flex gap-2">
            <button type="submit" class="flex-1 bg-gray-800 text-white text-sm font-medium rounded-lg px-4 py-2 hover:bg-gray-900">
                Filter
            </button>
            @if(request()->hasAny(['search', 'tipe_konten']))
                <a href="{{ route('admin.materi.index') }}" class="px-3 py-2 text-sm text-gray-600 border border-gray-300 rounded-lg hover:bg-gray-50">
                    Reset
                </a>
            @endif
        </div>
    </form>

    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-50 text-left text-gray-600 uppercase text-xs">
                <tr>
                    <th class="px-4 py-3">Judul Materi</th>
                    <th class="px-4 py-3">Kategori</th>
                    <th class="px-4 py-3">Tipe</th>
                    <th class="px-4 py-3">Dibuat Oleh</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($materis as $materi)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3">
                            <div class="font-medium text-gray-900">{{ $materi->judul }}</div>
                            @if($materi->deskripsi)
                                <div class="text-xs text-gray-500">{{ $materi->deskripsi }}</div>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-gray-600">{{ $materi->kategori ?? '-' }}</td>
                        <td class="px-4 py-3">
                            <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-medium bg-emerald-100 text-emerald-800">
                                {{ strtoupper($materi->tipe_konten) }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-gray-600">{{ $materi->creator->name ?? 'Admin' }}</td>
                        <td class="px-4 py-3 text-right space-x-2">
                            <a href="{{ route('admin.materi.edit', $materi) }}"
                               class="text-amber-600 hover:text-amber-800 font-medium">Edit</a>
                            <form method="POST" action="{{ route('admin.materi.destroy', $materi) }}"
                                  class="inline" onsubmit="return confirm('Yakin ingin menghapus materi ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-800 font-medium">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-8 text-center text-gray-500">
                            Belum ada data materi yang tersedia.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $materis->links() }}
    </div>
</div>
@endsection
