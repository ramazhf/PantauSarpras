@extends('layouts.admin')
@section('title', 'Data Lokasi - PantauSarpras')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h5 class="fw-bold mb-0">Data Lokasi</h5>
        <div class="text-muted small">Daftar gedung, lantai, dan ruangan di lingkungan kampus</div>
    </div>
    <button class="btn btn-sarpras btn-sm" data-bs-toggle="modal" data-bs-target="#addLocationModal">
        <i class="bi bi-plus-lg me-1"></i> Tambah Lokasi
    </button>
</div>

<div class="card-box">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 small">
            <thead class="table-light">
                <tr>
                    <th>Nama Gedung</th>
                    <th>Lantai</th>
                    <th>Ruangan / Area</th>
                    <th style="width: 130px;">Total Laporan</th>
                    <th class="text-end" style="width: 140px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($locations as $loc)
                    <tr>
                        <td class="fw-semibold">{{ $loc->nama_gedung }}</td>
                        <td>{{ $loc->lantai }}</td>
                        <td>{{ $loc->ruangan }}</td>
                        <td>{{ $loc->reports_count }} laporan</td>
                        <td class="text-end text-nowrap">
                            <button class="btn btn-sm btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#editLoc{{ $loc->id }}">
                                Edit
                            </button>
                            <form action="{{ route('admin.locations.destroy', $loc) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus lokasi ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">Belum ada data lokasi.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@foreach ($locations as $loc)
<div class="modal fade" id="editLoc{{ $loc->id }}" tabindex="-1">
    <div class="modal-dialog">
        <form action="{{ route('admin.locations.update', $loc) }}" method="POST" class="modal-content">
            @csrf @method('PUT')
            <div class="modal-header py-2">
                <h6 class="modal-title fw-semibold">Edit Lokasi</h6>
                <button type="button" class="btn-close btn-sm" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Nama Gedung</label>
                    <input type="text" name="nama_gedung" value="{{ $loc->nama_gedung }}" class="form-control form-control-sm" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Lantai</label>
                    <input type="text" name="lantai" value="{{ $loc->lantai }}" class="form-control form-control-sm" required>
                </div>
                <div class="mb-0">
                    <label class="form-label small fw-semibold">Ruangan</label>
                    <input type="text" name="ruangan" value="{{ $loc->ruangan }}" class="form-control form-control-sm" required>
                </div>
            </div>
            <div class="modal-footer py-2">
                <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-sm btn-sarpras">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endforeach

<div class="modal fade" id="addLocationModal" tabindex="-1">
    <div class="modal-dialog">
        <form action="{{ route('admin.locations.store') }}" method="POST" class="modal-content">
            @csrf
            <div class="modal-header py-2">
                <h6 class="modal-title fw-semibold">Tambah Lokasi Baru</h6>
                <button type="button" class="btn-close btn-sm" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Nama Gedung</label>
                    <input type="text" name="nama_gedung" class="form-control form-control-sm" placeholder="Contoh: Gedung J (FKI)" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Lantai</label>
                    <input type="text" name="lantai" class="form-control form-control-sm" placeholder="Contoh: Lantai 1" required>
                </div>
                <div class="mb-0">
                    <label class="form-label small fw-semibold">Ruangan</label>
                    <input type="text" name="ruangan" class="form-control form-control-sm" placeholder="Contoh: Ruang J.102" required>
                </div>
            </div>
            <div class="modal-footer py-2">
                <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-sm btn-sarpras">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection