@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        @include('user.partials.sidebar')

        <!-- Main Content -->
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
            <!-- Header -->
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">Hasil Voting</h1>
                <div class="btn-toolbar mb-2 mb-md-0">
                    <button type="button" class="btn btn-sm btn-outline-secondary">
                        <i class="bi bi-arrow-left me-1"></i> Kembali
                    </button>
                </div>
            </div>

            <!-- Hasil Voting -->
            <div class="row">
                <div class="col-lg-8">
                    <div class="card">
                        <div class="card-header bg-success text-white">
                            <h5 class="card-title mb-0">Hasil Pemilihan Ketua OSIS 2025-2026</h5>
                        </div>
                        <div class="card-body">
                            <div class="mb-4">
                                <p class="mb-2"><strong>Periode Voting:</strong> 15 Oktober 2025 - 20 Oktober 2025</p>
                                <p class="mb-0"><strong>Status:</strong> <span class="badge bg-secondary">Selesai</span></p>
                            </div>

                            <hr>

                            <!-- Statistik Hasil -->
                            <div class="row text-center mb-4">
                                <div class="col-md-4">
                                    <div class="border rounded p-3">
                                        <h3 class="text-primary">245</h3>
                                        <small class="text-muted">Total Pemilih</small>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="border rounded p-3">
                                        <h3 class="text-success">189</h3>
                                        <small class="text-muted">Sudah Memilih</small>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="border rounded p-3">
                                        <h3 class="text-warning">77%</h3>
                                        <small class="text-muted">Partisipasi</small>
                                    </div>
                                </div>
                            </div>

                            <!-- Grafik Hasil -->
                            <h6 class="mb-3">Perolehan Suara:</h6>
                            
                            <div class="mb-4">
                                <div class="d-flex justify-content-between mb-1">
                                    <span>Andi Pratama</span>
                                    <span>85 suara (45%)</span>
                                </div>
                                <div class="progress mb-3" style="height: 25px;">
                                    <div class="progress-bar bg-primary" style="width: 45%">45%</div>
                                </div>

                                <div class="d-flex justify-content-between mb-1">
                                    <span>Siti Rahmawati</span>
                                    <span>72 suara (38%)</span>
                                </div>
                                <div class="progress mb-3" style="height: 25px;">
                                    <div class="progress-bar bg-success" style="width: 38%">38%</div>
                                </div>

                                <div class="d-flex justify-content-between mb-1">
                                    <span>Budi Santoso</span>
                                    <span>32 suara (17%)</span>
                                </div>
                                <div class="progress mb-3" style="height: 25px;">
                                    <div class="progress-bar bg-warning" style="width: 17%">17%</div>
                                </div>
                            </div>

                            <!-- Informasi Pemenang -->
                            <div class="alert alert-success">
                                <div class="d-flex align-items-center">
                                    <i class="bi bi-trophy-fill me-3 fs-4"></i>
                                    <div>
                                        <h6 class="alert-heading mb-1">Pemenang: Andi Pratama</h6>
                                        <p class="mb-0">Dengan perolehan 85 suara (45%)</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Pilihan User -->
                            <div class="alert alert-info">
                                <div class="d-flex align-items-center">
                                    <i class="bi bi-info-circle me-3 fs-4"></i>
                                    <div>
                                        <h6 class="alert-heading mb-1">Pilihan Anda: Siti Rahmawati</h6>
                                        <p class="mb-0">Terima kasih telah berpartisipasi dalam voting ini</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="card">
                        <div class="card-header">
                            <h6 class="card-title mb-0">Detail Kandidat</h6>
                        </div>
                        <div class="card-body">
                            <div class="text-center mb-4">
                                <i class="bi bi-trophy-fill display-4 text-warning"></i>
                                <h5 class="mt-2">Andi Pratama</h5>
                                <p class="text-muted">Perolehan Suara: 85 (45%)</p>
                            </div>
                            
                            <h6>Visi Misi:</h6>
                            <ul class="small">
                                <li>Meningkatkan kualitas ekstrakurikuler</li>
                                <li>Memperbanyak kegiatan siswa</li>
                                <li>Optimalisasi perpustakaan sekolah</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>
@endsection