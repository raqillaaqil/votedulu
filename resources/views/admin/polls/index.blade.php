@extends('admin.layouts.app')

@section('title', 'Polling Management')
@section('page-title', 'Polling Management')

@section('header-actions')
    <!-- Header -->
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
        <div class="btn-toolbar mb-2 mb-md-0">
            <div class="btn-group me-2">
                <!-- Tombol Trash -->
                <a href="{{ route('admin.polls.trash') }}" class="btn btn-sm btn-outline-warning">
                    <i class="bi bi-trash me-1"></i> Trash
                </a>
            </div>
            <div class="btn-group me-2">
                <!-- Tombol Export -->
                <a href="{{ route('admin.polls.export.excel') }}" class="btn btn-sm btn-outline-success">
                    <i class="bi bi-file-excel me-1"></i> Excel
                </a>
                <a href="{{ route('admin.polls.export.csv') }}" class="btn btn-sm btn-outline-info">
                    <i class="bi bi-file-text me-1"></i> CSV
                </a>
            </div>
            <a href="{{ route('admin.polls.create') }}" class="btn btn-sm btn-outline-secondary">
                <i class="bi bi-plus-circle me-1"></i> Tambah Polling
            </a>

        </div>
    </div>
@endsection

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card table-card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Daftar Polling</h5>
                </div>
                <div class="card-body">
                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="bi bi-check-circle-fill me-2"></i>
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>Judul Polling</th>
                                    <th>Kategori</th>
                                    <th>Periode</th>
                                    <th>Status</th>
                                    <th>Total Vote</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($polls as $poll)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>
                                            <strong class="d-block">{{ $poll->title }}</strong>
                                            <small class="text-muted">{{ Str::limit($poll->description, 50) }}</small>
                                        </td>
                                        <td>
                                            <span class="badge bg-info">{{ $poll->category->name ?? 'No Category' }}</span>
                                        </td>
                                        <td>
                                            <small class="d-block">{{ $poll->start_date->format('d M Y') }}</small>
                                            <small class="d-block">{{ $poll->end_date->format('d M Y') }}</small>
                                        </td>
                                        <td>
                                            @if ($poll->status == 'active')
                                                <span class="badge bg-success">Aktif</span>
                                            @else
                                                <span class="badge bg-secondary">Nonaktif</span>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="badge bg-primary">{{ $poll->votes_count ?? 0 }} votes</span>
                                        </td>
                                        <td>
                                            <div class="btn-group btn-group-sm">
                                                <a href="{{ route('admin.polls.show', $poll->id) }}"
                                                    class="btn btn-outline-info" title="Detail">
                                                    <i class="bi bi-eye"></i>
                                                </a>
                                                <a href="{{ route('admin.polls.edit', $poll->id) }}"
                                                    class="btn btn-outline-primary" title="Edit">
                                                    <i class="bi bi-pencil"></i>
                                                </a>
                                                <form action="{{ route('admin.polls.destroy', $poll->id) }}" method="POST"
                                                    class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-outline-danger"
                                                        onclick="return confirm('Yakin hapus polling {{ $poll->title }}?')"
                                                        title="Hapus">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center text-muted py-4">
                                            <i class="bi bi-bar-chart display-4 d-block mb-2"></i>
                                            Belum ada polling
                                            <a href="{{ route('admin.polls.create') }}"
                                                class="btn btn-primary btn-sm mt-2">
                                                Buat Polling Pertama
                                            </a>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    @if ($polls->hasPages())
                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <div class="text-muted">
                                Menampilkan {{ $polls->firstItem() }} - {{ $polls->lastItem() }} dari
                                {{ $polls->total() }} polling
                            </div>
                            {{ $polls->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
