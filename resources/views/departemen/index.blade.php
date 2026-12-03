<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Departemen</title>
    <!-- Tambahkan CSS bootstrap atau styling Anda di sini -->
</head>
<body>
    <div class="container mt-4">
        <h2>Data Departemen</h2>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kode Departemen</th>
                    <th>Nama Departemen</th>
                    <th>Lokasi</th>
                    <th>Kepala Departemen</th>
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
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</body>
</html>