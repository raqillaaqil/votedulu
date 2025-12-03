@extends('admin.layouts.app')

@section('title', 'Poll Trash')
@section('page-title', 'Poll Trash')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card table-card">
            <div class="card-header">
                <h5 class="card-title mb-0">Data Polling Terhapus</h5>
            </div>
            <div class="card-body">
                @if(session('success'))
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
                                <th>Judul Polling</th>
                                <th>Kategori</th>
                                <th>Pembuat</th>
                                <th>Dihapus Pada</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($polls as $poll)
                            <tr>
                                <td>
                                    <strong>{{ $poll->title }}</strong>
                                    @if($poll->description)
                                        <br><small class="text-muted">{{ Str::limit($poll->description, 50) }}</small>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge bg-info">{{ $poll->category->name ?? 'No Category' }}</span>
                                </td>
                                <td>{{ $poll->creator->name ?? 'Unknown' }}</td>
                                <td>{{ $poll->deleted_at->format('d M Y H:i') }}</td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <form action="{{ route('admin.polls.restore', $poll->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-success" title="Kembalikan">
                                                <i class="bi bi-arrow-clockwise"></i>
                                            </button>
                                        </form>
                                        <form action="{{ route('admin.polls.force-delete', $poll->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger" 
                                                    onclick="return confirm('Hapus permanen polling ini?')" title="Hapus Permanen">
                                                <i class="bi bi-trash-fill"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">
                                    <i class="bi bi-trash display-4 d-block mb-2"></i>
                                    Tidak ada data polling terhapus
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                @if($polls->hasPages())
                <div class="d-flex justify-content-between align-items-center mt-3">
                    <div class="text-muted">
                        Menampilkan {{ $polls->firstItem() }} - {{ $polls->lastItem() }} dari {{ $polls->total() }} polling terhapus
                    </div>
                    {{ $polls->links() }}
                </div>
                @endif

                <div class="mt-3">
                    <a href="{{ route('admin.polls.index') }}" class="btn btn-secondary">
                        <i class="bi bi-arrow-left me-1"></i> Kembali ke Polling Management
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection