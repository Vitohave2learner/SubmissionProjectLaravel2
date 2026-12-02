<!DOCTYPE html>
<html>
<head>
    <title>Tambah Berita</title>
</head>
<body>

    <h2>Form Tambah Berita</h2>

    <form action="{{ route('berita.store') }}" method="POST">
        @csrf

        <table>
            <tr>
                <td>Judul Berita</td>
                <td>
                    <input type="text" name="judul_berita"
                        value="{{ old('judul_berita') }}">
                    @error('judul_berita')
                        {{ $message }}
                    @enderror
                </td>
            </tr>

            <tr>
                <td>Isi Berita</td>
                <td>
                    <textarea name="isi_berita" rows="5" cols="30">
                        {{ old('isi_berita') }}
                    </textarea>
                    @error('isi_berita')
                        {{ $message }}
                    @enderror
                </td>
            </tr>

            <tr>
                <td>Kategori Berita</td>
                <td>
                    <select name="kategori_berita">
                        <option value="">Pilih Kategori</option>
                        <option value="Politik">Politik</option>
                        <option value="Ekonomi">Ekonomi</option>
                        <option value="Olahraga">Olahraga</option>
                        <option value="Teknologi">Teknologi</option>
                        <option value="Pendidikan">Pendidikan</option>
                    </select>

                    @error('kategori_berita')
                        {{ $message }}
                    @enderror
                </td>
            </tr>

            <tr>
                <td></td>
                <td>
                    <button type="submit">Simpan</button>
                    <a href="{{ route('berita.index') }}">Kembali</a>
                </td>
            </tr>
        </table>

    </form>

</body>
</html>