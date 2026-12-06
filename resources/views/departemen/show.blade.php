<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Departemen</title>
</head>
<body>
    <div class="container mt-4" style="padding: 20px;">
        <h2>Detail Data Departemen</h2>
        <hr>
        <p><strong>ID:</strong> {{ $departemen->id }}</p>
        <p><strong>Kode Departemen:</strong> {{ $departemen->kode_departemen }}</p>
        <p><strong>Nama Departemen:</strong> {{ $departemen->nama_departemen }}</p>
        <p><strong>Lokasi:</strong> {{ $departemen->lokasi }}</p>
        <p><strong>Kepala Departemen:</strong> {{ $departemen->kepala_departemen }}</p>
        <p><strong>Dibuat Pada:</strong> {{ $departemen->created_at }}</p>
        
        <br>
        <a href="/departemen" style="padding: 5px 10px; background: gray; color: white; text-decoration: none;">Kembali</a>
    </div>
</body>
</html>