@extends('layouts.admin')
@section('title', 'Dashboard - PantauSarpras')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h5 class="fw-bold mb-0">Dashboard</h5>
        <div class="text-muted small">Ringkasan laporan kerusakan fasilitas kampus</div>
    </div>
    <a href="{{ route('admin.reports.index') }}" class="btn btn-sarpras btn-sm">
        Lihat Semua Laporan
    </a>
</div>

<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card-box p-3 border-start border-4 border-dark">
            <div class="text-muted small">Total Laporan</div>
            <div class="fs-3 fw-bold mt-1">{{ $stats['total'] }}</div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card-box p-3 border-start border-4 border-warning">
            <div class="text-muted small">Pending</div>
            <div class="fs-3 fw-bold mt-1">{{ $stats['pending'] }}</div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card-box p-3 border-start border-4 border-primary">
            <div class="text-muted small">On Progress / Delayed</div>
            <div class="fs-3 fw-bold mt-1">{{ $stats['on_progress'] + $stats['delayed'] }}</div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card-box p-3 border-start border-4 border-success">
            <div class="text-muted small">Selesai</div>
            <div class="fs-3 fw-bold mt-1">{{ $stats['done'] }}</div>
        </div>
    </div>
</div>

<div class="card-box">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span>Laporan Terbaru</span>
        <span class="small text-muted fw-normal">Master: {{ $stats['facilities'] }} kategori &middot; {{ $stats['locations'] }} lokasi</span>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 small">
            <thead class="table-light">
                <tr>
                    <th>Kode</th>
                    <th>Judul Laporan</th>
                    <th>Kategori &amp; Lokasi</th>
                    <th>Pelapor</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @php $labels = ['pending' => 'Pending', 'on_progress' => 'On Progress', 'delayed' => 'Delayed', 'done' => 'Done']; @endphp
                @forelse ($recentReports as $report)
                    <tr>
                        <td class="fw-semibold text-nowrap">{{ $report->kode_laporan }}</td>
                        <td>{{ $report->judul_laporan }}</td>
                        <td>
                            <div class="fw-semibold">{{ $report->facility->nama_kategori }}</div>
                            <div class="text-muted">{{ $report->location->nama_gedung }} - {{ $report->location->ruangan }}</div>
                        </td>
                        <td>
                            <div>{{ $report->nama_pelapor }}</div>
                            <div class="text-muted">{{ $report->identitas_pelapor }}</div>
                        </td>
                        <td><span class="status-tag status-{{ $report->status }}">{{ $labels[$report->status] }}</span></td>
                        <td class="text-end">
                            <a href="{{ route('admin.reports.show', $report) }}" class="btn btn-sm btn-outline-secondary">
                                Detail
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">Belum ada laporan masuk.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection