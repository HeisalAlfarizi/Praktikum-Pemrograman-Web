<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\Rule;

class BukuController extends Controller
{
    // Menampilkan seluruh buku
    public function index(Request $request): View
{
    $cari = $request->query('cari');

    $bukus = Buku::with('kategori')
        ->when($cari, function ($query, $cari) {
            $query->where(function ($q) use ($cari) {
                $q->where('kode', 'like', "%{$cari}%")
                  ->orWhere('judul', 'like', "%{$cari}%");
            });
        })
        ->orderBy('id')
        ->get();

    return view('buku.index', [
        'bukus' => $bukus,
        'cari' => $cari,
    ]);
}

    // Menampilkan form tambah buku
    public function create(): View
    {
        return view('buku.form', [
            'buku' => new Buku(),
            'kategoris' => Kategori::orderBy('nama')->get()
        ]);
    }

    // Menyimpan buku baru
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'kode' => ['required', 'max:10', 'unique:bukus,kode'],
            'judul' => ['required', 'max:255'],
            'kategori_id' => ['required', 'exists:kategoris,id'],
        ]);

        Buku::create($data);

        return redirect()->route('buku.index')
            ->with('status', 'Buku ditambahkan.');
    }

    // Menampilkan form edit
    public function edit(Buku $buku): View
    {
        return view('buku.form', [
            'buku' => $buku,
            'kategoris' => Kategori::orderBy('nama')->get()
        ]);
    }

    // Memperbarui data buku
    public function update(Request $request, Buku $buku): RedirectResponse
    {
        $data = $request->validate([
            'kode' => [
                'required',
                'max:10',
                Rule::unique('bukus', 'kode')->ignore($buku->id)
            ],
            'judul' => ['required', 'max:255'],
            'kategori_id' => ['required', 'exists:kategoris,id'],
        ]);

        $buku->update($data);

        return redirect()->route('buku.index')
            ->with('status', 'Buku diperbarui.');
    }

    // Menghapus buku
    public function destroy(Buku $buku): RedirectResponse
    {
        $buku->delete();

        return redirect()->route('buku.index')
            ->with('status', 'Buku dihapus.');
    }
}
