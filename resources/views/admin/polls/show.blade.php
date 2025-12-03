@extends('admin.layouts.app')

@section('title', 'Detail Polling')
@section('page-title', 'Detail Polling')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">{{ $poll->title }}</h5>
            </div>
            <div class="card-body">
                @if($poll->banner)
                    <div class="text-center mb-4">
                        <img src="{{ Storage::url($poll->banner) }}" alt="Banner" class="img-fluid rounded" style="max-height: 300px;">
                    </div>
                @endif

                <div class="mb-4">
                    <p class="text-muted">{{ $poll->description }}</p>
                </div>

                <div class="row mb-4">
                    <div class="col-md-6">
                        <strong>Kategori:</strong>
                        <span class="badge bg-info">{{ $poll->category->name ?? 'No Category' }}</span>
                    </div>
                    <div class="col-md-6">
                        <strong>Dibuat oleh:</strong>
                        {{ $poll->creator->name ?? 'Unknown' }}
                    </div>
                </div>

                <div class="row mb-4">
                    <div class="col-md-6">
                        <strong>Periode:</strong><br>
                        {{ $poll->start_date->format('d M Y') }} - {{ $poll->end_date->format('d M Y') }}
                    </div>
                    <div class="col-md-6">
                        <strong>Status:</strong>
                        @if($poll->status == 'active')
                            <span class="badge bg-success">Aktif</span>
                        @else
                            <span class="badge bg-secondary">Nonaktif</span>
                        @endif
                    </div>
                </div>

                <!-- Voting Results -->
                <h6 class="mb-3">Hasil Voting</h6>
                @php
                    $totalVotes = $poll->votes->count();
                @endphp
                
                @foreach($poll->choices as $choice)
                    @php
                        $voteCount = $choice->votes_count ?? 0;
                        $percentage = $totalVotes > 0 ? ($voteCount / $totalVotes) * 100 : 0;
                    @endphp
                    <div class="mb-3">
                        <div class="d-flex justify-content-between mb-1">
                            <span>
                                @if($choice->image)
                                    <img src="{{ Storage::url($choice->image) }}" alt="Choice" class="img-thumbnail me-2" style="width: 30px; height: 30px;">
                                @endif
                                {{ $choice->choice_text }}
                            </span>
                            <span>{{ $voteCount }} votes ({{ number_format($percentage, 1) }}%)</span>
                        </div>
                        <div class="progress" style="height: 20px;">
                            <div class="progress-bar" role="progressbar" style="width: {{ $percentage }}%">
                                {{ number_format($percentage, 1) }}%
                            </div>
                        </div>
                    </div>
                @endforeach

                @if($totalVotes > 0)
                    <div class="text-center mt-4">
                        <strong>Total Votes: {{ $totalVotes }}</strong>
                    </div>
                @else
                    <div class="alert alert-info text-center">
                        <i class="bi bi-info-circle"></i>
                        Belum ada yang voting pada polling ini.
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h6 class="card-title mb-0">Aksi</h6>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="{{ route('admin.polls.edit', $poll->id) }}" class="btn btn-primary">
                        <i class="bi bi-pencil me-1"></i> Edit Polling
                    </a>
                    <form action="{{ route('admin.polls.destroy', $poll->id) }}" method="POST" class="d-grid">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger" 
                                onclick="return confirm('Yakin hapus polling ini?')">
                            <i class="bi bi-trash me-1"></i> Hapus Polling
                        </button>
                    </form>
                    <a href="{{ route('admin.polls.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left me-1"></i> Kembali
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection