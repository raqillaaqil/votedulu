@extends('admin.layouts.app')

@section('title', 'Buat Polling Baru')
@section('page-title', 'Buat Polling Baru')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Form Polling Baru</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.polls.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    <div class="row">
                        <div class="col-md-8">
                            <!-- Basic Info -->
                            <div class="mb-3">
                                <label class="form-label">Judul Polling <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="title" value="{{ old('title') }}" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Deskripsi</label>
                                <textarea class="form-control" name="description" rows="3">{{ old('description') }}</textarea>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Kategori <span class="text-danger">*</span></label>
                                        <select class="form-select" name="category_id" required>
                                            <option value="">Pilih Kategori</option>
                                            @foreach($categories as $category)
                                                <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                                    {{ $category->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Banner Polling</label>
                                        <input type="file" class="form-control" name="banner" accept="image/*">
                                    </div>
                                </div>
                            </div>

                            <!-- Date Range -->
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Tanggal Mulai <span class="text-danger">*</span></label>
                                        <input type="date" class="form-control" name="start_date" value="{{ old('start_date') }}" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Tanggal Selesai <span class="text-danger">*</span></label>
                                        <input type="date" class="form-control" name="end_date" value="{{ old('end_date') }}" required>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Poll Choices -->
                    <div class="mb-4">
                        <label class="form-label">Pilihan Voting <span class="text-danger">*</span></label>
                        <div id="choices-container">
                            <div class="choice-item mb-3 p-3 border rounded">
                                <div class="row">
                                    <div class="col-md-8">
                                        <input type="text" class="form-control" name="choices[0][text]" placeholder="Teks pilihan" required>
                                    </div>
                                    <div class="col-md-3">
                                        <input type="file" class="form-control" name="choices[0][image]" accept="image/*">
                                    </div>
                                    <div class="col-md-1">
                                        <button type="button" class="btn btn-danger remove-choice" disabled>
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <button type="button" id="add-choice" class="btn btn-outline-primary btn-sm">
                            <i class="bi bi-plus me-1"></i> Tambah Pilihan
                        </button>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('admin.polls.index') }}" class="btn btn-secondary">Kembali</a>
                        <button type="submit" class="btn btn-primary">Buat Polling</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
let choiceCount = 1;

document.getElementById('add-choice').addEventListener('click', function() {
    const container = document.getElementById('choices-container');
    const newChoice = document.createElement('div');
    newChoice.className = 'choice-item mb-3 p-3 border rounded';
    newChoice.innerHTML = `
        <div class="row">
            <div class="col-md-8">
                <input type="text" class="form-control" name="choices[${choiceCount}][text]" placeholder="Teks pilihan" required>
            </div>
            <div class="col-md-3">
                <input type="file" class="form-control" name="choices[${choiceCount}][image]" accept="image/*">
            </div>
            <div class="col-md-1">
                <button type="button" class="btn btn-danger remove-choice">
                    <i class="bi bi-trash"></i>
                </button>
            </div>
        </div>
    `;
    container.appendChild(newChoice);
    choiceCount++;

    // Enable remove buttons for all choices
    document.querySelectorAll('.remove-choice').forEach(btn => {
        btn.disabled = false;
    });
});

// Remove choice functionality
document.addEventListener('click', function(e) {
    if (e.target.classList.contains('remove-choice') || e.target.closest('.remove-choice')) {
        const btn = e.target.classList.contains('remove-choice') ? e.target : e.target.closest('.remove-choice');
        const choiceItem = btn.closest('.choice-item');
        if (document.querySelectorAll('.choice-item').length > 1) {
            choiceItem.remove();
        }
    }
});
</script>
@endpush