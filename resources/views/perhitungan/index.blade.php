<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>

<body>
    <h2>Perhitungan</h2>
    <a href="{{ url('navbar') }}">kembali</a>
    <form action="{{ route('perhitungan.store') }}" method="post">
        @csrf
        <input type="number" name="angka1" placeholder="Angka pertama" required><br><br>
        <select name="operator" required>
            <option value="">-- Pilih Operator --</option>
            <option value="+">+</option>
            <option value="-">-</option>
            <option value="*">*</option>
            <option value="/">/</option>
        </select><br><br>

        <input type="number" name="angka2" placeholder="Angka kedua" required><br><br>

        <button type="submit" name="hitung">Hitung</button>
    </form>
    @isset($hasil)
        <h3>Hasil : {{ $hasil }}</h3>
    @endisset
</body>

</html>
