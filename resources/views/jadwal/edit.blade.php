<!DOCTYPE html>
<html>
<head>
    <title>Edit Jadwal</title>
</head>
<body>
    <h1>Edit Jadwal Seragam</h1>

    <form action="{{ route('jadwal.update', $item->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label for="hari">Hari:</label>
        <input type="text" id="hari" name="hari" value="{{ $item->hari }}"><br><br>

        <label for="seragam">Seragam:</label>
        <textarea id="seragam" name="seragam" rows="4" style="width:100%; padding:8px; font-size:14px;">{{ $item->seragam }}</textarea><br><br>

        <button type="submit">Update</button>
    </form>
</body>
</html>
