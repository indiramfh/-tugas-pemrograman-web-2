<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Departemen</title>
</head>
<body>
    <div class="container mt-4">
        <h2>Tambah Data Departemen</h2>
        <form action="/departemen" method="POST">
            @csrf
            <div>
                <label>Kode Departemen:</label>
                <input type="text" name="kode_departemen" required>
            </div>
            <div>
                <label>Nama Departemen:</label>
                <input type="text" name="nama_departemen" required>
            </div>
            <div>
                <label>Lokasi:</label>
                <input type="text" name="lokasi" required>
            </div>
            <div>
                <label>Kepala Departemen:</label>
                <input type="text" name="kepala_departemen" required>
            </div>
            <button type="submit">Simpan</button>
        </form>
    </div>
</body>
</html>