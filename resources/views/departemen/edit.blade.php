<x-app>
    <x-slot:title>Edit Departemen</x-slot:title>

    <div class="card shadow-sm">
        <div class="card-header bg-warning text-dark">
            <h4 class="mb-0">Form Ubah Data Departemen</h4>
        </div>
        <div class="card-body">
            <form action="{{ route('departemen.update', $departemen->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Kode Departemen</label>
                    <input type="text" name="kode" class="form-control @error('kode') is-invalid @enderror" value="{{ old('kode', $departemen->kode) }}" required>
                    @error('kode')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Nama Departemen</label>
                    <input type="text" name="nama_departemen" class="form-control @error('nama_departemen') is-invalid @enderror" value="{{ old('nama_departemen', $departemen->nama_departemen) }}" required>
                    @error('nama_departemen')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Lokasi</label>
                    <input type="text" name="lokasi" class="form-control @error('lokasi') is-invalid @enderror" value="{{ old('lokasi', $departemen->lokasi) }}" required>
                    @error('lokasi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Kepala Departemen</label>
                    <input type="text" name="kepala" class="form-control @error('kepala') is-invalid @enderror" value="{{ old('kepala', $departemen->kepala) }}" required>
                    @error('kepala')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary">Update Data</button>
                <a href="{{ route('departemen.index') }}" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>
</x-app>