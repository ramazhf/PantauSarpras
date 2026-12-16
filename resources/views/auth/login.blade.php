@extends('layouts.guest')
@section('title', 'Login Admin — PantauSarpras')

@section('content')
<div class="container-fluid min-vh-100 d-flex p-0">
    <div class="row g-0 flex-fill">
        <!-- Panel Kiri: Branding & Akses Pelapor Tanpa Login -->
        <div class="col-lg-6 brand-gradient text-white d-flex flex-column justify-content-between p-4 p-lg-5">
            <div class="d-flex align-items-center gap-3">
                <div class="bg-primary bg-opacity-75 rounded-3 p-2 px-3 shadow-sm">
                    <i class="bi bi-building-gear fs-4"></i>
                </div>
                <div>
                    <h5 class="fw-bold mb-0 tracking-tight">PantauSarpras</h5>
                    <small class="text-white-50">Campus Facility Care Portal</small>
                </div>
            </div>

            <div class="my-5">
                <span class="badge bg-white bg-opacity-10 text-white border border-white border-opacity-25 rounded-pill px-3 py-2 mb-3">
                    <i class="bi bi-lightning-charge-fill text-warning me-1"></i> Respon Cepat Sarana & Prasarana
                </span>
                <h1 class="display-5 fw-extrabold mb-3" style="line-height: 1.2;">
                    Fasilitas Kampus Rusak? Laporkan dalam Hitungan Detik.
                </h1>
                <p class="text-white-50 fs-6 mb-4" style="max-width: 500px;">
                    Mahasiswa dan Tendik tidak perlu membuat akun untuk melapor. Kirim bukti foto kerusakan dan pantau progres perbaikannya secara transparan.
                </p>

                <!-- Tombol Utama untuk Pelapor -->
                <a href="{{ route('public.portal') }}" class="btn btn-light btn-lg fw-bold text-primary px-4 py-3 rounded-4 shadow-lg d-inline-flex align-items-center gap-2">
                    <i class="bi bi-megaphone-fill"></i>
                    <span>Lapor Kerusakan / Cek Progres (Tanpa Login)</span>
                    <i class="bi bi-arrow-right ms-1"></i>
                </a>

                <!-- Statistik Live -->
                <div class="row g-3 mt-4 pt-2" style="max-width: 520px;">
                    <div class="col-4">
                        <div class="glass-card p-3">
                            <div class="fs-3 fw-bold">{{ $stats['total'] }}</div>
                            <div class="small text-white-50">Total Laporan</div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="glass-card p-3">
                            <div class="fs-3 fw-bold text-warning">{{ $stats['progress'] }}</div>
                            <div class="small text-white-50">Dalam Proses</div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="glass-card p-3">
                            <div class="fs-3 fw-bold text-info">{{ $stats['done'] }}</div>
                            <div class="small text-white-50">Selesai</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="small text-white-50">
                &copy; {{ date('Y') }} PantauSarpras &bull; Sistem Informasi Pengaduan Fasilitas
            </div>
        </div>

        <!-- Panel Kanan: Form Login Khusus Admin -->
        <div class="col-lg-6 d-flex align-items-center justify-content-center p-4 p-lg-5 bg-white">
            <div class="w-100" style="max-width: 420px;">
                <div class="mb-4">
                    <span class="badge bg-primary bg-opacity-10 text-primary fw-semibold px-3 py-2 rounded-pill mb-2">
                        <i class="bi bi-shield-lock-fill me-1"></i> Area Petugas Sarpras
                    </span>
                    <h2 class="fw-bold mb-1">Selamat Datang, Admin</h2>
                    <p class="text-muted small">Masuk untuk memverifikasi laporan masuk dan memperbarui status perbaikan.</p>
                </div>

                @if ($errors->any())
                    <div class="alert alert-danger border-0 rounded-3 small py-2">
                        <i class="bi bi-exclamation-circle me-1"></i> {{ $errors->first() }}
                    </div>
                @endif

                <form action="{{ route('login.post') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Email Petugas</label>
                        <div class="input-group input-group-lg">
                            <span class="input-group-text bg-light border-end-0 text-muted"><i class="bi bi-envelope"></i></span>
                            <input type="email" name="email" value="{{ old('email', 'admin@pantausarpras.ac.id') }}" class="form-control bg-light border-start-0 fs-6" placeholder="admin@pantausarpras.ac.id" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Password</label>
                        <div class="input-group input-group-lg">
                            <span class="input-group-text bg-light border-end-0 text-muted"><i class="bi bi-key"></i></span>
                            <input type="password" name="password" value="admin123" class="form-control bg-light border-start-0 fs-6" placeholder="••••••••" required>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="remember" id="remember">
                            <label class="form-check-label small text-muted" for="remember">Ingat sesi login</label>
                        </div>
                        <span class="badge bg-light text-secondary border">Demo: admin123</span>
                    </div>

                    <button type="submit" class="btn btn-primary btn-lg w-100 fw-bold rounded-3 shadow-sm">
                        Masuk ke Dashboard Admin <i class="bi bi-box-arrow-in-right ms-1"></i>
                    </button>
                </form>

                <div class="text-center mt-4 pt-3 border-top">
                    <p class="small text-muted mb-2">Bukan petugas sarpras?</p>
                    <a href="{{ route('public.portal') }}" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
                        Buka Halaman Pelaporan Mahasiswa / Tendik
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection