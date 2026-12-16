@extends('layouts.guest')
@section('title', 'Portal Pengaduan & Pantau Progres — PantauSarpras')

@section('content')
<!-- Navbar Publik -->
<nav class="navbar navbar-expand-lg bg-white border-bottom sticky-top py-3">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2 fw-bold text-dark" href="{{ route('public.portal') }}">
            <span class="bg-primary text-white rounded-3 px-2 py-1"><i class="bi bi-building-gear"></i></span>
            <span>PantauSarpras</span>
        </a>
        <div class="d-flex align-items-center gap-2">
            <a href="{{ route('login') }}" class="btn btn-outline-primary btn-sm rounded-pill px-3 fw-semibold">
                <i class="bi bi-shield-lock me-1"></i> Login Admin
            </a>
        </div>
    </div>
</nav>

<div class="container py-4 py-lg-5">
    @if (session('success'))
        <div class="alert alert-success border-0 shadow-sm rounded-4 d-flex align-items-center gap-3 mb-4">
            <i class="bi bi-check-circle-fill fs-4 text-success"></i>
            <div>
                <div class="fw-bold">Laporan Terkirim!</div>
                <div class="small">{{ session('success') }}</div>
            </div>
        </div>
    @endif

    <div class="row g-4">
        <!-- Kolom Kiri: Form Pengajuan Laporan -->
        <div class="col-lg-5">
            <div class="modern-card p-4 sticky-lg-top" style="top: 90px;">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <div class="bg-primary bg-opacity-10 text-primary rounded-3 p-2 px-3">
                        <i class="bi bi-pencil-square fs-5"></i>
                    </div>
                    <div>
                        <h5 class="fw-bold mb-0">Buat Laporan Baru</h5>
                        <small class="text-muted">Isi data kerusakan fasilitas di bawah ini</small>
                    </div>
                </div>

                <form action="{{ route('public.lapor.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="row g-2 mb-3">
                        <div class="col-7">
                            <label class="form-label small fw-semibold">Nama Pelapor</label>
                            <input type="text" name="nama_pelapor" class="form-control" placeholder="Nama lengkap" required>
                        </div>
                        <div class="col-5">
                            <label class="form-label small fw-semibold">NIM / NIP</label>
                            <input type="text" name="identitas_pelapor" class="form-control" placeholder="L20025xxxx" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Kategori Fasilitas</label>
                        <select name="facility_id" class="form-select" required>
                            <option value="">-- Pilih Jenis Fasilitas --</option>
                            @foreach ($facilities as $facility)
                                <option value="{{ $facility->id }}">{{ $facility->nama_kategori }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Lokasi Kerusakan</label>
                        <select name="location_id" class="form-select" required>
                            <option value="">-- Pilih Gedung & Ruangan --</option>
                            @foreach ($locations as $loc)
                                <option value="{{ $loc->id }}">{{ $loc->nama_gedung }} — {{ $loc->lantai }} ({{ $loc->ruangan }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Judul Singkat Kerusakan</label>
                        <input type="text" name="judul_laporan" class="form-control" placeholder="Contoh: AC Ruang J.204 Mati Total" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Detail Kerusakan</label>
                        <textarea name="detail_kerusakan" rows="3" class="form-control" placeholder="Jelaskan kondisi kerusakan secara spesifik..." required></textarea>
                    </div>

                    <div class="mb-4">
                        <label class="form-label small fw-semibold">Foto Bukti (Opsional, Maks 2MB)</label>
                        <input type="file" name="foto" id="fotoInput" accept="image/*" class="form-control">
                        <img id="fotoPreview" class="img-fluid rounded-3 mt-2 d-none border" style="max-height: 160px;">
                    </div>

                    <button type="submit" class="btn btn-primary w-100 py-2 fw-bold rounded-3 shadow-sm">
                        <i class="bi bi-send-fill me-1"></i> Kirim Laporan Kerusakan
                    </button>
                </form>
            </div>
        </div>

        <!-- Kolom Kanan: Daftar & Pantau Progres Laporan -->
        <div class="col-lg-7">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                <div>
                    <h4 class="fw-bold mb-0">Papan Pantau Laporan</h4>
                    <small class="text-muted">Transparansi progres perbaikan fasilitas kampus</small>
                </div>
            </div>

            <!-- Filter & Pencarian -->
            <div class="modern-card p-3 mb-3">
                <form method="GET" action="{{ route('public.portal') }}" class="row g-2">
                    <div class="col-md-6">
                        <input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-sm" placeholder="Cari kode tiket, judul, atau pelapor...">
                    </div>
                    <div class="col-md-4">
                        <select name="status" class="form-select form-select-sm">
                            <option value="">Semua Status</option>
                            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="on_progress" {{ request('status') == 'on_progress' ? 'selected' : '' }}>On Progress</option>
                            <option value="delayed" {{ request('status') == 'delayed' ? 'selected' : '' }}>Delayed</option>
                            <option value="done" {{ request('status') == 'done' ? 'selected' : '' }}>Done</option>
                        </select>
                    </div>
                    <div class="col-md-2 d-grid">
                        <button class="btn btn-dark btn-sm fw-semibold">Filter</button>
                    </div>
                </form>
            </div>

            <!-- Feed Laporan -->
            @forelse ($reports as $report)
                <div class="modern-card p-4 mb-3">
                    <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                        <div>
                            <span class="badge bg-light text-dark border fw-semibold me-1">{{ $report->kode_laporan }}</span>
                            <span class="badge bg-primary bg-opacity-10 text-primary">
                                <i class="bi {{ $report->facility->icon }} me-1"></i>{{ $report->facility->nama_kategori }}
                            </span>
                        </div>
                        @php
                            $labels = ['pending' => 'Pending', 'on_progress' => 'On Progress', 'delayed' => 'Delayed', 'done' => 'Done'];
                        @endphp
                        <span class="status-badge status-{{ $report->status }}">
                            {{ $labels[$report->status] }}
                        </span>
                    </div>

                    <h5 class="fw-bold mb-1">{{ $report->judul_laporan }}</h5>
                    <div class="small text-muted mb-2">
                        <i class="bi bi-geo-alt-fill text-danger"></i> {{ $report->location->nama_gedung }} &bull; {{ $report->location->lantai }} &bull; <strong>{{ $report->location->ruangan }}</strong>
                    </div>
                    <p class="small text-secondary mb-3">{{ $report->detail_kerusakan }}</p>

                    @if ($report->foto)
                        <div class="mb-3">
                            <img src="{{ asset('storage/' . $report->foto) }}" alt="Foto Kerusakan" class="img-fluid rounded-3 border" style="max-height: 220px; object-fit: cover;">
                        </div>
                    @endif

                    <!-- Riwayat Tindak Lanjut Terbaru -->
                    @if ($report->progressLogs->count() > 0)
                        <div class="bg-light rounded-3 p-3 border-start border-4 border-primary">
                            <div class="small fw-bold text-dark mb-1">
                                <i class="bi bi-clock-history text-primary me-1"></i> Riwayat Penanganan Petugas ({{ $report->progressLogs->count() }} pembaruan):
                            </div>
                            @foreach ($report->progressLogs as $log)
                                <div class="small text-secondary mt-2 pt-2 {{ !$loop->first ? 'border-top' : '' }}">
                                    <span class="fw-semibold text-dark">[{{ $labels[$log->status_baru] }}]</span>
                                    {{ $log->catatan }}
                                    <div class="text-muted" style="font-size: 0.72rem;">
                                        Oleh {{ $log->user->name }} &bull; {{ $log->created_at->diffForHumans() }}
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="small text-muted fst-italic bg-light rounded-3 p-2 px-3">
                            Menunggu verifikasi lapangan dari petugas sarpras.
                        </div>
                    @endif

                    <div class="d-flex justify-content-between align-items-center mt-3 pt-2 border-top small text-muted">
                        <span><i class="bi bi-person"></i> {{ $report->nama_pelapor }} ({{ $report->identitas_pelapor }})</span>
                        <span>{{ $report->created_at->format('d M Y, H:i') }}</span>
                    </div>
                </div>
            @empty
                <div class="modern-card p-5 text-center text-muted">
                    <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                    Belum ada data laporan yang sesuai filter.
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.getElementById('fotoInput')?.addEventListener('change', function(e) {
        const preview = document.getElementById('fotoPreview');
        if (e.target.files && e.target.files[0]) {
            preview.src = URL.createObjectURL(e.target.files[0]);
            preview.classList.remove('d-none');
        }
    });
</script>
@endpush