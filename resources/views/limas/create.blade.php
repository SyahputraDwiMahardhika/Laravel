<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    <a href="{{ url('navbar') }}">kembali</a>
     <h2>Volume Limas Segi Empat</h2>
    <form action="{{ route('volumelimas.store') }}" method="post">
        @csrf
        <label for="">Luas Alas</label>
        <input type="number" step="any" name="luas_alas" required><br><br>
        <label for="">tinggi</label>
        <input type="number" step="any" name="tinggi" required><br><br>
        <button type="submit">Hitung & Simpan</button>
    </form>
     
</body>
</html>