@extends('layouts.user')

@section('title', 'Voting - ' . $poll->title)

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">{{ $poll->title }}</h4>
                </div>
                <div class="card-body">
                    @if($hasVoted)
                        <div class="alert alert-info">
                            <i class="bi bi-info-circle"></i> 
                            Anda sudah melakukan voting untuk polling ini.
                            <a href="{{ route('user.vote.result', $poll->id) }}" class="alert-link">
                                Lihat hasil
                            </a>
                        </div>
                    @endif

                    <div class="mb-4">
                        <p class="text-muted">{{ $poll->description }}</p>
                        <div class="d-flex justify-content-between text-sm text-muted">
                            <span>Periode: {{ $poll->start_date->format('d M Y') }} - {{ $poll->end_date->format('d M Y') }}</span>
                            <span>Total Vote: {{ $poll->votes->count() }}</span>
                        </div>
                    </div>

                    @if(!$hasVoted && $poll->isActive())
                    <form action="{{ route('user.vote.store', $poll->id) }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label fw-bold">Pilih Opsi:</label>
                            <div class="choices-list">
                                @foreach($poll->choices as $choice)
                                <div class="choice-item mb-2">
                                    <input type="radio" 
                                           name="choice_id" 
                                           value="{{ $choice->id }}" 
                                           id="choice{{ $choice->id }}" 
                                           class="btn-check" 
                                           required>
                                    <label for="choice{{ $choice->id }}" 
                                           class="btn btn-outline-primary w-100 text-start choice-label">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <span>{{ $choice->name }}</span>
                                            @if($choice->description)
                                            <small class="text-muted">{{ $choice->description }}</small>
                                            @endif
                                        </div>
                                    </label>
                                </div>
                                @endforeach
                            </div>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-success btn-lg">
                                <i class="bi bi-check-circle"></i> Submit Vote
                            </button>
                        </div>
                    </form>
                    @endif

                    @if(!$poll->isActive())
                    <div class="alert alert-warning">
                        <i class="bi bi-exclamation-triangle"></i>
                        Polling ini sudah tidak aktif.
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.choice-label {
    padding: 12px 16px;
    border: 2px solid #dee2e6;
    border-radius: 8px;
    transition: all 0.3s;
}
.choice-label:hover {
    border-color: #0d6efd;
    background-color: #f8f9fa;
}
.btn-check:checked + .choice-label {
    border-color: #0d6efd;
    background-color: #e7f1ff;
    color: #0d6efd;
}
</style>
@endsection