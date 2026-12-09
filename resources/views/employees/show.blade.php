<x-app>
    <x-slot:title>Detail Karyawan</x-slot:title>

    <div class="card shadow-sm">
        <div class="card-header bg-info text-white">
            <h4 class="mb-0">Detail Informasi Karyawan</h4>
        </div>
        <div class="card-body">
            <table class="table table-bordered">
                <tr>
                    <th style="width: 200px;">NIP</th>
                    <td>{{ $employee->nip }}</td>
                </tr>
                <tr>
                    <th>Nama Lengkap</th>
                    <td>{{ $employee->nama }}</td>
                </tr>
                <tr>
                    <th>Email</th>
                    <td>{{ $employee->email }}</td>
                </tr>
                <tr>
                    <th>Telepon</th>
                    <td>{{ $employee->telepon }}</td>
                </tr>
                <tr>
                    <th>Jabatan</th>
                    <td>{{ $employee->jabatan }}</td>
                </tr>
                <tr>
                    <th>Departemen</th>
                    <td>{{ $employee->departemen ? $employee->departemen->nama_departemen : '-' }}</td>
                </tr>
                <tr>
                    <th>Status Pegawai</th>
                    <td>{{ $employee->status }}</td>
                </tr>
            </table>

            <a href="{{ route('employees.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
    </div>
</x-app>