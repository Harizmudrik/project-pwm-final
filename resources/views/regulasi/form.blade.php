<form action="{{ $regulasi->exists ? route('admin.regulasi.update', $regulasi->id) : route('admin.regulasi.store') }}"
      method="POST" enctype="multipart/form-data">
    @csrf
    @if($regulasi->exists)
        @method('PUT')
    @endif

    {{-- =======================
        Nama Regulasi
    ======================== --}}
    <div class="mb-3">
        <label for="nama" class="form-label">Nama Regulasi</label>
        <input type="text" name="nama"
               class="form-control @error('nama') is-invalid @enderror"
               value="{{ old('nama', $regulasi->nama) }}">
        @error('nama')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    {{-- =======================
        Tanggal Terbit
    ======================== --}}
    <div class="mb-3">
        <label for="tanggal_terbit" class="form-label">Tanggal Terbit</label>
        <input type="date" name="tanggal_terbit"
               class="form-control @error('tanggal_terbit') is-invalid @enderror"
               value="{{ old('tanggal_terbit', optional($regulasi->tanggal_terbit)->format('Y-m-d')) }}">
        @error('tanggal_terbit')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    {{-- =======================
        Penerbit
    ======================== --}}
    <div class="mb-3">
        <label for="penerbit" class="form-label">Penerbit</label>
        <input type="text" name="penerbit"
               class="form-control @error('penerbit') is-invalid @enderror"
               value="{{ old('penerbit', $regulasi->penerbit) }}">
        @error('penerbit')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    {{-- =======================
        Jenis Regulasi
    ======================== --}}
    <div class="mb-3">
        <label for="jenis" class="form-label">Jenis</label>
        <input type="text" name="jenis"
               class="form-control @error('jenis') is-invalid @enderror"
               value="{{ old('jenis', $regulasi->jenis) }}">
        @error('jenis')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    {{-- =======================
        Deskripsi
    ======================== --}}
    <div class="mb-3">
        <label for="deskripsi" class="form-label">Deskripsi</label>
        <textarea name="deskripsi"
                  class="form-control @error('deskripsi') is-invalid @enderror"
                  rows="3">{{ old('deskripsi', $regulasi->deskripsi) }}</textarea>
        @error('deskripsi')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    {{-- =======================
        File Regulasi
    ======================== --}}
    <div class="mb-3">
        <label for="file" class="form-label">File (PDF)</label>
        <input type="file" name="file"
               class="form-control @error('file') is-invalid @enderror"
               accept="application/pdf">
        @error('file')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror

        {{-- Jika ada file sementara (saat validasi gagal) --}}
        @if(old('file_tmp'))
            <small class="d-block text-success mt-2">
                ✅ File sudah diupload sebelumnya:
                <a href="{{ asset('storage/tmp/' . old('file_tmp')) }}" target="_blank">Lihat File Sementara</a>
            </small>
            <input type="hidden" name="file_tmp" value="{{ old('file_tmp') }}">
        @elseif($regulasi->file)
            <small class="d-block mt-2">
                📄 File saat ini:
                <a href="{{ asset('storage/' . $regulasi->file) }}" target="_blank">Lihat</a>
            </small>
        @endif
    </div>

    {{-- =======================
        Tombol Aksi
    ======================== --}}
    <div class="mt-4">
        <button type="submit" class="btn btn-primary">
            {{ $regulasi->exists ? 'Update' : 'Simpan' }}
        </button>
        <a href="{{ route('admin.regulasi.index') }}" class="btn btn-secondary">Batal</a>
    </div>
</form>
