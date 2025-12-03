@extends('user.layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card mt-5">
                <div class="card-body text-center py-5">
                    <i class="bi bi-check-circle-fill text-success" style="font-size: 4rem;"></i>
                    <h3 class="mt-3">Voting Berhasil!</h3>
                    <p class="text-muted">Terima kasih telah berpartisipasi dalam polling: 
                        <strong>{{ $poll->title }}</strong>
                    </p>
                    <a href="{{ route('user.polling-management') }}" class="btn btn-primary mt-3">
                        Kembali ke Polling
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection