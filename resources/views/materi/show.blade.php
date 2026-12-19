@extends('layouts.app')

@section('title', $materi->judul)
@section('header', 'Detail Materi Pembelajaran')

@section('content')
<div class="max-w-4xl bg-white rounded-xl shadow-sm border border-gray-200 p-6 space-y-6">
    <div class="border-b border-gray-200 pb-4">
        <div class="flex items-center gap-2 mb-2">
            <span class="text-xs font-medium px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald-800">
                {{ $materi->kategori ?? 'Umum' }}
            </span>
            <span class="text-xs text-gray-500">
                Dipublikasikan {{ $materi->created_at?->format('d M Y') }}
            </span>
        </div>
        <h2 class="text-2xl font-bold text-gray-900">{{ $materi->judul }}</h2>
        @if($materi->deskripsi)
            <p class="text-sm text-gray-600 mt-2">{{ $materi->deskripsi }}</p>
        @endif
    </div>

    <div class="prose max-w-none text-gray-800">
        @if($materi->tipe_konten === 'teks')
            <div class="whitespace-pre-line leading-relaxed text-sm">
                {{ $materi->konten }}
            </div>
        @elseif($materi->tipe_konten === 'file' && $materi->file_path)
            <div class="p-5 bg-gray-50 border border-gray-200 rounded-lg flex items-center justify-between">
                <div>
                    <p class="font-medium text-gray-900 text-sm">Dokumen Lampiran Materi</p>
                    <p class="text-xs text-gray-500">{{ basename($materi->file_path) }}</p>
                </div>
                <a href="{{ asset('storage/' . $materi->file_path) }}" target="_blank"
                   class="px-4 py-2 bg-emerald-600 text-white text-sm font-medium rounded-lg hover:bg-emerald-700">
                    Unduh / Buka File
                </a>
            </div>
        @elseif($materi->tipe_konten === 'link' && $materi->link_url)
            <div class="p-5 bg-blue-50 border border-blue-200 rounded-lg flex items-center justify-between">
                <div>
                    <p class="font-medium text-blue-900 text-sm">Tautan Materi Eksternal</p>
                    <p class="text-xs text-blue-700 break-all">{{ $materi->link_url }}</p>
                </div>
                <a href="{{ $materi->link_url }}" target="_blank" rel="noopener noreferrer"
                   class="px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700">
                    Kunjungi Tautan
                </a>
            </div>
        @endif
    </div>

    <div class="pt-4 border-t border-gray-200">
        <a href="{{ route('materi.index') }}" class="text-sm font-medium text-gray-600 hover:text-gray-900">
            &larr; Kembali ke Daftar Materi
        </a>
    </div>
</div>
@endsection
