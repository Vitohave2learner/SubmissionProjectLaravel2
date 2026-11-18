
<!DOCTYPE html>
<html>
<head>
    <title>Tambah Mata Kuliah</title>
</head>
<body>

    <h1>Tambah Mata Kuliah</h1>

    <form action="{{ route('matakuliah.store') }}" method="POST">

        @csrf

        <label>Kode Mata Kuliah</label><br>
        <input
            type="text"
            name="kode_matakuliah"
            value="{{ old('kode_matakuliah') }}"
            required
        >

        @error('kode_matakuliah')
            <p>{{ $message }}</p>
        @enderror

        <br><br>

        <label>Nama Mata Kuliah</label><br>
        <input
            type="text"
            name="nama_matakuliah"
            value="{{ old('nama_matakuliah') }}"
            required
        >

        @error('nama_matakuliah')
            <p>{{ $message }}</p>
        @enderror

        <br><br>

        <label>Jumlah SKS</label><br>
        <input
            type="number"
            name="sks"
            min="1"
            max="6"
            step="1"
            value="{{ old('sks') }}"
            required
        >

        @error('sks')
            <p>{{ $message }}</p>
        @enderror

        <br><br>

        <button type="submit">Simpan</button>

    </form>

    <br>

    <a href="{{ route('matakuliah.index') }}">
        Kembali
    </a>

</body>
</html>
