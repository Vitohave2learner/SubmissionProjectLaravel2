<!DOCTYPE html>
<html>
<head>
    <title>Data Berita</title>
</head>
<body>

    <h2>Data Berita</h2>

    @if (session('success'))
        <p>{{ session('success') }}</p>
    @endif

    <a href="{{ route('berita.create') }}">Tambah Berita</a>

    <br><br>

    <table border="1" cellpadding="8" cellspacing="0">

        <thead>
            <tr>
                <th>No</th>
                <th>Judul Berita</th>
                <th>Isi Berita</th>
                <th>Kategori Berita</th>
                <th>Tanggal Dibuat</th>
            </tr>
        </thead>

        <tbody>

            @foreach ($berita as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->judul_berita }}</td>
                    <td>{{ Str::limit($item->isi_berita, 100) }}</td>
                    <td>{{ $item->kategori_berita }}</td>
                    <td>{{ $item->created_at }}</td>
                </tr>
            @endforeach

            @if ($berita->isEmpty())
                <tr>
                    <td colspan="5">Belum ada data berita</td>
                </tr>
            @endif

        </tbody>

    </table>

</body>
</html>