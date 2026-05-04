@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-warning p-3">
                    <h5 class="mb-0 text-dark">Edit Artikel: {{ $article->title }}</h5>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('articles.update', $article->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        
                        <div class="mb-3">
                            <label for="title" class="form-label fw-bold">Judul Artikel</label>
                            <input type="text" name="title" class="form-control @error('title') is-invalid @enderror" id="title" value="{{ old('title', $article->title) }}">
                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold d-block">Foto Saat Ini</label>
                            @if($article->image)
                                <img src="{{ asset('storage/' . $article->image) }}" class="img-thumbnail mb-2" style="height: 150px;">
                            @else
                                <p class="text-muted italic">Tidak ada foto.</p>
                            @endif
                            <input type="file" name="image" class="form-control @error('image') is-invalid @enderror">
                            <small class="text-muted">Biarkan kosong jika tidak ingin mengganti foto.</small>
                        </div>

                        <div class="mb-3">
                            <label for="desc" class="form-label fw-bold">Isi Artikel</label>
                            <textarea name="desc" class="form-control @error('desc') is-invalid @enderror" id="desc" rows="6">{{ old('desc', $article->desc) }}</textarea>
                            @error('desc')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('home') }}" class="btn btn-light border">Batal</a>
                            <button type="submit" class="btn btn-warning px-4">Update Artikel</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection