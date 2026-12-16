@extends('layouts.admin')
@section('title', 'Kelola Laporan Kerusakan — PantauSarpras')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h3 class="fw-bold mb-0">Daftar Laporan Kerusakan</h3>
        <p class="text-muted small mb-0">Verifikasi laporan masuk, edit informasi jika keliru, atau perbarui progres.</p>
    </div>
    <form method="GET" class="d-flex gap-2">
        <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
            <option value="">Semua Status</option>
            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
            <option value="on_progress" {{ request('status') == 'on_progress' ? 'selected' : '' }}>On Progress</option>
            <option value="delayed" {{ request('status') == 'delayed' ? 'selected' : '' }}>Delayed</option>
            <option value="done" {{ request('status') == 'done' ? 'selected' : '' }}>Done</option>
        </select>
    </form>
</div>

<div class="card-panel p-4">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light small">
                <tr>
                    <th>Tiket</th>
                    <th>Laporan & Lokasi</th>
                    <th>Pelapor</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody class="small">
                @php $labels = ['pending' => 'Pending', 'on_progress' => 'On Progress', 'delayed' => 'Delayed', 'done' => 'Done']; @endphp
                @foreach ($reports as $report)
                    <tr>
                        <td class="fw-bold">{{ $report->kode_laporan }}<br><span class="text-muted fw-normal">{{ $report->created_at->format('d/m/Y') }}</span></td>
                        <td>
                            <div class="fw-bold">{{ $report->judul_laporan }}</div>
                            <span class="text-muted">{{ $report->facility->nama_kategori }} &bull; {{ $report->location->nama_gedung }} ({{ $report->location->ruangan }})</span>
                        </td>
                        <td>{{ $report->nama_pelapor }}<br><span class="text-muted">{{ $report->identitas_pelapor }}</span></td>
                        <td><span class="status-badge status-{{ $report->status }}">{{ $labels[$report->status] }}</span></td>
                        <td class="text-end">
                            <a href="{{ route('admin.reports.show', $report) }}" class="btn btn-sm btn-primary" title="Detail & Update Progres">
                                <i class="bi bi-eye"></i> Progres
                            </a>
                            <button class="btn btn-sm btn-outline-warning" data-bs-toggle="modal" data-bs-target="#editReport{{ $report->id }}" title="Edit Laporan">
                                <i class="bi bi-pencil"></i>
                            </button>
                            <form action="{{ route('admin.reports.destroy', $report) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus permanen laporan ini?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger" title="Hapus"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>

                    <!-- Modal Edit Laporan -->
                    <div class="modal fade" id="editReport{{ $report->id }}" tabindex="-1">
                        <div class="modal-dialog">
                            <form action="{{ route('admin.reports.update', $report) }}" method="POST" class="modal-content">
                                @csrf @method('PUT')
                                <div class="modal-header">
                                    <h5 class="modal-title fw-bold">Edit Isi Laporan ({{ $report->kode_laporan }})</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="mb-3">
                                        <label class="form-label small fw-semibold">Judul Laporan</label>
                                        <input type="text" name="judul_laporan" value="{{ $report->judul_laporan }}" class="form-control" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label small fw-semibold">Kategori Fasilitas</label>
                                        <select name="facility_id" class="form-select" required>
                                            @foreach ($facilities as $f)
                                                <option value="{{ $f->id }}" {{ $report->facility_id == $f->id ? 'selected' : '' }}>{{ $f->nama_kategori }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label small fw-semibold">Lokasi</label>
                                        <select name="location_id" class="form-select" required>
                                            @foreach ($locations as $l)
                                                <option value="{{ $l->id }}" {{ $report->location_id == $l->id ? 'selected' : '' }}>{{ $l->nama_gedung }} - {{ $l->ruangan }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label small fw-semibold">Detail Kerusakan</label>
                                        <textarea name="detail_kerusakan" rows="3" class="form-control" required>{{ $report->detail_kerusakan }}</textarea>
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
@endsection