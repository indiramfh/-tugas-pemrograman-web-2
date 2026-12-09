<x-app>
    <x-slot:title>Tambah Departemen</x-slot:title>

    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Form Tambah Data Departemen</h4>
        </div>
        <div class="card-body">
            <form action="{{ route('departemen.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Kode Departemen</label>
                    <input type="text" name="kode" class="form-control @error('kode') is-invalid @enderror" value="{{ old('kode') }}" required>
                    @error('kode')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Nama Departemen</label>
                    <input type="text" name="nama_departemen" class="form-control @error('nama_departemen') is-invalid @enderror" value="{{ old('nama_departemen') }}" required>
                    @error('nama_departemen')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Lokasi</label>
                    <input type="text" name="lokasi" class="form-control @error('lokasi') is-invalid @enderror" value="{{ old('lokasi') }}" required>
                    @error('lokasi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Kepala Departemen</label>
                    <input type="text" name="kepala" class="form-control @error('kepala') is-invalid @enderror" value="{{ old('kepala') }}" required>
                    @error('kepala')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-success">Simpan Data</button>
                <a href="{{ route('departemen.index') }}" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>
</x-app>