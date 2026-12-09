<x-app>
    <x-slot:title>Data Departemen</x-slot:title>

    @if (session('success'))
        <div class="alert alert-success" role="alert">{{ session('success') }}</div>
    @endif

    <a class="btn btn-primary mb-3" href="{{ route('departemen.create') }}" role="button">Tambah Departemen</a>

    <div class="table-responsive">
        <table class="table table-bordered border-dark table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th scope="col">#</th>
                    <th scope="col">Kode</th>
                    <th scope="col">Nama Departemen</th>
                    <th scope="col">Lokasi</th>
                    <th scope="col">Kepala Departemen</th>
                    <th scope="col" style="width: 180px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($departemens as $dept)
                    <tr>
                        <th scope="row">{{ $loop->iteration }}</th>
                        <td>{{ $dept->kode }}</td>
                        <td>{{ $dept->nama_departemen }}</td>
                        <td>{{ $dept->lokasi }}</td>
                        <td>{{ $dept->kepala }}</td>
                        <td>
                            <a class="btn btn-info btn-sm text-white" href="{{ route('departemen.show', $dept) }}" role="button">Detail</a>
                            <a class="btn btn-warning btn-sm" href="{{ route('departemen.edit', $dept) }}" role="button">Edit</a>
                            <form method="POST" action="{{ route('departemen.destroy', $dept) }}" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm"
                                    onclick="return confirm('Hapus departemen ini?')">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="py-4 text-center text-body-secondary">Belum ada data departemen.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-app>