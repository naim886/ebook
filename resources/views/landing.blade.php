@extends('layouts.app')

@section('title', 'Home - Ebook Store')

@section('content')
<section class="hero">
    <h1>Welcome to Ebook Store</h1>
    <p>Discover thousands of quality ebooks at your fingertips</p>
    <div class="input-group w-50 mx-auto">
        <input type="text" class="form-control" placeholder="Search ebooks...">
        <button class="btn btn-light" type="button"><i class="bi bi-search"></i></button>
    </div>
</section>

<div class="container py-5">
    <div class="row">
        <div class="col-lg-3 mb-5">
            <h5 class="section-title" style="text-align: left; font-size: 1.3rem; margin-top: 0;">Categories</h5>
            <div class="d-flex flex-column gap-2">
                @foreach($categories as $cat)
                <a href="{{ route('category.show', $cat->slug) }}" class="category-link text-dark">
                    <i class="bi bi-tag"></i> {{ $cat->name }}
                </a>
                @endforeach
            </div>
        </div>
        
        <div class="col-lg-9">
            <h2 class="section-title">Featured Books</h2>
            <div class="row">
                @foreach($featured as $book)
                <div class="col-md-4 mb-4">
                    <div class="card book-card h-100">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title">{{ $book->title }}</h5>
                            <small class="text-muted mb-2">{{ $book->category->name ?? 'Unknown' }}</small>
                            <p class="card-text flex-grow-1">{{ Str::limit($book->description, 80) }}</p>
                            <div class="price">${{ number_format($book->price, 2) }}</div>
                            <a href="{{ route('book.show', $book->id) }}" class="btn btn-primary mt-auto">View Details</a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

<section style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 60px 0; margin-top: 3rem;">
    <div class="container">
        <div class="row text-center">
            <div class="col-md-4 mb-4">
                <div class="feature-icon" style="background: white; color: #667eea; margin-left: auto; margin-right: auto;"><i class="bi bi-lightning-charge"></i></div>
                <h5>Fast Downloads</h5>
                <p>Instant access to your ebooks after payment approval</p>
            </div>
            <div class="col-md-4 mb-4">
                <div class="feature-icon" style="background: white; color: #667eea; margin-left: auto; margin-right: auto;"><i class="bi bi-shield-check"></i></div>
                <h5>Secure Payment</h5>
                <p>Safe and secure transactions via bKash</p>
            </div>
            <div class="col-md-4 mb-4">
                <div class="feature-icon" style="background: white; color: #667eea; margin-left: auto; margin-right: auto;"><i class="bi bi-book"></i></div>
                <h5>Quality Content</h5>
                <p>Curated collection of premium ebooks</p>
            </div>
        </div>
    </div>
</section>
@endsection
