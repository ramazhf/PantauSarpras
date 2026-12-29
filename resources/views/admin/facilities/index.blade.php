@extends('layouts.admin')
@section('title', 'Kategori Fasilitas - PantauSarpras')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h5 class="fw-bold mb-0">Data Kategori Fasilitas</h5>
        <div class="text-muted small">Daftar jenis sarana dan prasarana yang dapat dilaporkan</div>
    </div>
    <button class="btn btn-sarpras btn-sm" data-bs-toggle="modal" data-bs-target="#addFacilityModal">
        <i class="bi bi-plus-lg me-1"></i> Tambah Kategori
    </button>
</div>

<div class="card-box">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 small">
            <thead class="table-light">
                <tr>
                    <th style="width: 60px;">Icon</th>
                    <th>Nama Kategori</th>
                    <th>Deskripsi</th>
                    <th style="width: 130px;">Jumlah Laporan</th>
                    <th class="text-end" style="width: 140px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($facilities as $facility)
                    <tr>
                        <td class="text-center"><i class="bi {{ $facility->icon }} fs-6 text-secondary"></i></td>
                        <td class="fw-semibold">{{ $facility->nama_kategori }}</td>
                        <td class="text-muted">{{ $facility->deskripsi ?? '-' }}</td>
                        <td>{{ $facility->reports_count }} laporan</td>
                        <td class="text-end text-nowrap">
                            <button class="btn btn-sm btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#editFacility{{ $facility->id }}">
                                Edit
                            </button>
                            <form action="{{ route('admin.facilities.destroy', $facility) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus kategori ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">Belum ada data kategori fasilitas.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@foreach ($facilities as $facility)
<div class="modal fade" id="editFacility{{ $facility->id }}" tabindex="-1">
    <div class="modal-dialog">
        <form action="{{ route('admin.facilities.update', $facility) }}" method="POST" class="modal-content">
            @csrf @method('PUT')
            <div class="modal-header py-2">
                <h6 class="modal-title fw-semibold">Edit Kategori Fasilitas</h6>
                <button type="button" class="btn-close btn-sm" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Nama Kategori</label>
                    <input type="text" name="nama_kategori" value="{{ $facility->nama_kategori }}" class="form-control form-control-sm" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Class Icon Bootstrap</label>
                    <input type="text" name="icon" value="{{ $facility->icon }}" class="form-control form-control-sm" required>
                </div>
                <div class="mb-0">
                    <label class="form-label small fw-semibold">Deskripsi</label>
                    <input type="text" name="deskripsi" value="{{ $facility->deskripsi }}" class="form-control form-control-sm">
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

<div class="modal fade" id="addFacilityModal" tabindex="-1">
    <div class="modal-dialog">
        <form action="{{ route('admin.facilities.store') }}" method="POST" class="modal-content">
            @csrf
            <div class="modal-header py-2">
                <h6 class="modal-title fw-semibold">Tambah Kategori Fasilitas</h6>
                <button type="button" class="btn-close btn-sm" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Nama Kategori</label>
                    <input type="text" name="nama_kategori" class="form-control form-control-sm" placeholder="Contoh: Jaringan Wi-Fi & LAN" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Icon (Bootstrap Icon)</label>
                    <input type="text" name="icon" value="bi-tools" class="form-control form-control-sm" required>
                </div>
                <div class="mb-0">
                    <label class="form-label small fw-semibold">Deskripsi</label>
                    <input type="text" name="deskripsi" class="form-control form-control-sm" placeholder="Keterangan singkat jenis fasilitas">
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