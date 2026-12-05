<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Departemen</title>
    <!-- CSS Bootstrap agar tampilannya rapi -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-4">
        <h2>Data Departemen</h2>
        
        <!-- Tombol Tambah Departemen -->
        <a href="/departemen/create" class="btn btn-primary mb-3">Tambah Departemen</a>

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kode Departemen</th>
                    <th>Nama Departemen</th>
                    <th>Lokasi</th>
                    <th>Kepala Departemen</th>

                    <td>
                        <a href="/departemen/{{ $item->id }}/edit">Edit</a>
                    </td>

                </tr>
            </thead>
            <tbody>
                @foreach($departemens as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $item->kode_departemen }}</td>
                    <td>{{ $item->nama_departemen }}</td>
                    <td>{{ $item->lokasi }}</td>
                    <td>{{ $item->kepala_departemen }}</td>

                    <tbody>
    @foreach($departemens as $index => $item)
    <tr>
        <td>{{ $index + 1 }}</td>
        <td>{{ $item->kode_departemen }}</td>
        <td>{{ $item->nama_departemen }}</td>
        <td>{{ $item->lokasi }}</td>
        <td>{{ $item->kepala_departemen }}</td>
        
        <!-- SIMPAN KODE TOMBOL AKSI DI SINI -->
        <td>
            <a href="/departemen/{{ $item->id }}/edit">Edit</a>
            
            <form action="/departemen/{{ $item->id }}" method="POST" style="display:inline;" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                @csrf
                @method('DELETE')
                <button type="submit" style="color: red; background: none; border: none; cursor: pointer;">Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</body>
</html>