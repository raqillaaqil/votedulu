{{-- resources/views/user/voting/detail.blade.php --}}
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
                <h1 class="h2">Detail Voting</h1>
                <div class="btn-toolbar mb-2 mb-md-0">
                    <a href="{{ route('user.polling-management') }}" class="btn btn-sm btn-outline-secondary">
                        <i class="bi bi-arrow-left me-1"></i> Kembali
                    </a>
                </div>
            </div>

            <!-- Detail Voting -->
            <div class="row">
                <div class="col-lg-8">
                    <div class="card">
                        <div class="card-header bg-primary text-white">
                            <h5 class="card-title mb-0">{{ $poll->title }}</h5>
                        </div>
                        <div class="card-body">
                            <p class="card-text">{{ $poll->description }}</p>
                            
                            <div class="mb-4">
                                <h6>Periode Voting:</h6>
                                <p class="mb-1">{{ $poll->start_date->format('d F Y') }} - {{ $poll->end_date->format('d F Y') }}</p>
                                <span class="badge bg-success">{{ $poll->status }}</span>
                            </div>

                            <hr>

                            <h6 class="mb-3">Pilihan Kandidat:</h6>
                            
                            <!-- Form Voting -->
                            <form action="{{ route('user.vote.store', $poll->id) }}" method="POST">
                                @csrf
                                
                                @foreach($poll->choices as $choice)
                                <div class="mb-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" 
                                               name="choice_id" 
                                               id="choice{{ $choice->id }}" 
                                               value="{{ $choice->id }}"
                                               required>
                                        <label class="form-check-label d-flex align-items-center" for="choice{{ $choice->id }}">
                                            <div class="me-3">
                                                <i class="bi bi-person-circle fs-2 text-primary"></i>
                                            </div>
                                            <div>
                                                <strong>{{ $choice->choice_text }}</strong>
                                                @if($choice->description)
                                                <p class="mb-0 text-muted">{{ $choice->description }}</p>
                                                @endif
                                            </div>
                                        </label>
                                    </div>
                                </div>
                                @endforeach

                                <div class="d-grid gap-2 mt-4">
                                    <button type="submit" class="btn btn-primary btn-lg">
                                        <i class="bi bi-check-circle me-2"></i> Submit Voting Saya
                                    </button>
                                    <a href="{{ route('user.vote.result', $poll->id) }}" class="btn btn-outline-secondary">
                                        <i class="bi bi-eye me-1"></i> Lihat Hasil Sementara
                                    </a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="card">
                        <div class="card-header">
                            <h6 class="card-title mb-0">Informasi Voting</h6>
                        </div>
                        <div class="card-body">
                            @php
                                $totalVotes = $poll->votes()->count();
                                $totalChoices = $poll->choices()->count();
                            @endphp
                            <div class="mb-3">
                                <small class="text-muted">Total Pilihan</small>
                                <h5>{{ $totalChoices }} Kandidat</h5>
                            </div>
                            <div class="mb-3">
                                <small class="text-muted">Total Partisipan</small>
                                <h5>{{ $totalVotes }} Orang</h5>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>
@endsection