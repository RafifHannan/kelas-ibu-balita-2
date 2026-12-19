@extends('layouts.app')

@section('title', 'Distribusi Materi')
@section('header', 'Distribusi Materi ke Kelas')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 h-fit">
        <h2 class="text-lg font-bold text-gray-900 mb-1">Bagikan Materi</h2>
        <p class="text-xs text-gray-500 mb-4">Pilih materi dan tentukan kelas tujuan distribusi.</p>

        @if($errors->any())
            <div class="mb-4 rounded-lg bg-red-50 border border-red-200 p-3 text-xs text-red-700">
                <ul class="list-disc pl-4 space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('admin.distribusi.store') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Pilih Materi *</label>
                <select name="materi_id" required class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">
                    <option value="">-- Pilih Materi --</option>
                    @foreach($materis as $materi)
                        <option value="{{ $materi->id }}">{{ $materi->judul }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Target Kelas *</label>
                <div class="max-h-52 overflow-y-auto border border-gray-200 rounded-lg p-3 space-y-2">
                    @forelse($kelasList as $kelas)
                        <label class="flex items-start gap-2 text-sm cursor-pointer">
                            <input type="checkbox" name="kelas_ids[]" value="{{ $kelas->id }}"
                                   class="mt-1 rounded border-gray-300 text-emerald-600">
                            <span>
                                <span class="font-medium text-gray-800">{{ $kelas->nama_kelas }}</span>
                                <span class="block text-xs text-gray-500">{{ $kelas->posyandu->nama ?? 'Posyandu' }}</span>
                            </span>
                        </label>
                    @empty
                        <p class="text-xs text-gray-500">Belum ada data kelas tersedia.</p>
                    @endforelse
                </div>
            </div>

            <button type="submit" class="w-full py-2 px-4 bg-emerald-600 text-white text-sm font-medium rounded-lg hover:bg-emerald-700">
                Distribusikan Materi
            </button>
        </form>
    </div>

    <div class="lg:col-span-2 bg-white rounded-xl shadow-sm border border-gray-200 p-6">
        <h2 class="text-lg font-bold text-gray-900 mb-4">Riwayat & Status Distribusi</h2>

        <div class="space-y-4">
            @forelse($materis as $materi)
                <div class="border border-gray-200 rounded-lg p-4">
                    <div class="flex items-center justify-between mb-2">
                        <h3 class="font-semibold text-gray-900">{{ $materi->judul }}</h3>
                        <span class="text-xs px-2 py-0.5 rounded bg-gray-100 text-gray-600">
                            {{ strtoupper($materi->tipe_konten) }}
                        </span>
                    </div>

                    @if($materi->kelas->isEmpty())
                        <p class="text-xs text-gray-400 italic">Belum didistribusikan ke kelas mana pun.</p>
                    @else
                        <div class="flex flex-wrap gap-2 mt-2">
                            @foreach($materi->kelas as $kelas)
                                <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs bg-emerald-50 text-emerald-800 border border-emerald-200">
                                    {{ $kelas->nama_kelas }}
                                    <form method="POST" action="{{ route('admin.distribusi.destroy', [$materi, $kelas]) }}" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-500 hover:text-red-700 font-bold" title="Cabut akses">&times;</button>
                                    </form>
                                </span>
                            @endforeach
                        </div>
                    @endif
                </div>
            @empty
                <p class="text-sm text-gray-500 text-center py-8">Belum ada materi untuk didistribusikan.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
