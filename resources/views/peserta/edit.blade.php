<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>

<body>

    <h2>Edit</h2>
    <form action="{{ route('peserta.update', $peserta->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Jurusan</label><br>
        <input type="text" name="jurusan" value="{{ $peserta->jurusan }}"><br><br>

        <label>Gelombang</label><br>
        <input type="text" name="gelombang" value="{{ $peserta->gelombang }}"><br><br>

        <label>Nama Lengkap</label><br>
        <input type="text" name="nama_lengkap" value="{{ $peserta->nama_lengkap }}"><br><br>

        <label>NIK</label><br>
        <input type="text" name="nik" value="{{ $peserta->nik }}"><br><br>

        <label>Kartu Keluarga</label><br>
        <input type="text" name="kartu_keluarga" value="{{ $peserta->kartu_keluarga }}"><br><br>

        <label>Jenis Kelamin</label><br>
        <select name="jenis_kelamin">
            <option value="">-- Pilih --</option>

            <option value="Laki-laki" {{ $peserta->jenis_kelamin == 'Laki-laki' ? 'selected' : '' }}>
                Laki-laki
            </option>

            <option value="Perempuan" {{ $peserta->jenis_kelamin == 'Perempuan' ? 'selected' : '' }}>
                Perempuan
            </option>
        </select><br><br>

        <label>Tempat Lahir</label><br>
        <input type="text" name="tempat_lahir" value="{{ $peserta->tempat_lahir }}"><br><br>

        <label>Tanggal Lahir</label><br>
        <input type="date" name="tanggal_lahir" value="{{ $peserta->tanggal_lahir }}"><br><br>

        <label>Pendidikan Terakhir</label><br>
        <input type="text" name="pendidikan_terakhir" value="{{ $peserta->pendidikan_terakhir }}"><br><br>

        <label>Nama Sekolah</label><br>
        <input type="text" name="nama_sekolah" value="{{ $peserta->nama_sekolah }}"><br><br>

        <label>Kejuruan</label><br>
        <input type="text" name="kejuruan" value="{{ $peserta->kejuruan }}"><br><br>

        <label>No HP</label><br>
        <input type="text" name="nomer_hp" value="{{ $peserta->nomer_hp }}"><br><br>

        <label>Email</label><br>
        <input type="email" name="email" value="{{ $peserta->email }}"><br><br>

        <label>Aktivitas Saat Ini</label><br>
        <input type="text" name="aktivitas_saat_ini" value="{{ $peserta->aktivitas_saat_ini }}"><br><br>

        <label>Status</label><br>
        <select name="status">
            <option value="1" {{ $peserta->status == 1 ? 'selected' : '' }}>Aktif</option>
            <option value="0" {{ $peserta->status == 0 ? 'selected' : '' }}>Tidak Aktif</option>
        </select><br><br>

        <button type="submit">Simpan</button>

    </form>
</body>

</html>
