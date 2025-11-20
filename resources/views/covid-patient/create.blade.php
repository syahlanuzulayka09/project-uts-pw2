<!DOCTYPE html>
<html>
<head>
    <title>Tambah Pasien Covid</title>
</head>
<body>
    <h1>Form Tambah Pasien Covid</h1>

    <form action="{{ route('covid.store') }}" method="POST">
        @csrf
        <label>Nama Pasien:</label><br>
        <input type="text" name="nama_pasien" required><br><br>

        <label>Umur:</label><br>
        <input type="number" name="umur" required><br><br>

        <label>Jenis Kelamin:</label><br>
        <select name="jenis_kelamin" required>
            <option value="Laki-laki">Laki-laki</option>
            <option value="Perempuan">Perempuan</option>
        </select><br><br>

        <label>Alamat:</label><br>
        <textarea name="alamat" required></textarea><br><br>

        <label>Status Covid:</label><br>
        <select name="status_covid" required>
            <option value="Positif">Positif</option>
            <option value="Negatif">Negatif</option>
            <option value="Sembuh">Sembuh</option>
        </select><br><br>

        <label>Tanggal Periksa:</label><br>
        <input type="date" name="tanggal_periksa" required><br><br>

        <button type="submit">Simpan</button>
    </form>

    <br>
    <a href="{{ route('covid.index') }}">Kembali ke daftar pasien</a>
</body>
</html>
