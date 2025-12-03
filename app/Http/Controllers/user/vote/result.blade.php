@extends('layouts.user')

@section('title', 'Hasil Voting - ' . $poll->title)

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-success text-white">
                    <h4 class="mb-0">Hasil Voting</h4>
                </div>
                <div class="card-body">
                    <h5 class="card-title">{{ $poll->title }}</h5>
                    <p class="text-muted">{{ $poll->description }}</p>

                    <div class="mb-4">
                        <div class="row text-center">
                            <div class="col-md-4">
                                <div class="border rounded p-3">
                                    <h3 class="text-primary">{{ $totalVotes }}</h3>
                                    <small class="text-muted">Total Vote</small>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="border rounded p-3">
                                    <h3 class="text-success">{{ $poll->choices->count() }}</h3>
                                    <small class="text-muted">Opsi Pilihan</small>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="border rounded p-3">
                                    <h3 class="text-info">{{ $poll->isActive() ? 'Aktif' : 'Selesai' }}</h3>
                                    <small class="text-muted">Status</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="results">
                        <h6 class="fw-bold mb-3">Hasil Perolehan Suara:</h6>
                        @foreach($poll->choices as $choice)
                        @php
                            $percentage = $totalVotes > 0 ? ($choice->votes_count / $totalVotes) * 100 : 0;
                            $isUserChoice = $userVote && $userVote->choice_id == $choice->id;
                        @endphp
                        <div class="result-item mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <div class="d-flex align-items-center">
                                    <span class="fw-medium">{{ $choice->name }}</span>
                                    @if($isUserChoice)
                                    <span class="badge bg-primary ms-2">Pilihan Anda</span>
                                    @endif
                                </div>
                                <div class="text-end">
                                    <span class="fw-bold">{{ $choice->votes_count }} suara</span>
                                    <small class="text-muted">({{ number_format($percentage, 1) }}%)</small>
                                </div>
                            </div>
                            <div class="progress" style="height: 20px;">
                                <div class="progress-bar {{ $isUserChoice ? 'bg-success' : 'bg-info' }}" 
                                     role="progressbar" 
                                     style="width: {{ $percentage }}%"
                                     aria-valuenow="{{ $percentage }}" 
                                     aria-valuemin="0" 
                                     aria-valuemax="100">
                                    {{ number_format($percentage, 1) }}%
                                </div>
                            </div>
                            @if($choice->description)
                            <small class="text-muted">{{ $choice->description }}</small>
                            @endif
                        </div>
                        @endforeach
                    </div>

                    <div class="mt-4 text-center">
                        <a href="{{ route('user.dashboard') }}" class="btn btn-secondary">
                            <i class="bi bi-arrow-left"></i> Kembali ke Dashboard
                        </a>
                        @if($poll->isActive() && !$userVote)
                        <a href="{{ route('user.vote.show', $poll->id) }}" class="btn btn-primary">
                            <i class="bi bi-pencil-square"></i> Berikan Vote
                        </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection