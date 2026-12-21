@extends('layouts.app')

@section('title', 'Manajemen Materi')
@section('subtitle', 'Kelola modul teks, dokumen file, dan tautan pembelajaran kelas')

@section('content')
<div class="card">
    <div class="card-header" style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px;">
        <div>
            <h2 style="margin:0;">Daftar Materi Pembelajaran</h2>
            <p class="muted" style="margin:4px 0 0;">Total {{ $materis->total() }} materi terdaftar</p>
        </div>
        <a href="{{ route('admin.materi.create') }}" class="btn btn-primary">+ Tambah Materi</a>
    </div>

    <form method="GET" action="{{ route('admin.materi.index') }}" style="display:flex; gap:10px; flex-wrap:wrap; margin:16px 0;">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari judul atau kategori..." class="form-control" style="max-width:280px;">
        <select name="tipe_konten" class="form-control" style="max-width:200px;">
            <option value="">Semua Tipe Konten</option>
            <option value="teks" @selected(request('tipe_konten') === 'teks')>Artikel Teks</option>
            <option value="file" @selected(request('tipe_konten') === 'file')>Dokumen / File</option>
            <option value="link" @selected(request('tipe_konten') === 'link')>Tautan Luar (URL)</option>
        </select>
        <button type="submit" class="btn btn-secondary">Filter</button>
        @if(request()->hasAny(['search', 'tipe_konten']))
            <a href="{{ route('admin.materi.index') }}" class="btn btn-outline">Reset</a>
        @endif
    </form>

    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Judul Materi</th>
                    <th>Kategori</th>
                    <th>Tipe</th>
                    <th>Dibuat Oleh</th>
                    <th style="text-align:right;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($materis as $materi)
                    <tr>
                        <td>
                            <strong>{{ $materi->judul }}</strong>
                            @if($materi->deskripsi)
                                <div class="muted" style="font-size:12px;">{{ $materi->deskripsi }}</div>
                            @endif
                        </td>
                        <td>{{ $materi->kategori ?? '-' }}</td>
                        <td><span class="badge">{{ strtoupper($materi->tipe_konten) }}</span></td>
                        <td>{{ $materi->creator->name ?? 'Admin' }}</td>
                        <td style="text-align:right; white-space:nowrap;">
                            <a href="{{ route('admin.materi.edit', $materi) }}" class="btn btn-sm btn-warning">Edit</a>
                            <form method="POST" action="{{ route('admin.materi.destroy', $materi) }}" style="display:inline;" onsubmit="return confirm('Yakin ingin menghapus materi ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align:center; padding:24px;" class="muted">Belum ada data materi yang tersedia.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div style="margin-top:16px;">
        {{ $materis->links() }}
    </div>
</div>
@endsection
