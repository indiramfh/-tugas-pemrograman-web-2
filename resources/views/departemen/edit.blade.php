<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Departemen</title>
</head>
<body>
    <div class="container mt-4">
        <h2>Ubah Data Departemen</h2>
        <form action="/departemen/{{ $departemen->id }}" method="POST">
            @csrf
            @method('PUT')
            <div>
                <label>Kode Departemen:</label>
                <input type="text" name="kode_departemen" value="{{ $departemen->kode_departemen }}" required>
            </div>
            <div>
                <label>Nama Departemen:</label>
                <input type="text" name="nama_departemen" value="{{ $departemen->nama_departemen }}" required>
            </div>
            <div>
                <label>Lokasi:</label>
                <input type="text" name="lokasi" value="{{ $departemen->lokasi }}" required>
            </div>
            <div>
                <label>Kepala Departemen:</label>
                <input type="text" name="kepala_departemen" value="{{ $departemen->kepala_departemen }}" required>
            </div>
            <button type="submit">Update</button>
        </form>
    </div>
</body>
</html>