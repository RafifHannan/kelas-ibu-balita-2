@extends('layouts.app')

@section('title', 'Materi Pembelajaran')
@section('header', 'Materi Kelas Ibu Balita')

@section('content')
<div class="space-y-6">
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
        <form method="GET" action="{{ route('materi.index') }}" class="flex flex-col sm:flex-row gap-3">
            <input type="text" name="search" value="{{ request('search') }}"
                   placeholder="Cari judul materi atau kategori..."
                   class="flex-1 rounded-lg border border-gray-300 px-3 py-2 text-sm">
            <button type="submit" class="px-5 py-2 bg-emerald-600 text-white text-sm font-medium rounded-lg hover:bg-emerald-700">
                Cari Materi
            </button>
        </form>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($materis as $materi)
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5 flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between gap-2 mb-3">
                        <span class="text-xs font-medium px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald-800">
                            {{ $materi->kategori ?? 'Umum' }}
                        </span>
                        <span class="text-xs text-gray-500 uppercase">{{ $materi->tipe_konten }}</span>
                    </div>
                    <h3 class="font-bold text-gray-900 text-base mb-2">{{ $materi->judul }}</h3>
                    <p class="text-sm text-gray-600 mb-4">
                        {{ \Illuminate\Support\Str::limit($materi->deskripsi ?? strip_tags($materi->konten), 110) }}
                    </p>
                </div>

                <div class="pt-4 border-t border-gray-100 flex items-center justify-between">
                    <span class="text-xs text-gray-400">{{ $materi->created_at?->format('d M Y') }}</span>
                    <a href="{{ route('materi.show', $materi) }}"
                       class="text-sm font-medium text-emerald-600 hover:text-emerald-800">
                        Buka Materi &rarr;
                    </a>
                </div>
            </div>
        @empty
            <div class="col-span-full bg-white rounded-xl border border-gray-200 p-10 text-center text-gray-500 text-sm">
                Belum ada materi yang dibagikan untuk kelas Anda saat ini.
            </div>
        @endforelse
    </div>

    <div>
        {{ $materis->links() }}
    </div>
</div>
@endsection
