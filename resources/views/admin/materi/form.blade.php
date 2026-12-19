@extends('layouts.app')

@section('title', $materi->exists ? 'Edit Materi' : 'Tambah Materi')
@section('header', $materi->exists ? 'Edit Materi Pembelajaran' : 'Tambah Materi Baru')

@section('content')
<div class="max-w-3xl bg-white rounded-xl shadow-sm border border-gray-200 p-6">
    @if($errors->any())
        <div class="mb-4 rounded-lg bg-red-50 border border-red-200 p-4 text-sm text-red-700">
            <ul class="list-disc pl-5 space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST"
          action="{{ $materi->exists ? route('admin.materi.update', $materi) : route('admin.materi.store') }}"
          enctype="multipart/form-data"
          class="space-y-5">
        @csrf
        @if($materi->exists)
            @method('PUT')
        @endif

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Judul Materi *</label>
            <input type="text" name="judul" value="{{ old('judul', $materi->judul) }}" required
                   class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Kategori</label>
                <input type="text" name="kategori" value="{{ old('kategori', $materi->kategori) }}"
                       placeholder="Contoh: Gizi Balita, Imunisasi"
                       class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Tipe Konten *</label>
                <select name="tipe_konten" id="tipe_konten" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">
                    <option value="teks" @selected(old('tipe_konten', $materi->tipe_konten ?? 'teks') === 'teks')>Artikel Teks</option>
                    <option value="file" @selected(old('tipe_konten', $materi->tipe_konten) === 'file')>Dokumen / File</option>
                    <option value="link" @selected(old('tipe_konten', $materi->tipe_konten) === 'link')>Tautan Luar (URL)</option>
                </select>
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi Singkat</label>
            <textarea name="deskripsi" rows="2" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">{{ old('deskripsi', $materi->deskripsi) }}</textarea>
        </div>

        <div id="field-teks">
            <label class="block text-sm font-medium text-gray-700 mb-1">Isi Materi (Teks)</label>
            <textarea name="konten" rows="6" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">{{ old('konten', $materi->konten) }}</textarea>
        </div>

        <div id="field-file" class="hidden">
            <label class="block text-sm font-medium text-gray-700 mb-1">Unggah File Materi (Maks. 10MB)</label>
            <input type="file" name="file_materi" class="w-full text-sm text-gray-600">
            @if($materi->file_path)
                <p class="mt-1 text-xs text-gray-500">File saat ini: {{ basename($materi->file_path) }}</p>
            @endif
        </div>

        <div id="field-link" class="hidden">
            <label class="block text-sm font-medium text-gray-700 mb-1">URL Tautan Materi</label>
            <input type="url" name="link_url" value="{{ old('link_url', $materi->link_url) }}" placeholder="https://..."
                   class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">
        </div>

        <div class="flex items-center justify-end gap-3 pt-4 border-t border-gray-200">
            <a href="{{ route('admin.materi.index') }}" class="px-4 py-2 text-sm text-gray-700 border border-gray-300 rounded-lg hover:bg-gray-50">
                Batal
            </a>
            <button type="submit" class="px-5 py-2 bg-emerald-600 text-white text-sm font-medium rounded-lg hover:bg-emerald-700">
                {{ $materi->exists ? 'Simpan Perubahan' : 'Simpan Materi' }}
            </button>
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
        fieldTeks.classList.toggle('hidden', val !== 'teks');
        fieldFile.classList.toggle('hidden', val !== 'file');
        fieldLink.classList.toggle('hidden', val !== 'link');
    }

    tipeSelect.addEventListener('change', toggleFields);
    toggleFields();
</script>
@endsection
