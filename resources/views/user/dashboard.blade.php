    @extends('user.layouts.app')

@section('content')
                <!-- Header -->
                <!-- Alert di luar flex container -->
                <div class="alert alert-primary alert-dismissible fade show mx-3 mt-3" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i>
                    <strong>Login berhasil!</strong> Selamat datang di dashboard Sistem Voting.
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>

                <!-- Flex container untuk header saja -->
                <div
                    class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    
                </div>

                <!-- Statistik User -->
                <div class="row mb-4">
                    <div class="col-md-3">
                        <div class="card text-white bg-primary">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h5 class="card-title">Voting Diikuti</h5>
                                        <!-- SAFETY CHECK: -->
                                        <h2 class="mb-0">{{ isset($votedPolls) ? $votedPolls->count() : 0 }}</h2>
                                    </div>
                                    <div class="align-self-center">
                                        <i class="bi bi-check-circle fs-1"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card text-white bg-success">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h5 class="card-title">Voting Tersedia</h5>
                                        <h2 class="mb-0">{{ isset($activePolls) ? $activePolls->count() : 0 }}</h2>
                                    </div>
                                    <div class="align-self-center">
                                        <i class="bi bi-megaphone fs-1"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card text-white bg-warning">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h5 class="card-title">Total Voting</h5>
                                        <h2 class="mb-0">{{ isset($polls) ? $polls->count() : 0 }}</h2>
                                    </div>
                                    <div class="align-self-center">
                                        <i class="bi bi-clock-history fs-1"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card text-white bg-info">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h5 class="card-title">Aktivitas</h5>
                                        <h2 class="mb-0">85%</h2>
                                    </div>
                                    <div class="align-self-center">
                                        <i class="bi bi-activity fs-1"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Voting Tersedia -->
                <div class="row mb-4">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title mb-0">Voting Tersedia</h5>
                            </div>
                            <div class="card-body">
                                @if (isset($activePolls) && $activePolls->count() > 0)
                                    <div class="row">
                                        @foreach ($activePolls as $poll)
                                            <div class="col-md-6 mb-3">
                                                <div class="card card-voting h-100">
                                                    <div class="card-body">
                                                        <h5 class="card-title">{{ $poll->title }}</h5>
                                                        <p class="card-text text-muted">
                                                            {{ Str::limit($poll->description, 100) }}</p>
                                                        <div class="d-flex justify-content-between align-items-center">
                                                            <small class="text-muted">
                                                                {{ \Carbon\Carbon::parse($poll->start_date)->format('d M Y') }}
                                                                -
                                                                {{ \Carbon\Carbon::parse($poll->end_date)->format('d M Y') }}
                                                            </small>
                                                            <span class="badge bg-success">Aktif</span>
                                                        </div>
                                                    </div>
                                                    <div class="card-footer">
                                                        <a href="{{ route('user.vote.show', $poll->id) }}"
                                                            class="btn btn-primary btn-sm">
                                                            <i class="bi bi-pencil-square me-1"></i> Ikuti Voting
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                @else
                                    <div class="alert alert-info">
                                        <i class="bi bi-info-circle"></i>
                                        Tidak ada voting yang tersedia saat ini.
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Riwayat Voting Saya -->
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title mb-0">Riwayat Voting Saya</h5>
                            </div>
                            <div class="card-body">
                                @if (isset($votedPolls) && $votedPolls->count() > 0)
                                    <div class="table-responsive">
                                        <table class="table table-hover">
                                            <thead>
                                                <tr>
                                                    <th>Judul Voting</th>
                                                    <th>Tanggal Voting</th>
                                                    <th>Pilihan Saya</th>
                                                    <th>Status</th>
                                                    <th>Aksi</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($votedPolls as $voted)
                                                    <tr>
                                                        <td>{{ $voted->poll->title ?? 'Unknown' }}</td>
                                                        <td>{{ $voted->created_at->format('d M Y') }}</td>
                                                        <td>{{ $voted->choice->name ?? 'Pilihan' }}</td>
                                                        <td><span class="badge bg-secondary">Selesai</span></td>
                                                        <td>
                                                            <a href="{{ route('user.vote.result', $voted->poll_id) }}"
                                                                class="btn btn-sm btn-outline-primary">
                                                                <i class="bi bi-eye me-1"></i> Lihat Hasil
                                                            </a>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                @else
                                    <div class="alert alert-info">
                                        <i class="bi bi-info-circle"></i>
                                        Anda belum mengikuti voting apapun.
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>
    @endsection

    @push('script')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Auto dismiss alert
            const alert = document.querySelector('.alert');
            if (alert) {
                setTimeout(() => {
                    alert.classList.remove('show');
                }, 5000);
            }

            // Hover effect untuk card voting
            const votingCards = document.querySelectorAll('.card-voting');
            votingCards.forEach(card => {
                card.addEventListener('mouseenter', function() {
                    this.style.boxShadow = '0 8px 25px rgba(0,0,0,0.15)';
                });
                card.addEventListener('mouseleave', function() {
                    this.style.boxShadow = '';
                });
            });
        });
    </script>
@endpush
