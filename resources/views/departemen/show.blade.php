<x-app>
    <x-slot:title>Detail Departemen</x-slot:title>

    <div class="card shadow-sm">
        <div class="card-header bg-info text-white">
            <h4 class="mb-0">Detail Informasi Departemen</h4>
        </div>
        <div class="card-body">
            <table class="table table-bordered">
                <tr>
                    <th style="width: 200px;">Kode Departemen</th>
                    <td>{{ $departemen->kode }}</td>
                </tr>
                <tr>
                    <th>Nama Departemen</th>
                    <td>{{ $departemen->nama_departemen }}</td>
                </tr>
                <tr>
                    <th>Lokasi</th>
                    <td>{{ $departemen->lokasi }}</td>
                </tr>
                <tr>
                    <th>Kepala Departemen</th>
                    <td>{{ $departemen->kepala }}</td>
                </tr>
            </table>

            <a href="{{ route('departemen.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
    </div>
</x-app>