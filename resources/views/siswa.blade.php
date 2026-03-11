<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{ $title ?? '' }}</title>
</head>
<body>
    <h3>{{ $title ?? '' }}</h3>
    <a href="{{ route('siswa.create') }}">tambah siswa</a>
    <table width="100%" border="1">
        <thead>
            <tr>
                <th>no</th>
                <th>nama</th>
                <th>nilai</th>
                <th>Status</th>
            </tr>
        </thead>

        <tbody>
        @foreach ($siswa as $index => $item)
        <tr>
            <td>{{ $index += 1 }}</td>
            <td>{{ $item['nama'] }}</td>
            <td>{{ $item['nilai'] }}</td>
            <td>{{ $status = $item['nilai'] >= 75 ? 'lulus':'tidak lulus' }}
                {{-- @if ($item['nilai'] >=75)
                <span>lulus</span>
                    @else
                    <span>tidak lulus</span>
                @endif --}}
            </td>
        </tr>
        @endforeach
    </tbody>
    </table>
</body>
</html>