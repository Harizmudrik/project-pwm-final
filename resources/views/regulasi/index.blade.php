@extends('layouts.app')

@section('title', 'Daftar Regulasi')

@section('content')
<div class="container mt-4">
    <h1 class="mb-4 fw-bold text-primary">📚 Daftar Regulasi</h1>

    {{-- 🔍 Form Filter & Pencarian --}}
    <form method="GET" action="{{ route('admin.regulasi.index') }}" class="mb-4 d-flex flex-wrap gap-3 align-items-center">
        <input 
            type="text" 
            name="search" 
            value="{{ $search }}" 
            placeholder="Cari nama regulasi..." 
            class="form-control w-auto px-3 py-2" 
            style="min-width: 250px;"
        >

        <select name="jenis" class="form-select w-auto px-3 py-2">
            <option value="">-- Semua Jenis --</option>
            @foreach ($listJenis as $j)
                <option value="{{ $j }}" {{ $jenis == $j ? 'selected' : '' }}>
                    {{ $j }}
                </option>
            @endforeach
        </select>

        <select name="penerbit" class="form-select w-auto px-3 py-2">
            <option value="">-- Semua Penerbit --</option>
            @foreach ($listPenerbit as $p)
                <option value="{{ $p }}" {{ $penerbit == $p ? 'selected' : '' }}>
                    {{ $p }}
                </option>
            @endforeach
        </select>

        <button type="submit" class="btn btn-primary px-4 py-2">
            Filter
        </button>

        <a href="{{ route('admin.regulasi.index') }}" class="btn btn-secondary px-4 py-2">
            Reset
        </a>
    </form>

    {{-- ➕ Tombol Tambah --}}
    <div class="mb-3">
        <a href="{{ route('admin.regulasi.create') }}" class="btn btn-success">
            + Tambah Regulasi
        </a>
    </div>

    {{-- 📋 Tabel Daftar Regulasi --}}
    <div class="table-responsive shadow-sm rounded-3">
        <table class="table table-bordered table-hover align-middle mb-0">
            <thead class="table-primary text-center">
                <tr>
                    <th style="width: 50px;">#</th>
                    <th>Nama</th>
                    <th>Tanggal Terbit</th>
                    <th>Penerbit</th>
                    <th>Jenis</th>
                    <th>File</th>
                    <th style="width: 160px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($regulasi as $item)
                    <tr>
                        <td class="text-center">{{ $loop->iteration }}</td>
                        <td>{{ $item->nama }}</td>
                        <td>{{ $item->tanggal_terbit->format('d-m-Y') }}</td>
                        <td>{{ $item->penerbit }}</td>
                        <td>{{ $item->jenis }}</td>
                        <td class="text-center">
                            @if ($item->file)
                                <a href="{{ asset('storage/'.$item->file) }}" target="_blank" class="text-decoration-none text-primary">
                                    📄 Lihat
                                </a>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <a href="{{ route('admin.regulasi.edit', $item->id) }}" class="btn btn-sm btn-warning me-1">
                                ✏️ Edit
                            </a>
                            <form 
                                action="{{ route('admin.regulasi.destroy', $item->id) }}" 
                                method="POST" 
                                class="d-inline"
                                onsubmit="return confirm('Yakin ingin menghapus regulasi ini?')"
                            >
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">
                                    🗑️ Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-3">
                            Belum ada regulasi yang tersedia.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
