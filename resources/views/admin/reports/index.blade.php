@extends('layouts.admin')
@section('title', 'Data Laporan - PantauSarpras')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h5 class="fw-bold mb-0">Data Laporan Kerusakan</h5>
        <div class="text-muted small">Kelola laporan masuk, ubah detail laporan, atau perbarui status penanganan</div>
    </div>
    <form method="GET" class="d-flex align-items-center gap-2">
        <label class="small text-muted mb-0">Status:</label>
        <select name="status" class="form-select form-select-sm" style="width: auto;" onchange="this.form.submit()">
            <option value="">Semua Status</option>
            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
            <option value="on_progress" {{ request('status') == 'on_progress' ? 'selected' : '' }}>On Progress</option>
            <option value="delayed" {{ request('status') == 'delayed' ? 'selected' : '' }}>Delayed</option>
            <option value="done" {{ request('status') == 'done' ? 'selected' : '' }}>Done</option>
        </select>
    </form>
</div>

<div class="card-box">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 small">
            <thead class="table-light">
                <tr>
                    <th>Kode</th>
                    <th>Laporan &amp; Lokasi</th>
                    <th>Pelapor</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @php $labels = ['pending' => 'Pending', 'on_progress' => 'On Progress', 'delayed' => 'Delayed', 'done' => 'Done']; @endphp
                @forelse ($reports as $report)
                    <tr>
                        <td class="text-nowrap">
                            <div class="fw-semibold">{{ $report->kode_laporan }}</div>
                            <div class="text-muted">{{ $report->created_at->format('d/m/Y') }}</div>
                        </td>
                        <td>
                            <div class="fw-semibold">{{ $report->judul_laporan }}</div>
                            <div class="text-muted">{{ $report->facility->nama_kategori }} &middot; {{ $report->location->nama_gedung }} ({{ $report->location->ruangan }})</div>
                        </td>
                        <td>
                            <div>{{ $report->nama_pelapor }}</div>
                            <div class="text-muted">{{ $report->identitas_pelapor }}</div>
                        </td>
                        <td><span class="status-tag status-{{ $report->status }}">{{ $labels[$report->status] }}</span></td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('admin.reports.show', $report) }}" class="btn btn-sm btn-sarpras">
                                Progres
                            </a>
                            <button class="btn btn-sm btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#editReport{{ $report->id }}">
                                Edit
                            </button>
                            <form action="{{ route('admin.reports.destroy', $report) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus permanen laporan ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">Tidak ada laporan yang sesuai.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@foreach ($reports as $report)
<div class="modal fade" id="editReport{{ $report->id }}" tabindex="-1">
    <div class="modal-dialog">
        <form action="{{ route('admin.reports.update', $report) }}" method="POST" class="modal-content">
            @csrf @method('PUT')
            <div class="modal-header py-2">
                <h6 class="modal-title fw-semibold">Edit Laporan ({{ $report->kode_laporan }})</h6>
                <button type="button" class="btn-close btn-sm" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Judul Laporan</label>
                    <input type="text" name="judul_laporan" value="{{ $report->judul_laporan }}" class="form-control form-control-sm" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Kategori Fasilitas</label>
                    <select name="facility_id" class="form-select form-select-sm" required>
                        @foreach ($facilities as $f)
                            <option value="{{ $f->id }}" {{ $report->facility_id == $f->id ? 'selected' : '' }}>{{ $f->nama_kategori }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Lokasi</label>
                    <select name="location_id" class="form-select form-select-sm" required>
                        @foreach ($locations as $l)
                            <option value="{{ $l->id }}" {{ $report->location_id == $l->id ? 'selected' : '' }}>{{ $l->nama_gedung }} - {{ $l->ruangan }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-0">
                    <label class="form-label small fw-semibold">Detail Kerusakan</label>
                    <textarea name="detail_kerusakan" rows="3" class="form-control form-control-sm" required>{{ $report->detail_kerusakan }}</textarea>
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
@endsection