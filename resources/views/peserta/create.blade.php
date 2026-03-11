<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    <form action="{{ route('peserta.store') }}" method="POST">
@csrf

<label>Jurusan</label><br>
<input type="text" name="jurusan" required><br><br>

<label>Gelombang</label><br>
<input type="text" name="gelombang" required><br><br>

<label>Nama Lengkap</label><br>
<input type="text" name="nama_lengkap"required><br><br>

<label>NIK</label><br>
<input type="text" name="nik" required><br><br>

<label>Kartu Keluarga</label><br>
<input type="text" name="kartu_keluarga" required><br><br>

<label>Jenis Kelamin</label><br>
<select name="jenis_kelamin" required>
    <option value="">-- Pilih --</option>
    <option value="Laki-laki">Laki-laki</option>
    <option value="Perempuan">Perempuan</option>
</select><br><br>

<label>Tempat Lahir</label><br>
<input type="text" name="tempat_lahir" required><br><br>

<label>Tanggal Lahir</label><br>
<input type="date" name="tanggal_lahir" required><br><br>

<label>Pendidikan Terakhir</label><br>
<input type="text" name="pendidikan_terakhir" required><br><br>

<label>Nama Sekolah</label><br>
<input type="text" name="nama_sekolah" required><br><br>

<label>Kejuruan</label><br>
<input type="text" name="kejuruan" required><br><br>

<label>No HP</label><br>
<input type="text" name="nomer_hp" required><br><br>

<label>Email</label><br>
<input type="email" name="email" required><br><br>

<label>Aktivitas Saat Ini</label><br>
<input type="text" name="aktivitas_saat_ini" required><br><br>

<label>Status</label><br>
<select name="status" required>
    <option value="1">Aktif</option>
    <option value="0">Tidak Aktif</option>
</select><br><br>

<button type="submit">Simpan</button>

</form>
</body>
</html>