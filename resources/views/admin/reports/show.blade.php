@extends('layouts.admin')
@section('title', 'Detail & Progres Laporan — PantauSarpras')

@section('content')
@php $labels = ['pending' => 'Pending', 'on_progress' => 'On Progress', 'delayed' => 'Delayed', 'done' => 'Done']; @endphp

<div class="mb-3">
    <a href="{{ route('admin.reports.index') }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar Laporan
    </a>
</div>

<div class="row g-4">
    <!-- Detail Laporan -->
    <div class="col-lg-5">
        <div class="card-panel p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <span class="badge bg-dark">{{ $report->kode_laporan }}</span>
                <span class="status-badge status-{{ $report->status }}">{{ $labels[$report->status] }}</span>
            </div>
            <h4 class="fw-bold mb-2">{{ $report->judul_laporan }}</h4>
            <p class="small text-secondary">{{ $report->detail_kerusakan }}</p>

            @if ($report->foto)
                <img src="{{ asset('storage/' . $report->foto) }}" class="img-fluid rounded-3 border mb-3" alt="Bukti Kerusakan">
            @endif

            <ul class="list-group list-group-flush small">
                <li class="list-group-item px-0 d-flex justify-content-between">
                    <span class="text-muted">Kategori:</span>
                    <span class="fw-semibold">{{ $report->facility->nama_kategori }}</span>
                </li>
                <li class="list-group-item px-0 d-flex justify-content-between">
                    <span class="text-muted">Lokasi:</span>
                    <span class="fw-semibold">{{ $report->location->nama_gedung }}, {{ $report->location->lantai }} ({{ $report->location->ruangan }})</span>
                </li>
                <li class="list-group-item px-0 d-flex justify-content-between">
                    <span class="text-muted">Pelapor:</span>
                    <span class="fw-semibold">{{ $report->nama_pelapor }} ({{ $report->identitas_pelapor }})</span>
                </li>
                <li class="list-group-item px-0 d-flex justify-content-between">
                    <span class="text-muted">Waktu Lapor:</span>
                    <span>{{ $report->created_at->format('d M Y, H:i') }}</span>
                </li>
            </ul>
        </div>
    </div>

    <!-- Form Tambah Log & Timeline Riwayat -->
    <div class="col-lg-7">
        <div class="card-panel p-4 mb-4">
            <h5 class="fw-bold mb-3"><i class="bi bi-plus-circle-fill text-primary me-1"></i> Catat Pembaruan Progres</h5>
            <form action="{{ route('admin.logs.store', $report) }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Ubah Status Penanganan</label>
                    <select name="status_baru" class="form-select" required>
                        <option value="pending" {{ $report->status == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="on_progress" {{ $report->status == 'on_progress' ? 'selected' : '' }}>On Progress</option>
                        <option value="delayed" {{ $report->status == 'delayed' ? 'selected' : '' }}>Delayed</option>
                        <option value="done" {{ $report->status == 'done' ? 'selected' : '' }}>Done</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Catatan Tindak Lanjut / Keterangan Teknisi</label>
                    <textarea name="catatan" rows="3" class="form-control" placeholder="Contoh: Sparepart sudah dipesan, estimasi pemasangan besok pagi..." required></textarea>
                </div>
                <button type="submit" class="btn btn-primary fw-semibold rounded-3">
                    <i class="bi bi-check2-circle me-1"></i> Simpan Progres & Update Status
                </button>
            </form>
        </div>

        <div class="card-panel p-4">
            <h5 class="fw-bold mb-3"><i class="bi bi-clock-history text-primary me-1"></i> Riwayat Status & Tindak Lanjut</h5>
            @forelse ($report->progressLogs as $log)
                <div class="border rounded-3 p-3 mb-3 bg-light">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <div>
                            <span class="status-badge status-{{ $log->status_baru }} me-2">{{ $labels[$log->status_baru] }}</span>
                            <span class="small text-muted">oleh <strong>{{ $log->user->name }}</strong> &bull; {{ $log->created_at->format('d M Y, H:i') }}</span>
                        </div>
                        <div>
                            <button class="btn btn-sm btn-outline-warning py-0 px-2" data-bs-toggle="modal" data-bs-target="#editLog{{ $log->id }}">
                                <i class="bi bi-pencil"></i>
                            </button>
                            <form action="{{ route('admin.logs.destroy', $log) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus catatan progres ini?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger py-0 px-2"><i class="bi bi-trash"></i></button>
                            </form>
                        </div>
                    </div>
                    <p class="small mb-0 text-dark">{{ $log->catatan }}</p>
                </div>

                <!-- Modal Edit Log -->
                <div class="modal fade" id="editLog{{ $log->id }}" tabindex="-1">
                    <div class="modal-dialog">
                        <form action="{{ route('admin.logs.update', $log) }}" method="POST" class="modal-content">
                            @csrf @method('PUT')
                            <div class="modal-header">
                                <h5 class="modal-title fw-bold">Edit Catatan Progres</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <div class="mb-3">
                                    <label class="form-label small fw-semibold">Status</label>
                                    <select name="status_baru" class="form-select" required>
                                        <option value="pending" {{ $log->status_baru == 'pending' ? 'selected' : '' }}>Pending</option>
                                        <option value="on_progress" {{ $log->status_baru == 'on_progress' ? 'selected' : '' }}>On Progress</option>
                                        <option value="delayed" {{ $log->status_baru == 'delayed' ? 'selected' : '' }}>Delayed</option>
                                        <option value="done" {{ $log->status_baru == 'done' ? 'selected' : '' }}>Done</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label small fw-semibold">Catatan</label>
                                    <textarea name="catatan" rows="3" class="form-control" required>{{ $log->catatan }}</textarea>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="submit" class="btn btn-primary">Simpan</button>
                            </div>
                        </form>
                    </div>
                </div>
            @empty
                <p class="small text-muted mb-0">Belum ada catatan tindak lanjut pada laporan ini.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection