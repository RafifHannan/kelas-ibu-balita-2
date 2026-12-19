<?php

namespace App\Http\Controllers;

use App\Models\Materi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class MateriAksesController extends Controller
{
    public function index(Request $request): View
    {
        $user = Auth::user();
        $query = Materi::with(['kelas', 'creator'])->latest();

        if ($user->role === 'kader') {
            $query->whereHas('kelas', function ($q) use ($user) {
                $q->where('posyandu_id', $user->posyandu_id ?? 0);
            });
        } elseif ($user->role === 'ibu') {
            $query->whereHas('kelas', function ($q) use ($user) {
                $q->where('posyandu_id', $user->posyandu_id ?? 0)
                  ->orWhereHas('balita', fn ($b) => $b->where('ibu_wali_id', $user->ibu_wali_id ?? 0));
            });
        }

        if ($request->filled('search')) {
            $search = $request->string('search');
            $query->where(function ($q) use ($search) {
                $q->where('judul', 'like', "%{$search}%")
                  ->orWhere('kategori', 'like', "%{$search}%");
            });
        }

        $materis = $query->paginate(9)->withQueryString();

        return view('materi.index', compact('materis'));
    }

    public function show(Materi $materi): View
    {
        $user = Auth::user();

        if ($user->role === 'kader') {
            $hasAccess = $materi->kelas()->where('posyandu_id', $user->posyandu_id ?? 0)->exists();
            abort_unless($hasAccess, 403, 'Anda tidak memiliki akses ke materi ini.');
        } elseif ($user->role === 'ibu') {
            $hasAccess = $materi->kelas()
                ->where(function ($q) use ($user) {
                    $q->where('posyandu_id', $user->posyandu_id ?? 0)
                      ->orWhereHas('balita', fn ($b) => $b->where('ibu_wali_id', $user->ibu_wali_id ?? 0));
                })
                ->exists();
            abort_unless($hasAccess, 403, 'Materi ini belum dibagikan ke kelas Anda.');
        }

        $materi->load(['creator', 'kelas']);

        return view('materi.show', compact('materi'));
    }
}
