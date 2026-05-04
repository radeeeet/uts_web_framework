@extends('layouts.app')

@section('content')

        @foreach($articles as $item)
       <div class="container bg-white py-5">
    <!-- Tombol Tambah (Create) -->
    <a href="{{ route('articles.create') }}" class="btn btn-success mb-4">+ Tambah Artikel Baru</a>

    <div class="row">
        @foreach($articles as $item)
        <div class="col-12 mb-4">
            <div class="card shadow-sm border-0">
                <div class="row g-0">
                    <div class="col-md-4">
                        <!-- Menampilkan gambar Picsum berdasarkan ID artikel agar unik -->
                        <img src="https://picsum.photos/400/250?random={{ $item->id }}" class="img-fluid rounded-start w-100 h-100" style="object-fit: cover;">
                    </div>
                    <div class="col-md-8">
                        <div class="card-body p-4">
                            <h4 class="card-title fw-bold">{{ $item->title }}</h4>
                            <p class="card-text text-muted">{{ $item->desc }}</p>
                            
                            <!-- Aksi (Update & Delete) -->
                            <div class="mt-3">
                                <a href="{{ route('articles.edit', $item->id) }}" class="btn btn-warning btn-sm">Edit</a>
                                
                                <form action="{{ route('articles.destroy', $item->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus?')">Hapus</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>

@endsection