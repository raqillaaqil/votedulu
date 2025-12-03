@extends('user.layouts.app')

@section('title', 'Profil Saya - Sistem Voting')
@section('page-title', 'Profil Saya')

@section('header-actions')
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#editProfileModal">
        <i class="bi bi-pencil me-1"></i> Edit Profil
    </button>
@endsection

@section('content')
<div class="row">
    <!-- Profile Info -->
    <div class="col-md-4">
        <div class="card table-card">
            <div class="card-header">
                <h5 class="card-title mb-0">Informasi Profil</h5>
            </div>
            <div class="card-body text-center">
                <div class="user-avatar mx-auto mb-3" style="width: 80px; height: 80px; font-size: 24px;">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>
                <h4>{{ auth()->user()->name }}</h4>
                <p class="text-muted">{{ auth()->user()->email }}</p>
                
                <div class="row text-center mt-4">
                    <div class="col-6">
                        <h5 class="mb-1">{{ auth()->user()->votes->count() }}</h5>
                        <small class="text-muted">Total Vote</small>
                    </div>
                    <div class="col-6">
                        <h5 class="mb-1">87%</h5>
                        <small class="text-muted">Aktivitas</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Activity Stats -->
    <div class="col-md-8">
        <div class="card table-card">
            <div class="card-header">
                <h5 class="card-title mb-0">Statistik Aktivitas</h5>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-md-4 mb-3">
                        <div class="border rounded p-3">
                            <i class="bi bi-bar-chart fs-1 text-primary d-block mb-2"></i>
                            <h4>{{ $polls->count() }}</h4>
                            <small class="text-muted">Total Voting Dilihat</small>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="border rounded p-3">
                            <i class="bi bi-check-circle fs-1 text-success d-block mb-2"></i>
                            <h4>{{ auth()->user()->votes->count() }}</h4>
                            <small class="text-muted">Vote Diberikan</small>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="border rounded p-3">
                            <i class="bi bi-calendar fs-1 text-warning d-block mb-2"></i>
                            <h4>{{ auth()->user()->created_at->diffInDays(now()) }}</h4>
                            <small class="text-muted">Hari Bergabung</small>
                        </div>
                    </div>
                </div>

                <!-- Recent Activity -->
                <h6 class="mt-4 mb-3">Aktivitas Terbaru</h6>
                <div class="list-group list-group-flush">
                    @php
                        $recentVotes = auth()->user()->votes()->with('poll')->latest()->limit(5)->get();
                    @endphp
                    
                    @forelse($recentVotes as $vote)
                    <div class="list-group-item d-flex justify-content-between align-items-center">
                        <div>
                            <i class="bi bi-check-circle-fill text-success me-2"></i>
                            <span>Memilih di <strong>{{ $vote->poll->title }}</strong></span>
                        </div>
                        <small class="text-muted">{{ $vote->voted_at->diffForHumans() }}</small>
                    </div>
                    @empty
                    <div class="list-group-item text-center text-muted">
                        <i class="bi bi-info-circle me-2"></i>
                        Belum ada aktivitas voting
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Edit Profile Modal -->
<div class="modal fade" id="editProfileModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Profil</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form>
                    <div class="mb-3">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" class="form-control" value="{{ auth()->user()->name }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-control" value="{{ auth()->user()->email }}" readonly>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password Baru</label>
                        <input type="password" class="form-control" placeholder="Kosongkan jika tidak ingin mengubah">
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-primary">Simpan Perubahan</button>
            </div>
        </div>
    </div>
</div>
@endsection