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
     <h2>Edit Volume Limas Segi Empat</h2>
    <form action="{{  route('volumelimas.update',$limas->id) }}" method="post">
        @csrf
        @method('PUT')
        <label for="">Luas Alas</label>
        <input type="number" step="any" name="luas_alas"  value="{{ $limas->luas_alas }}" required><br><br>
        <label for="">tinggi</label>
        <input type="number" step="any" name="tinggi" value="{{ $limas->tinggi }}" required><br><br>
        <button type="submit">Update</button>
    </form>
     
</body>
</html>