<x-app>
    <x-slot:title>Data Karyawan</x-slot:title>

    @if (session('success'))
        <div class="alert alert-success" role="alert">{{ session('success') }}</div>
    @endif

    <a class="btn btn-primary mb-3" href="{{ route('employees.create') }}" role="button">Tambah Karyawan</a>

    <div class="table-responsive">
        <table class="table table-bordered border-dark table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th scope="col">#</th>
                    <th scope="col">NIP</th>
                    <th scope="col">Nama</th>
                    <th scope="col">Jabatan</th>
                    <th scope="col">Departemen</th>
                    <th scope="col">Status</th>
                    <th scope="col" style="width: 180px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($employees as $employee)
                    <tr>
                        <th scope="row">{{ $loop->iteration }}</th>
                        <td>{{ $employee->nip }}</td>
                        <td>
                            <div class="fw-semibold">{{ $employee->nama }}</div>
                            @if ($employee->email)
                                <small class="text-body-secondary">{{ $employee->email }}</small>
                            @endif
                        </td>
                        <td>{{ $employee->jabatan }}</td>
                        <!-- Menampilkan nama departemen dari relasi Eloquent -->
                        <td>{{ $employee->departemen ? $employee->departemen->nama_departemen : '-' }}</td>
                        <td>{{ $employee->status }}</td>
                        <td>
                            <a class="btn btn-info btn-sm text-white" href="{{ route('employees.show', $employee) }}" role="button">Detail</a>
                            <a class="btn btn-warning btn-sm" href="{{ route('employees.edit', $employee) }}" role="button">Edit</a>
                            <form method="POST" action="{{ route('employees.destroy', $employee) }}" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm"
                                    onclick="return confirm('Hapus data karyawan ini?')">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="py-4 text-center text-body-secondary">Belum ada data karyawan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</x-app>