<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Materi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class MateriController extends Controller
{
    public function index(Request $request): View
    {
        $query = Materi::with('creator')->latest();

        if ($request->filled('search')) {
            $search = $request->string('search');
            $query->where(function ($q) use ($search) {
                $q->where('judul', 'like', "%{$search}%")
                  ->orWhere('kategori', 'like', "%{$search}%")
                  ->orWhere('deskripsi', 'like', "%{$search}%");
            });
        }

        if ($request->filled('tipe_konten')) {
            $query->where('tipe_konten', $request->string('tipe_konten'));
        }

        $materis = $query->paginate(10)->withQueryString();

        return view('admin.materi.index', compact('materis'));
    }

    public function create(): View
    {
        return view('admin.materi.form', [
            'materi' => new Materi(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateMateri($request);

        if ($validated['tipe_konten'] === 'file' && $request->hasFile('file_materi')) {
            $validated['file_path'] = $request->file('file_materi')->store('materi', 'public');
        }

        $validated['created_by'] = Auth::id();
        unset($validated['file_materi']);

        Materi::create($validated);

        return redirect()
            ->route('admin.materi.index')
            ->with('success', 'Materi baru berhasil ditambahkan.');
    }

    public function edit(Materi $materi): View
    {
        return view('admin.materi.form', compact('materi'));
    }

    public function update(Request $request, Materi $materi): RedirectResponse
    {
        $validated = $this->validateMateri($request, true);

        if ($validated['tipe_konten'] === 'file') {
            if ($request->hasFile('file_materi')) {
                if ($materi->file_path) {
                    Storage::disk('public')->delete($materi->file_path);
                }
                $validated['file_path'] = $request->file('file_materi')->store('materi', 'public');
            }
            $validated['konten'] = null;
            $validated['link_url'] = null;
        } elseif ($validated['tipe_konten'] === 'teks') {
            if ($materi->file_path) {
                Storage::disk('public')->delete($materi->file_path);
            }
            $validated['file_path'] = null;
            $validated['link_url'] = null;
        } elseif ($validated['tipe_konten'] === 'link') {
            if ($materi->file_path) {
                Storage::disk('public')->delete($materi->file_path);
            }
            $validated['file_path'] = null;
            $validated['konten'] = null;
        }

        unset($validated['file_materi']);

        $materi->update($validated);

        return redirect()
            ->route('admin.materi.index')
            ->with('success', 'Data materi berhasil diperbarui.');
    }

    public function destroy(Materi $materi): RedirectResponse
    {
        if ($materi->file_path) {
            Storage::disk('public')->delete($materi->file_path);
        }

        $materi->kelas()->detach();
        $materi->delete();

        return redirect()
            ->route('admin.materi.index')
            ->with('success', 'Materi berhasil dihapus.');
    }

    private function validateMateri(Request $request, bool $isUpdate = false): array
    {
        $fileRule = ($request->input('tipe_konten') === 'file' && !$isUpdate)
            ? ['required', 'file', 'mimes:pdf,doc,docx,ppt,pptx,jpg,jpeg,png', 'max:10240']
            : ['nullable', 'file', 'mimes:pdf,doc,docx,ppt,pptx,jpg,jpeg,png', 'max:10240'];

        return $request->validate([
            'judul' => ['required', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string'],
            'kategori' => ['nullable', 'string', 'max:100'],
            'tipe_konten' => ['required', 'in:teks,file,link'],
            'konten' => ['required_if:tipe_konten,teks', 'nullable', 'string'],
            'file_materi' => $fileRule,
            'link_url' => ['required_if:tipe_konten,link', 'nullable', 'url', 'max:500'],
        ]);
    }
}
