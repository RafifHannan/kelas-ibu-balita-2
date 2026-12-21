@extends('layouts.app')

@section('title', 'Distribusi Materi')
@section('subtitle', 'Bagikan materi pembelajaran ke kelas Posyandu sasaran')

@section('content')
<div style="display:grid; grid-template-columns:1fr 2fr; gap:20px; align-items:start;">
    <div class="card">
        <h3 style="margin-top:0;">Bagikan Materi</h3>
        @if($errors->any())
            <div class="alert alert-danger" style="margin-bottom:12px;">
                <ul style="margin:0; padding-left:16px;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('admin.distribusi.store') }}">
            @csrf
            <div class="form-group" style="margin-bottom:14px;">
                <label>Pilih Materi *</label>
                <select name="materi_id" required class="form-control">
                    <option value="">-- Pilih Materi --</option>
                    @foreach($materis as $materi)
                        <option value="{{ $materi->id }}">{{ $materi->judul }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group" style="margin-bottom:14px;">
                <label>Target Kelas *</label>
                <div style="max-height:220px; overflow-y:auto; border:1px solid #d1d5db; border-radius:6px; padding:10px;">
                    @forelse($kelasList as $kelas)
                        <label style="display:block; margin-bottom:8px; cursor:pointer;">
                            <input type="checkbox" name="kelas_ids[]" value="{{ $kelas->id }}">
                            <strong>{{ $kelas->nama_kelas }}</strong>
                            <span class="muted" style="font-size:12px;">({{ $kelas->posyandu->nama ?? 'Posyandu' }})</span>
                        </label>
                    @empty
                        <p class="muted" style="margin:0;">Belum ada data kelas tersedia.</p>
                    @endforelse
                </div>
            </div>

            <button type="submit" class="btn btn-primary" style="width:100%;">Distribusikan Materi</button>
        </form>
    </div>

    <div class="card">
        <h3 style="margin-top:0;">Status Distribusi Materi</h3>
        @forelse($materis as $materi)
            <div style="border:1px solid #e5e7eb; border-radius:8px; padding:14px; margin-bottom:12px;">
                <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:8px;">
                    <strong>{{ $materi->judul }}</strong>
                    <span class="badge">{{ strtoupper($materi->tipe_konten) }}</span>
                </div>

                @if($materi->kelas->isEmpty())
                    <p class="muted" style="margin:0; font-size:13px;">Belum didistribusikan ke kelas mana pun.</p>
                @else
                    <div style="display:flex; flex-wrap:wrap; gap:8px;">
                        @foreach($materi->kelas as $kelas)
                            <span class="badge" style="display:inline-flex; align-items:center; gap:6px;">
                                {{ $kelas->nama_kelas }}
                                <form method="POST" action="{{ route('admin.distribusi.destroy', [$materi, $kelas]) }}" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" style="border:none; background:none; color:#dc2626; font-weight:bold; cursor:pointer;" title="Cabut akses">&times;</button>
                                </form>
                            </span>
                        @endforeach
                    </div>
                @endif
            </div>
        @empty
            <p class="muted">Belum ada materi untuk didistribusikan.</p>
        @endforelse
    </div>
</div>
@endsection
