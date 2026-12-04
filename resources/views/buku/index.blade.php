<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Buku</title>
</head>
<body>

    <h1>Daftar Buku</h1>

    <p>
        Masuk sebagai {{ auth()->user()->name }}
        ({{ auth()->user()->role }})
    </p>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit">Keluar</button>
    </form>

    <p>Praktikum Pemrograman Web</p>

    <!-- Pesan berhasil -->
    @if (session('status'))
        <p style="color: green;">
            {{ session('status') }}
        </p>
    @endif

    <!-- Tombol tambah buku khusus admin -->
    @can('kelola-buku')
        <p>
            <a href="{{ route('buku.create') }}">+ Tambah Buku</a>
        </p>
    @endcan

    <!-- Form pencarian -->
    <form method="GET" action="{{ route('buku.index') }}">
        <p>
            Cari judul atau kode:
            <input type="text" name="cari" value="{{ $cari }}">
        </p>
        <button type="submit">Cari</button>
        <a href="{{ route('buku.index') }}">Reset</a>
    </form>

    <br>

    <!-- Tabel daftar buku -->
    <table border="1" cellpadding="8">
        <tr>
            <th>Kode</th>
            <th>Judul</th>
            <th>Kategori</th>

            @can('kelola-buku')
                <th>Aksi</th>
            @endcan
        </tr>

        @forelse ($bukus as $item)
            <tr>
                <td>{{ $item->kode }}</td>
                <td>{{ $item->judul }}</td>
                <td>{{ $item->kategori->nama }}</td>

                @can('kelola-buku')
                    <td>
                        <a href="{{ route('buku.edit', $item) }}">
                            Edit
                        </a>

                        <form action="{{ route('buku.destroy', $item) }}"
                              method="POST"
                              style="display:inline;">

                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                onclick="return confirm('Yakin ingin menghapus buku ini?')">
                                Hapus
                            </button>
                        </form>
                    </td>
                @endcan
            </tr>
        @empty
            <tr>
                <td colspan="{{ auth()->user()->can('kelola-buku') ? 4 : 3 }}">
                    Data buku tidak ditemukan.
                </td>
            </tr>
        @endforelse

    </table>

</body>
</html>
