@extends('layouts.admin')
@section('title', 'Master Lokasi — PantauSarpras')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-0">Master Data Lokasi</h3>
        <p class="text-muted small mb-0">Daftar gedung, lantai, dan ruangan kampus.</p>
    </div>
    <button class="btn btn-primary rounded-3 fw-semibold" data-bs-toggle="modal" data-bs-target="#addLocationModal">
        <i class="bi bi-plus-lg me-1"></i> Tambah Lokasi
    </button>
</div>

<div class="card-panel p-4">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light small">
                <tr>
                    <th>Nama Gedung</th>
                    <th>Lantai</th>
                    <th>Ruangan / Area</th>
                    <th>Total Laporan</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody class="small">
                @foreach ($locations as $loc)
                    <tr>
                        <td class="fw-bold">{{ $loc->nama_gedung }}</td>
                        <td>{{ $loc->lantai }}</td>
                        <td>{{ $loc->ruangan }}</td>
                        <td><span class="badge bg-light text-dark border">{{ $loc->reports_count }} laporan</span></td>
                        <td class="text-end">
                            <button class="btn btn-sm btn-outline-warning" data-bs-toggle="modal" data-bs-target="#editLoc{{ $loc->id }}">
                                <i class="bi bi-pencil"></i>
                            </button>
                            <form action="{{ route('admin.locations.destroy', $loc) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus lokasi ini?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>

                    <!-- Modal Edit Lokasi -->
                    <div class="modal fade" id="editLoc{{ $loc->id }}" tabindex="-1">
                        <div class="modal-dialog">
                            <form action="{{ route('admin.locations.update', $loc) }}" method="POST" class="modal-content">
                                @csrf @method('PUT')
                                <div class="modal-header">
                                    <h5 class="modal-title fw-bold">Edit Lokasi</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="mb-3">
                                        <label class="form-label small fw-semibold">Nama Gedung</label>
                                        <input type="text" name="nama_gedung" value="{{ $loc->nama_gedung }}" class="form-control" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label small fw-semibold">Lantai</label>
                                        <input type="text" name="lantai" value="{{ $loc->lantai }}" class="form-control" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label small fw-semibold">Ruangan</label>
                                        <input type="text" name="ruangan" value="{{ $loc->ruangan }}" class="form-control" required>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                                </div>
                            </form>
                        </div>
                    </div>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Tambah Lokasi -->
<div class="modal fade" id="addLocationModal" tabindex="-1">
    <div class="modal-dialog">
        <form action="{{ route('admin.locations.store') }}" method="POST" class="modal-content">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Tambah Lokasi Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Nama Gedung</label>
                    <input type="text" name="nama_gedung" class="form-control" placeholder="Contoh: Gedung J (FKI)" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Lantai</label>
                    <input type="text" name="lantai" class="form-control" placeholder="Contoh: Lantai 1" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Ruangan</label>
                    <input type="text" name="ruangan" class="form-control" placeholder="Contoh: Ruang J.102" required>
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary">Simpan Lokasi</button>
            </div>
        </form>
    </div>
</div>
@endsection