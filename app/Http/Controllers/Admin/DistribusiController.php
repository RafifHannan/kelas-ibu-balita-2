<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kelas;
use App\Models\Materi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DistribusiController extends Controller
{
    public function index(): View
    {
        $materis = Materi::with(['kelas.posyandu'])->latest()->get();
        $kelasList = Kelas::with('posyandu')->orderBy('nama_kelas')->get();

        return view('admin.distribusi.index', compact('materis', 'kelasList'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'materi_id' => ['required', 'exists:materi,id'],
            'kelas_ids' => ['required', 'array', 'min:1'],
            'kelas_ids.*' => ['exists:kelas,id'],
        ]);

        $materi = Materi::findOrFail($validated['materi_id']);

        $syncData = [];
        foreach ($validated['kelas_ids'] as $kelasId) {
            $syncData[$kelasId] = ['distributed_at' => now()];
        }

        $materi->kelas()->syncWithoutDetaching($syncData);

        return redirect()
            ->route('admin.distribusi.index')
            ->with('success', 'Materi berhasil didistribusikan ke kelas terpilih.');
    }

    public function destroy(Materi $materi, Kelas $kelas): RedirectResponse
    {
        $materi->kelas()->detach($kelas->id);

        return redirect()
            ->route('admin.distribusi.index')
            ->with('success', 'Akses materi pada kelas tersebut berhasil dicabut.');
    }
}
