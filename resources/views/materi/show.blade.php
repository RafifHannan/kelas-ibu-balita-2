@extends('layouts.app')

@section('title', $materi->judul)
@section('subtitle', 'Detail materi pembelajaran kelas ibu balita')

@section('content')
<div class="card" style="max-width:820px;">
    <div style="border-bottom:1px solid #e5e7eb; padding-bottom:14px; margin-bottom:18px;">
        <div style="display:flex; gap:10px; align-items:center; margin-bottom:8px;">
            <span class="badge">{{ $materi->kategori ?? 'Umum' }}</span>
            <small class="muted">Dipublikasikan {{ $materi->created_at?->format('d M Y') }}</small>
        </div>
        <h2 style="margin:0;">{{ $materi->judul }}</h2>
        @if($materi->deskripsi)
            <p class="muted" style="margin:8px 0 0;">{{ $materi->deskripsi }}</p>
        @endif
    </div>

    <div style="margin-bottom:20px;">
        @if($materi->tipe_konten === 'teks')
            <div style="white-space:pre-line; line-height:1.6;">{{ $materi->konten }}</div>
        @elseif($materi->tipe_konten === 'file' && $materi->file_path)
            <div style="padding:16px; border:1px solid #d1d5db; border-radius:8px; display:flex; justify-content:space-between; align-items:center;">
                <div>
                    <strong>Dokumen Lampiran Materi</strong>
                    <div class="muted" style="font-size:12px;">{{ basename($materi->file_path) }}</div>
                </div>
                <a href="{{ asset('storage/' . $materi->file_path) }}" target="_blank" class="btn btn-primary">Unduh / Buka File</a>
            </div>
        @elseif($materi->tipe_konten === 'link' && $materi->link_url)
            <div style="padding:16px; border:1px solid #d1d5db; border-radius:8px; display:flex; justify-content:space-between; align-items:center;">
                <div>
                    <strong>Tautan Materi Eksternal</strong>
                    <div class="muted" style="font-size:12px;">{{ $materi->link_url }}</div>
                </div>
                <a href="{{ $materi->link_url }}" target="_blank" rel="noopener noreferrer" class="btn btn-primary">Kunjungi Tautan</a>
            </div>
        @endif
    </div>

    <a href="{{ route('materi.index') }}" class="btn btn-outline">&larr; Kembali ke Daftar Materi</a>
</div>
@endsection
