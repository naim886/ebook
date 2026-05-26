@extends('layouts.app')

@section('title', $category->name . ' - Category')

@section('content')
<section class="hero">
    <h1>{{ $category->name }}</h1>
    <p>{{ $category->description }}</p>
</section>

<div class="container py-5">
    <div class="row mb-4">
        <div class="col">
            <a href="{{ route('landing') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i> Back</a>
        </div>
    </div>
    
    <div class="row">
        @if($books->count() > 0)
            @foreach($books as $book)
            <div class="col-md-4 mb-4">
                <div class="card book-card h-100">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">{{ $book->title }}</h5>
                        <p class="card-text flex-grow-1">{{ Str::limit($book->description, 100) }}</p>
                        <div class="price">${{ number_format($book->price, 2) }}</div>
                        <a href="{{ route('book.show', $book->id) }}" class="btn btn-primary mt-auto">Buy Now</a>
                    </div>
                </div>
            </div>
            @endforeach
        @else
            <div class="col-12 text-center py-5">
                <p class="text-muted">No books in this category yet.</p>
            </div>
        @endif
    </div>
    
    <nav class="mt-5">
        {{ $books->links() }}
    </nav>
</div>
@endsection
