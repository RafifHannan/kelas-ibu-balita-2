@extends('layouts.app')

@section('title', 'Materi Edukasi')
@section('subtitle', 'Daftar materi pembelajaran untuk kelas Anda')

@section('content')
<div class="card" style="margin-bottom:20px;">
    <form method="GET" action="{{ route('materi.index') }}" style="display:flex; gap:10px;">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari judul materi atau kategori..." class="form-control">
        <button type="submit" class="btn btn-primary">Cari</button>
    </form>
</div>

<div style="display:grid; grid-template-columns:repeat(auto-fill, minmax(280px, 1fr)); gap:16px;">
    @forelse($materis as $materi)
        <div class="card" style="display:flex; flex-direction:column; justify-content:space-between;">
            <div>
                <div style="display:flex; justify-content:space-between; margin-bottom:10px;">
                    <span class="badge">{{ $materi->kategori ?? 'Umum' }}</span>
                    <small class="muted">{{ strtoupper($materi->tipe_konten) }}</small>
                </div>
                <h3 style="margin:0 0 8px;">{{ $materi->judul }}</h3>
                <p class="muted" style="font-size:13px;">{{ \Illuminate\Support\Str::limit($materi->deskripsi ?? strip_tags($materi->konten), 110) }}</p>
            </div>
            <div style="margin-top:14px; padding-top:10px; border-top:1px solid #e5e7eb; display:flex; justify-content:space-between; align-items:center;">
                <small class="muted">{{ $materi->created_at?->format('d M Y') }}</small>
                <a href="{{ route('materi.show', $materi) }}" class="btn btn-sm btn-primary">Buka Materi</a>
            </div>
        </div>
    @empty
        <div class="card" style="grid-column:1/-1; text-align:center; padding:32px;">
            <p class="muted" style="margin:0;">Belum ada materi yang dibagikan untuk kelas Anda saat ini.</p>
        </div>
    @endforelse
</div>

<div style="margin-top:16px;">
    {{ $materis->links() }}
</div>
@endsection
