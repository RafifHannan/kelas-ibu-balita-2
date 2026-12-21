@extends('layouts.app')

@section('title', $materi->exists ? 'Edit Materi' : 'Tambah Materi')
@section('subtitle', 'Formulir pengelolaan konten pembelajaran kelas ibu balita')

@section('content')
<div class="card" style="max-width:760px;">
    @if($errors->any())
        <div class="alert alert-danger" style="margin-bottom:16px;">
            <ul style="margin:0; padding-left:18px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ $materi->exists ? route('admin.materi.update', $materi) : route('admin.materi.store') }}" enctype="multipart/form-data">
        @csrf
        @if($materi->exists)
            @method('PUT')
        @endif

        <div class="form-group" style="margin-bottom:14px;">
            <label>Judul Materi *</label>
            <input type="text" name="judul" value="{{ old('judul', $materi->judul) }}" required class="form-control">
        </div>

        <div style="display:grid; grid-template-columns:1fr 1fr; gap:14px; margin-bottom:14px;">
            <div class="form-group">
                <label>Kategori</label>
                <input type="text" name="kategori" value="{{ old('kategori', $materi->kategori) }}" placeholder="Contoh: Gizi Balita, Imunisasi" class="form-control">
            </div>

            <div class="form-group">
                <label>Tipe Konten *</label>
                <select name="tipe_konten" id="tipe_konten" class="form-control">
                    <option value="teks" @selected(old('tipe_konten', $materi->tipe_konten ?? 'teks') === 'teks')>Artikel Teks</option>
                    <option value="file" @selected(old('tipe_konten', $materi->tipe_konten) === 'file')>Dokumen / File</option>
                    <option value="link" @selected(old('tipe_konten', $materi->tipe_konten) === 'link')>Tautan Luar (URL)</option>
                </select>
            </div>
        </div>

        <div class="form-group" style="margin-bottom:14px;">
            <label>Deskripsi Singkat</label>
            <textarea name="deskripsi" rows="2" class="form-control">{{ old('deskripsi', $materi->deskripsi) }}</textarea>
        </div>

        <div id="field-teks" class="form-group" style="margin-bottom:14px;">
            <label>Isi Materi (Teks)</label>
            <textarea name="konten" rows="6" class="form-control">{{ old('konten', $materi->konten) }}</textarea>
        </div>

        <div id="field-file" class="form-group" style="margin-bottom:14px; display:none;">
            <label>Unggah File Materi (Maks. 10MB)</label>
            <input type="file" name="file_materi" class="form-control">
            @if($materi->file_path)
                <small class="muted">File saat ini: {{ basename($materi->file_path) }}</small>
            @endif
        </div>

        <div id="field-link" class="form-group" style="margin-bottom:14px; display:none;">
            <label>URL Tautan Materi</label>
            <input type="url" name="link_url" value="{{ old('link_url', $materi->link_url) }}" placeholder="https://..." class="form-control">
        </div>

        <div style="display:flex; justify-content:flex-end; gap:10px; margin-top:20px;">
            <a href="{{ route('admin.materi.index') }}" class="btn btn-outline">Batal</a>
            <button type="submit" class="btn btn-primary">{{ $materi->exists ? 'Simpan Perubahan' : 'Simpan Materi' }}</button>
        </div>
    </form>
</div>

<script>
    const tipeSelect = document.getElementById('tipe_konten');
    const fieldTeks = document.getElementById('field-teks');
    const fieldFile = document.getElementById('field-file');
    const fieldLink = document.getElementById('field-link');

    function toggleFields() {
        const val = tipeSelect.value;
        fieldTeks.style.display = val === 'teks' ? 'block' : 'none';
        fieldFile.style.display = val === 'file' ? 'block' : 'none';
        fieldLink.style.display = val === 'link' ? 'block' : 'none';
    }

    tipeSelect.addEventListener('change', toggleFields);
    toggleFields();
</script>
@endsection
