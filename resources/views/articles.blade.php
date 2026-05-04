@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold">Latest Articles</h2>
    <a href="{{ route('articles.create') }}" class="btn btn-success">+ New Article</a>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="row">
    @forelse($articles as $item)
        <div class="col-md-4 mb-4">
            <div class="card h-100 shadow-sm border-0">
                <img src="https://picsum.photos/seed/{{ $item->id }}/600/400" class="card-img-top">
                <div class="card-body">
                    <h5 class="card-title fw-bold">{{ $item->title }}</h5>
                    <p class="card-text text-muted">{{ \Illuminate\Support\Str::limit($item->desc, 100) }}</p>
                </div>
                <div class="card-footer bg-white border-0 pb-3">
                    <a href="{{ route('articles.edit', $item->id) }}" class="btn btn-sm btn-warning">Edit</a>
                    <form action="{{ route('articles.destroy', $item->id) }}" method="POST" class="d-inline">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus?')">Delete</button>
                    </form>
                </div>
            </div>
        </div>
    @empty
        <p class="text-center">No articles found.</p>
    @endforelse
</div>

<div class="d-flex justify-content-center">
    {!! $articles->links() !!}
</div>
@endsection