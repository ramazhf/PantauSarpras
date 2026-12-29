@extends('layouts.guest')
@section('title', 'Portal Pelaporan - PantauSarpras')

@section('content')
<nav class="navbar navbar-sarpras navbar-dark sticky-top">
    <div class="container">
        <a class="navbar-brand fw-semibold fs-6" href="{{ route('public.portal') }}">
            <i class="bi bi-building-gear me-1"></i> PantauSarpras
        </a>
        <a href="{{ route('login') }}" class="btn btn-outline-light btn-sm">
            <i class="bi bi-person-lock me-1"></i> Login Admin
        </a>
    </div>
</nav>

<div class="container py-4">
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show py-2 small mb-4" role="alert">
            <i class="bi bi-check-circle me-1"></i> {{ session('success') }}
            <button type="button" class="btn-close btn-sm" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger py-2 small mb-4">
            <ul class="mb-0 ps-3">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row g-4">
        <!-- Form Pengajuan Laporan -->
        <div class="col-lg-5">
            <div class="card-box">
                <div class="card-header">
                    <i class="bi bi-pencil-square me-1"></i> Form Laporan Kerusakan
                </div>
                <div class="card-body p-3 p-md-4">
                    <form action="{{ route('public.lapor.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="row g-2 mb-3">
                            <div class="col-sm-7">
                                <label class="form-label small fw-semibold">Nama Pelapor</label>
                                <input type="text" name="nama_pelapor" value="{{ old('nama_pelapor') }}" class="form-control form-control-sm" placeholder="Nama lengkap" required>
                            </div>
                            <div class="col-sm-5">
                                <label class="form-label small fw-semibold">NIM / NIP</label>
                                <input type="text" name="identitas_pelapor" value="{{ old('identitas_pelapor') }}" class="form-control form-control-sm" placeholder="Contoh: L200250001" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Kategori Fasilitas</label>
                            <select name="facility_id" class="form-select form-select-sm" required>
                                <option value="">-- Pilih Kategori --</option>
                                @foreach ($facilities as $facility)
                                    <option value="{{ $facility->id }}" {{ old('facility_id') == $facility->id ? 'selected' : '' }}>
                                        {{ $facility->nama_kategori }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Lokasi Kerusakan</label>
                            <select name="location_id" class="form-select form-select-sm" required>
                                <option value="">-- Pilih Gedung &amp; Ruangan --</option>
                                @foreach ($locations as $loc)
                                    <option value="{{ $loc->id }}" {{ old('location_id') == $loc->id ? 'selected' : '' }}>
                                        {{ $loc->nama_gedung }} - {{ $loc->lantai }} ({{ $loc->ruangan }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Judul Laporan</label>
                            <input type="text" name="judul_laporan" value="{{ old('judul_laporan') }}" class="form-control form-control-sm" placeholder="Contoh: AC Ruang J.204 tidak dingin" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Keterangan Kerusakan</label>
                            <textarea name="detail_kerusakan" rows="3" class="form-control form-control-sm" placeholder="Tuliskan kondisi kerusakan yang ditemukan..." required>{{ old('detail_kerusakan') }}</textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Foto Bukti (Opsional, maks. 2MB)</label>
                            <input type="file" name="foto" id="fotoInput" accept="image/*" class="form-control form-control-sm">
                            <img id="fotoPreview" class="img-fluid rounded mt-2 d-none border" style="max-height: 160px;" alt="Preview foto">
                        </div>

                        <button type="submit" class="btn btn-sarpras btn-sm w-100 py-2 fw-semibold">
                            Kirim Laporan
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Daftar & Pemantauan Laporan -->
        <div class="col-lg-7">
            <div class="card-box mb-3">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-list-ul me-1"></i> Daftar Laporan Masuk</span>
                    <span class="small text-muted fw-normal">{{ $reports->count() }} laporan</span>
                </div>
                <div class="card-body p-3">
                    <form method="GET" action="{{ route('public.portal') }}" class="row g-2">
                        <div class="col-md-6">
                            <input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-sm" placeholder="Cari kode, judul, atau nama pelapor...">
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
                            <button type="submit" class="btn btn-secondary btn-sm">Cari</button>
                        </div>
                    </form>
                </div>
            </div>

            @php
                $labels = ['pending' => 'Pending', 'on_progress' => 'On Progress', 'delayed' => 'Delayed', 'done' => 'Done'];
            @endphp

            @forelse ($reports as $report)
                <div class="card-box p-3 mb-3">
                    <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                        <div class="small">
                            <span class="fw-semibold text-dark">{{ $report->kode_laporan }}</span>
                            <span class="text-muted mx-1">&middot;</span>
                            <span class="text-muted"><i class="bi {{ $report->facility->icon }} me-1"></i>{{ $report->facility->nama_kategori }}</span>
                        </div>
                        <span class="status-tag status-{{ $report->status }}">
                            {{ $labels[$report->status] }}
                        </span>
                    </div>

                    <h6 class="fw-bold mb-1">{{ $report->judul_laporan }}</h6>
                    <div class="small text-muted mb-2">
                        <i class="bi bi-geo-alt me-1"></i>{{ $report->location->nama_gedung }}, {{ $report->location->lantai }} - {{ $report->location->ruangan }}
                    </div>
                    <p class="small mb-2">{{ $report->detail_kerusakan }}</p>

                    @if ($report->foto)
                        <div class="mb-2">
                            <img src="{{ asset('storage/' . $report->foto) }}" alt="Foto Kerusakan" class="img-fluid rounded border" style="max-height: 200px; object-fit: cover;">
                        </div>
                    @endif

                    @if ($report->progressLogs->count() > 0)
                        <div class="bg-light border rounded p-2 px-3 mt-2">
                            <div class="small fw-semibold mb-1">Riwayat Penanganan ({{ $report->progressLogs->count() }})</div>
                            @foreach ($report->progressLogs as $log)
                                <div class="small text-secondary {{ !$loop->first ? 'border-top pt-2 mt-2' : '' }}">
                                    <span class="fw-semibold text-dark">[{{ $labels[$log->status_baru] }}]</span>
                                    {{ $log->catatan }}
                                    <div class="text-muted" style="font-size: 0.75rem;">
                                        {{ $log->user->name }} &middot; {{ $log->created_at->diffForHumans() }}
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="small text-muted bg-light border rounded px-3 py-2 mt-2">
                            Belum ada pembaruan dari petugas.
                        </div>
                    @endif

                    <div class="d-flex justify-content-between align-items-center mt-2 pt-2 border-top text-muted" style="font-size: 0.78rem;">
                        <span>Pelapor: {{ $report->nama_pelapor }} ({{ $report->identitas_pelapor }})</span>
                        <span>{{ $report->created_at->format('d M Y, H:i') }}</span>
                    </div>
                </div>
            @empty
                <div class="card-box p-4 text-center text-muted small">
                    Belum ada laporan yang ditemukan.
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