@extends('layouts.guest')
@section('title', 'Login Admin - PantauSarpras')

@section('content')
<nav class="navbar navbar-sarpras navbar-dark">
    <div class="container">
        <a class="navbar-brand fw-semibold fs-6" href="{{ route('login') }}">
            <i class="bi bi-building-gear me-1"></i> PantauSarpras
        </a>
        <a href="{{ route('public.portal') }}" class="btn btn-outline-light btn-sm">
            <i class="bi bi-megaphone me-1"></i> Portal Pelapor
        </a>
    </div>
</nav>

<div class="container py-5">
    <div class="row justify-content-center align-items-start g-4">
        <!-- Info Layanan Pelaporan -->
        <div class="col-lg-6">
            <div class="card-box p-4">
                <h4 class="fw-bold mb-2">Sistem Pelaporan Sarana &amp; Prasarana</h4>
                <p class="text-muted mb-3">
                    Layanan pengaduan kerusakan fasilitas kampus untuk mahasiswa, dosen, dan tenaga kependidikan. Pelapor dapat langsung mengirim laporan dan memantau status penanganan tanpa login.
                </p>

                <div class="mb-4">
                    <a href="{{ route('public.portal') }}" class="btn btn-sarpras">
                        <i class="bi bi-pencil-square me-1"></i> Buat Laporan / Cek Status
                    </a>
                </div>

                <div class="border-top pt-3">
                    <div class="small fw-semibold text-muted mb-2">Ringkasan Laporan Saat Ini</div>
                    <div class="row g-2 text-center">
                        <div class="col-4">
                            <div class="border rounded p-2 bg-light">
                                <div class="fs-5 fw-bold">{{ $stats['total'] }}</div>
                                <div class="small text-muted">Total</div>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="border rounded p-2 bg-light">
                                <div class="fs-5 fw-bold text-warning-emphasis">{{ $stats['progress'] }}</div>
                                <div class="small text-muted">Diproses</div>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="border rounded p-2 bg-light">
                                <div class="fs-5 fw-bold text-success">{{ $stats['done'] }}</div>
                                <div class="small text-muted">Selesai</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Form Login Admin -->
        <div class="col-lg-5">
            <div class="card-box">
                <div class="card-header">
                    <i class="bi bi-lock me-1"></i> Login Petugas Sarpras
                </div>
                <div class="card-body p-4">
                    @if ($errors->any())
                        <div class="alert alert-danger py-2 small">
                            <i class="bi bi-exclamation-triangle me-1"></i> {{ $errors->first() }}
                        </div>
                    @endif

                    <form action="{{ route('login.post') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="email" class="form-label small fw-semibold">Email</label>
                            <input type="email" id="email" name="email" value="{{ old('email') }}" class="form-control" placeholder="admin@pantausarpras.ac.id" required autofocus>
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label small fw-semibold">Password</label>
                            <input type="password" id="password" name="password" class="form-control" placeholder="Masukkan password" required>
                        </div>

                        <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox" name="remember" id="remember">
                            <label class="form-check-label small text-muted" for="remember">Ingat saya</label>
                        </div>

                        <button type="submit" class="btn btn-sarpras w-100">
                            Masuk
                        </button>
                    </form>
                </div>
            </div>
            <div class="text-center text-muted small mt-3">
                &copy; {{ date('Y') }} PantauSarpras
            </div>
        </div>
    </div>
</div>
@endsection