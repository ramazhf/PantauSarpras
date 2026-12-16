@extends('layouts.admin')
@section('title', 'Dashboard Admin — PantauSarpras')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-0">Ringkasan Operasional Sarpras</h3>
        <p class="text-muted small mb-0">Pantau status laporan kerusakan fasilitas kampus secara menyeluruh.</p>
    </div>
    <a href="{{ route('admin.reports.index') }}" class="btn btn-primary rounded-3 fw-semibold">
        <i class="bi bi-list-check me-1"></i> Kelola Semua Laporan
    </a>
</div>

<!-- Kartu KPI -->
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card-panel p-3">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-muted small fw-semibold">Total Laporan</div>
                    <div class="fs-2 fw-bold">{{ $stats['total'] }}</div>
                </div>
                <div class="bg-primary bg-opacity-10 text-primary rounded-3 p-3"><i class="bi bi-folder2-open fs-4"></i></div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card-panel p-3">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-muted small fw-semibold">Pending</div>
                    <div class="fs-2 fw-bold text-warning">{{ $stats['pending'] }}</div>
                </div>
                <div class="bg-warning bg-opacity-10 text-warning rounded-3 p-3"><i class="bi bi-hourglass-split fs-4"></i></div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card-panel p-3">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-muted small fw-semibold">On Progress / Delayed</div>
                    <div class="fs-2 fw-bold text-info">{{ $stats['on_progress'] + $stats['delayed'] }}</div>
                </div>
                <div class="bg-info bg-opacity-10 text-info rounded-3 p-3"><i class="bi bi-wrench-adjustable-circle fs-4"></i></div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card-panel p-3">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-muted small fw-semibold">Selesai (Done)</div>
                    <div class="fs-2 fw-bold text-success">{{ $stats['done'] }}</div>
                </div>
                <div class="bg-success bg-opacity-10 text-success rounded-3 p-3"><i class="bi bi-check2-circle fs-4"></i></div>
            </div>
        </div>
    </div>
</div>

<!-- Tabel Laporan Terbaru -->
<div class="card-panel p-4">
    <h5 class="fw-bold mb-3">Laporan Kerusakan Terbaru</h5>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light small">
                <tr>
                    <th>Kode</th>
                    <th>Judul Laporan</th>
                    <th>Kategori & Lokasi</th>
                    <th>Pelapor</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody class="small">
                @php $labels = ['pending' => 'Pending', 'on_progress' => 'On Progress', 'delayed' => 'Delayed', 'done' => 'Done']; @endphp
                @foreach ($recentReports as $report)
                    <tr>
                        <td class="fw-bold">{{ $report->kode_laporan }}</td>
                        <td>{{ $report->judul_laporan }}</td>
                        <td>
                            <span class="badge bg-light text-dark border">{{ $report->facility->nama_kategori }}</span><br>
                            <span class="text-muted">{{ $report->location->nama_gedung }} - {{ $report->location->ruangan }}</span>
                        </td>
                        <td>{{ $report->nama_pelapor }}<br><span class="text-muted">{{ $report->identitas_pelapor }}</span></td>
                        <td><span class="status-badge status-{{ $report->status }}">{{ $labels[$report->status] }}</span></td>
                        <td class="text-end">
                            <a href="{{ route('admin.reports.show', $report) }}" class="btn btn-sm btn-primary rounded-3">
                                Tindak Lanjut <i class="bi bi-arrow-right"></i>
                            </a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection