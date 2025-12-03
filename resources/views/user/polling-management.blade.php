@extends('user.layouts.app')

@section('title', 'Polling Management - Sistem Voting')
@section('page-title', 'Polling Management')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <!-- Header -->
                <div
                    class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    {{-- Judul halaman bisa diletakkan di sini jika berbeda dari @page-title --}}
                    <div class="btn-toolbar mb-2 mb-md-0">
                        <div class="btn-group me-2">
                            <button type="button" class="btn btn-sm btn-outline-secondary">
                                <i class="bi bi-filter me-1"></i> Filter
                            </button>
                            {{-- Tambahkan tombol lain jika perlu, misal: Tambah Polling --}}
                        </div>
                    </div>
                </div>

                <!-- Daftar Polling -->
                <div class="card">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Judul Polling</th>
                                        <th>Deskripsi</th>
                                        <th>Periode</th>
                                        <th>Status</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    {{-- Asumsi variabel $polls dikirim dari controller --}}
                                    @forelse ($polls as $poll)
                                        <tr>
                                            <td>{{ $poll->title }}</td>
                                            <td>{{ Str::limit($poll->description, 50) }}</td>
                                            <td>{{ $poll->start_date->format('d M Y') }} -
                                                {{ $poll->end_date->format('d M Y') }}</td>
                                            <td>
                                                @if ($poll->status == 'aktif')
                                                    <span
                                                        class="badge bg-success text-capitalize">{{ $poll->status }}</span>
                                                @elseif ($poll->status == 'selesai')
                                                    <span
                                                        class="badge bg-secondary text-capitalize">{{ $poll->status }}</span>
                                                @else
                                                    <span
                                                        class="badge bg-warning text-capitalize">{{ $poll->status }}</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if ($poll->hasUserVoted)
                                                    <a href="{{ route('user.vote.result', $poll->id) }}"
                                                        class="btn btn-success">
                                                        Hasil
                                                    </a>
                                                @else
                                                    <a href="{{ route('user.vote.show', $poll->id) }}"
                                                        class="btn btn-primary">
                                                        Vote
                                                    </a>
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="text-center">Belum ada polling yang tersedia.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
