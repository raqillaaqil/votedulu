@extends('admin.layouts.app')

@section('content')
   
        <!-- Header -->
        <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
            <div class="btn-toolbar mb-2 mb-md-0">
                <div class="btn-group me-2">
                    <a href="{{ route('admin.polls.create') }}" class="btn btn-sm btn-primary">
                        <i class="bi bi-plus-circle me-1"></i> Buat Polling Baru
                    </a>
                </div>
            </div>
        </div>

        

        <!-- Statistics Section -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card text-white bg-primary card-stat">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h5 class="card-title">Total Polling</h5>
                        <h2 class="mb-0">{{ $totalPolls }}</h2>
                    </div>
                    <div class="align-self-center">
                        <i class="bi bi-bar-chart fs-1"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-success card-stat">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h5 class="card-title">Total User</h5>
                        <h2 class="mb-0">{{ $totalUsers }}</h2>
                    </div>
                    <div class="align-self-center">
                        <i class="bi bi-people fs-1"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-warning card-stat">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h5 class="card-title">Total Vote</h5>
                        <h2 class="mb-0">{{ $totalVotes }}</h2>
                    </div>
                    <div class="align-self-center">
                        <i class="bi bi-graph-up fs-1"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-info card-stat">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h5 class="card-title">Polling Aktif</h5>
                        <h2 class="mb-0">{{ $activePolls }}</h2>
                    </div>
                    <div class="align-self-center">
                        <i class="bi bi-check-circle fs-1"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

        <!-- Polling Terbaru dan Populer - SAMPING-SAMPING -->
        <div class="row">
            <!-- Polling Terbaru -->
            <div class="col-md-6">
                <div class="card card-equal-height">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Polling Terbaru</h5>
                        </div>
                        <div class="card-body">
                            <div class="list-group list-group-flush">
                                @foreach ($recentPolls as $poll)
                                    <div class="list-group-item d-flex justify-content-between align-items-center">
                                        <div>
                                            <h6 class="mb-1">{{ $poll->title }}</h6>
                                            <small class="text-muted">
                                                Oleh:
                                                {{ $poll->creator ? $poll->creator->name : 'User Tidak Ditemukan' }}
                                                •
                                                {{ $poll->created_at->format('d M Y') }}
                                            </small>
                                        </div>
                                        <span
                                            class="badge bg-{{ $poll->isActive() ? 'success' : ($poll->isDraft() ? 'warning' : 'secondary') }}">
                                            @if ($poll->isActive())
                                                Aktif
                                            @elseif($poll->isDraft())
                                                Draft
                                            @else
                                                Selesai
                                            @endif
                                        </span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Polling Populer -->
            <div class="col-md-6">
                <div class="card card-equal-height">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Polling Populer</h5>
                        </div>
                        <div class="card-body">
                            <div class="list-group list-group-flush">
                                @foreach ($popularPolls as $poll)
                                    <div class="list-group-item">
                                        <h6 class="mb-1">{{ $poll->title }}</h6>
                                        <div class="d-flex justify-content-between align-items-center">
                                            <small class="text-muted">{{ $poll->votes_count }} votes</small>
                                            <div class="progress" style="width: 100px; height: 8px;">
                                                <div class="progress-bar bg-success"
                                                    style="width: {{ min(100, $poll->votes_count) }}%">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </main>
    </div>
    </div>
@endsection

    @push('scripts')
        <script>
            // Real-time statistics update
            function updateRealTimeStats() {
                fetch('/admin/dashboard/stats')
                    .then(response => response.json())
                    .then(data => {
                        document.getElementById('activeUsers').textContent = data.active_users;
                        document.getElementById('todayVotes').textContent = data.today_votes;
                        document.getElementById('ongoingPolls').textContent = data.ongoing_polls;
                        document.getElementById('lastUpdate').textContent = 'Terakhir update: ' + data.last_update;
                    })
                    .catch(error => console.error('Error:', error));
            }

            // Update every 30 seconds
            setInterval(updateRealTimeStats, 30000);

            // Initial load
            updateRealTimeStats();
        </script>
    @endpush
