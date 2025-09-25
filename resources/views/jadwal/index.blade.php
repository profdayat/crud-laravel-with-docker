<!DOCTYPE html>
<html>
<head>
    <title>Jadwal Seragam</title>
</head>
<body>
    <h1>Jadwal Seragam Mingguan</h1>
    <a href="{{ route('jadwal.create') }}">
        <button style="padding:5px 10px; margin-bottom:10px;">Tambah Baru</button>
    </a>
    <table border="1" cellpadding="8" cellspacing="0">
        <tr>
            <th>Hari</th>
            <th>Seragam</th>
            <th colspan='2'>Action</th> <!-- Kolom action -->
        </tr>
        @foreach($jadwal as $item)
        <tr>
            <td>{{ $item->hari }}</td>
            <td>{{ $item->seragam }}</td>
            <td>
                <a href="{{ route('jadwal.edit', $item->id) }}">Edit</a>
            </td>
            <td>
                <form action="{{ route('jadwal.destroy', $item->id) }}" method="POST" style="display:inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" onclick="return confirm('Yakin ingin hapus?')">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach
    </table>
</body>
</html>
