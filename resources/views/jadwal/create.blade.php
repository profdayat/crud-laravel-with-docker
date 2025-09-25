<!DOCTYPE html>
<html>
<head>
    <title>Tambah Jadwal</title>
</head>
<body>
    <h1>Tambah Jadwal Baru</h1>

    <form action="{{ route('jadwal.store') }}" method="POST">
        @csrf
        <label>Hari:</label><br>
        <input type="text" name="hari" style="width:200px; padding:5px;"><br><br>

        <label>Seragam:</label><br>
        <textarea name="seragam" rows="3" style="width:300px; padding:5px;"></textarea><br><br>

        <button type="submit">Simpan</button>
    </form>
</body>
</html>
