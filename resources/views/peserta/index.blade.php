<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>

<body>
    <h2>Data Peserta Pelatihan</h2>
    <a href="{{ route('peserta.create') }}">Create</a>
    <table border="1" cellpadding="10">
        <thead>
            <tr>
                <th>No</th>
                <th>Jurusan</th>
                <th>Gelombang</th>
                <th>Nama Lengkap</th>
                <th>NIK</th>
                <th>No KK</th>
                <th>Jenis Kelamin</th>
                <th>Tempat Lahir</th>
                <th>Tanggal Lahir</th>
                <th>Pendidikan</th>
                <th>Nama Sekolah</th>
                <th>Kejuruan</th>
                <th>No HP</th>
                <th>Email</th>
                <th>Aktivitas</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($peserta as $no => $p)
                <tr>
                    <td>{{ $no + 1 }}</td>
                    <td>{{ $p->jurusan }}</td>
                    <td>{{ $p->gelombang }}</td>
                    <td>{{ $p->nama_lengkap }}</td>
                    <td>{{ $p->nik }}</td>
                    <td>{{ $p->kartu_keluarga }}</td>
                    <td>{{ $p->jenis_kelamin }}</td>
                    <td>{{ $p->tempat_lahir }}</td>
                    <td>{{ $p->tanggal_lahir }}</td>
                    <td>{{ $p->pendidikan_terakhir }}</td>
                    <td>{{ $p->nama_sekolah }}</td>
                    <td>{{ $p->kejuruan }}</td>
                    <td>{{ $p->nomer_hp }}</td>
                    <td>{{ $p->email }}</td>
                    <td>{{ $p->aktivitas_saat_ini }}</td>
                    <td>{{ $p->status }}</td>
                    <td>
                        <a href="{{ route('peserta.edit', $p->id) }}">Edit</a>


                        <form action="{{ route('peserta.destroy', $p->id) }}" method="post" onclick="return confirm('Yakin ingin dihapus?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>

</html>
