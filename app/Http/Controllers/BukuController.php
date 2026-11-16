<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BukuController extends Controller
{
    // Menampilkan daftar buku dan melakukan pencarian
    public function index(Request $request): View
    {
        $cari = trim((string) $request->query('cari', ''));

        $buku = array_values(array_filter(
            Buku::contoh(),
            fn ($item) => $cari === '' ||
                stripos($item['judul'], $cari) !== false
        ));

        return view('buku.index', compact('buku', 'cari'));
    }

    // Menampilkan detail buku berdasarkan kode
    public function show(string $kode): View
    {
        foreach (Buku::contoh() as $item) {
            if ($item['kode'] === $kode) {
                return view('buku.show', ['buku' => $item]);
            }
        }

        // Menampilkan halaman 404 jika kode tidak ditemukan
        abort(404);
    }
}
