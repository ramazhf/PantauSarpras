@extends('layouts.admin')
@section('title', 'Kategori Fasilitas — PantauSarpras')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-0">Master Kategori Fasilitas</h3>
        <p class="text-muted small mb-0">Kelola jenis sarana & prasarana yang dapat dilaporkan.</p>
    </div>
    <button class="btn btn-primary rounded-3 fw-semibold" data-bs-toggle="modal" data-bs-target="#addFacilityModal">
        <i class="bi bi-plus-lg me-1"></i> Tambah Kategori
    </button>
</div>

<div class="card-panel p-4">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light small">
                <tr>
                    <th>Icon</th>
                    <th>Nama Kategori</th>
                    <th>Deskripsi</th>
                    <th>Jumlah Laporan</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody class="small">
                @foreach ($facilities as $facility)
                    <tr>
                        <td><span class="badge bg-primary bg-opacity-10 text-primary p-2"><i class="bi {{ $facility->icon }} fs-6"></i></span></td>
                        <td class="fw-bold">{{ $facility->nama_kategori }}</td>
                        <td class="text-muted">{{ $facility->deskripsi ?? '-' }}</td>
                        <td><span class="badge bg-light text-dark border">{{ $facility->reports_count }} laporan</span></td>
                        <td class="text-end">
                            <button class="btn btn-sm btn-outline-warning" data-bs-toggle="modal" data-bs-target="#editFacility{{ $facility->id }}">
                                <i class="bi bi-pencil"></i>
                            </button>
                            <form action="{{ route('admin.facilities.destroy', $facility) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus kategori ini?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>

                    <!-- Modal Edit -->
                    <div class="modal fade" id="editFacility{{ $facility->id }}" tabindex="-1">
                        <div class="modal-dialog">
                            <form action="{{ route('admin.facilities.update', $facility) }}" method="POST" class="modal-content">
                                @csrf @method('PUT')
                                <div class="modal-header">
                                    <h5 class="modal-title fw-bold">Edit Kategori Fasilitas</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="mb-3">
                                        <label class="form-label small fw-semibold">Nama Kategori</label>
                                        <input type="text" name="nama_kategori" value="{{ $facility->nama_kategori }}" class="form-control" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label small fw-semibold">Class Icon Bootstrap</label>
                                        <input type="text" name="icon" value="{{ $facility->icon }}" class="form-control" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label small fw-semibold">Deskripsi</label>
                                        <input type="text" name="deskripsi" value="{{ $facility->deskripsi }}" class="form-control">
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

<!-- Modal Tambah -->
<div class="modal fade" id="addFacilityModal" tabindex="-1">
    <div class="modal-dialog">
        <form action="{{ route('admin.facilities.store') }}" method="POST" class="modal-content">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Tambah Kategori Fasilitas</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Nama Kategori</label>
                    <input type="text" name="nama_kategori" class="form-control" placeholder="Contoh: Jaringan Wi-Fi & LAN" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Icon (Bootstrap Icon)</label>
                    <input type="text" name="icon" value="bi-tools" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Deskripsi</label>
                    <input type="text" name="deskripsi" class="form-control" placeholder="Keterangan singkat jenis fasilitas">
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary">Simpan Kategori</button>
            </div>
        </form>
    </div>
</div>
@endsection