@extends('layouts.admin')
@section('title', 'Detail Laporan - PantauSarpras')

@section('content')
@php $labels = ['pending' => 'Pending', 'on_progress' => 'On Progress', 'delayed' => 'Delayed', 'done' => 'Done']; @endphp

<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h5 class="fw-bold mb-0">Detail &amp; Progres Laporan</h5>
        <div class="text-muted small">Kode Tiket: {{ $report->kode_laporan }}</div>
    </div>
    <a href="{{ route('admin.reports.index') }}" class="btn btn-sm btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i> Kembali
    </a>
</div>

<div class="row g-3">
    <!-- Informasi Laporan -->
    <div class="col-lg-5">
        <div class="card-box">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>Informasi Laporan</span>
                <span class="status-tag status-{{ $report->status }}">{{ $labels[$report->status] }}</span>
            </div>
            <div class="card-body p-3">
                <h6 class="fw-bold mb-2">{{ $report->judul_laporan }}</h6>
                <p class="small text-secondary mb-3">{{ $report->detail_kerusakan }}</p>

                @if ($report->foto)
                    <div class="mb-3">
                        <img src="{{ asset('storage/' . $report->foto) }}" class="img-fluid rounded border" alt="Bukti Kerusakan">
                    </div>
                @endif

                <table class="table table-sm table-borderless small mb-0">
                    <tbody>
                        <tr class="border-top">
                            <td class="text-muted py-2" style="width: 110px;">Kategori</td>
                            <td class="fw-semibold py-2">{{ $report->facility->nama_kategori }}</td>
                        </tr>
                        <tr class="border-top">
                            <td class="text-muted py-2">Lokasi</td>
                            <td class="fw-semibold py-2">{{ $report->location->nama_gedung }}, {{ $report->location->lantai }} ({{ $report->location->ruangan }})</td>
                        </tr>
                        <tr class="border-top">
                            <td class="text-muted py-2">Pelapor</td>
                            <td class="fw-semibold py-2">{{ $report->nama_pelapor }} ({{ $report->identitas_pelapor }})</td>
                        </tr>
                        <tr class="border-top">
                            <td class="text-muted py-2">Waktu Lapor</td>
                            <td class="py-2">{{ $report->created_at->format('d M Y, H:i') }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Tambah Progres & Riwayat -->
    <div class="col-lg-7">
        <div class="card-box mb-3">
            <div class="card-header">Catat Progres Penanganan</div>
            <div class="card-body p-3">
                <form action="{{ route('admin.logs.store', $report) }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Status Terbaru</label>
                        <select name="status_baru" class="form-select form-select-sm" required>
                            <option value="pending" {{ $report->status == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="on_progress" {{ $report->status == 'on_progress' ? 'selected' : '' }}>On Progress</option>
                            <option value="delayed" {{ $report->status == 'delayed' ? 'selected' : '' }}>Delayed</option>
                            <option value="done" {{ $report->status == 'done' ? 'selected' : '' }}>Done</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Catatan Tindak Lanjut</label>
                        <textarea name="catatan" rows="3" class="form-control form-control-sm" placeholder="Tuliskan keterangan pengerjaan atau kendala di lapangan..." required></textarea>
                    </div>
                    <button type="submit" class="btn btn-sarpras btn-sm">
                        Simpan Progres
                    </button>
                </form>
            </div>
        </div>

        <div class="card-box">
            <div class="card-header">Riwayat Status &amp; Catatan</div>
            <div class="card-body p-3">
                @forelse ($report->progressLogs as $log)
                    <div class="border rounded p-3 {{ !$loop->last ? 'mb-2' : '' }} bg-light">
                        <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                            <div>
                                <span class="status-tag status-{{ $log->status_baru }} me-2">{{ $labels[$log->status_baru] }}</span>
                                <span class="small text-muted">{{ $log->user->name }} &middot; {{ $log->created_at->format('d M Y, H:i') }}</span>
                            </div>
                            <div class="text-nowrap">
                                <button class="btn btn-sm btn-outline-secondary py-0 px-2" data-bs-toggle="modal" data-bs-target="#editLog{{ $log->id }}">
                                    Edit
                                </button>
                                <form action="{{ route('admin.logs.destroy', $log) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus catatan progres ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger py-0 px-2">Hapus</button>
                                </form>
                            </div>
                        </div>
                        <p class="small mb-0 mt-2">{{ $log->catatan }}</p>
                    </div>
                @empty
                    <p class="small text-muted mb-0">Belum ada catatan tindak lanjut pada laporan ini.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>

@foreach ($report->progressLogs as $log)
<div class="modal fade" id="editLog{{ $log->id }}" tabindex="-1">
    <div class="modal-dialog">
        <form action="{{ route('admin.logs.update', $log) }}" method="POST" class="modal-content">
            @csrf @method('PUT')
            <div class="modal-header py-2">
                <h6 class="modal-title fw-semibold">Edit Catatan Progres</h6>
                <button type="button" class="btn-close btn-sm" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Status</label>
                    <select name="status_baru" class="form-select form-select-sm" required>
                        <option value="pending" {{ $log->status_baru == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="on_progress" {{ $log->status_baru == 'on_progress' ? 'selected' : '' }}>On Progress</option>
                        <option value="delayed" {{ $log->status_baru == 'delayed' ? 'selected' : '' }}>Delayed</option>
                        <option value="done" {{ $log->status_baru == 'done' ? 'selected' : '' }}>Done</option>
                    </select>
                </div>
                <div class="mb-0">
                    <label class="form-label small fw-semibold">Catatan</label>
                    <textarea name="catatan" rows="3" class="form-control form-control-sm" required>{{ $log->catatan }}</textarea>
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