@extends('admin.layouts.app')

@section('title', 'Edit Polling')
@section('page-title', 'Edit Polling')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Edit Polling: {{ $poll->title }}</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.polls.update', $poll->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    
                    <div class="row">
                        <div class="col-md-8">
                            <div class="mb-3">
                                <label class="form-label">Judul Polling <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="title" value="{{ old('title', $poll->title) }}" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Deskripsi</label>
                                <textarea class="form-control" name="description" rows="3">{{ old('description', $poll->description) }}</textarea>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Kategori <span class="text-danger">*</span></label>
                                        <select class="form-select" name="category_id" required>
                                            <option value="">Pilih Kategori</option>
                                            @foreach($categories as $category)
                                                <option value="{{ $category->id }}" {{ $poll->category_id == $category->id ? 'selected' : '' }}>
                                                    {{ $category->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Status <span class="text-danger">*</span></label>
                                        <select class="form-select" name="status" required>
                                            <option value="active" {{ $poll->status == 'active' ? 'selected' : '' }}>Aktif</option>
                                            <option value="inactive" {{ $poll->status == 'inactive' ? 'selected' : '' }}>Nonaktif</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Tanggal Mulai <span class="text-danger">*</span></label>
                                        <input type="date" class="form-control" name="start_date" value="{{ old('start_date', $poll->start_date->format('Y-m-d')) }}" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Tanggal Selesai <span class="text-danger">*</span></label>
                                        <input type="date" class="form-control" name="end_date" value="{{ old('end_date', $poll->end_date->format('Y-m-d')) }}" required>
                                    </div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Banner Polling</label>
                                @if($poll->banner)
                                    <div class="mb-2">
                                        <img src="{{ Storage::url($poll->banner) }}" alt="Banner" class="img-thumbnail" style="max-height: 150px;">
                                        <div class="form-check mt-2">
                                            <input class="form-check-input" type="checkbox" name="remove_banner" id="remove_banner">
                                            <label class="form-check-label" for="remove_banner">
                                                Hapus banner saat ini
                                            </label>
                                        </div>
                                    </div>
                                @endif
                                <input type="file" class="form-control" name="banner" accept="image/*">
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('admin.polls.index') }}" class="btn btn-secondary">Kembali</a>
                        <button type="submit" class="btn btn-primary">Update Polling</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection     