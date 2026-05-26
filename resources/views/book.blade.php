@extends('layouts.app')

@section('title', $book->title)

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-lg-8 mb-4">
            <a href="{{ route('landing') }}" class="btn btn-outline-secondary mb-3"><i class="bi bi-arrow-left"></i> Back</a>
            
            <div class="card book-card">
                <div class="card-body">
                    <div class="mb-3">
                        <span class="badge bg-primary">{{ $book->category->name ?? 'Uncategorized' }}</span>
                    </div>
                    <h1 class="card-title">{{ $book->title }}</h1>
                    <p class="lead text-muted">{{ $book->description }}</p>
                    
                    <div class="mt-4 p-4 bg-light rounded">
                        <h3 class="price">${{ number_format($book->price, 2) }}</h3>
                        <p class="text-success"><i class="bi bi-check-circle"></i> Digital delivery - Instant access</p>
                        <p class="text-success"><i class="bi bi-check-circle"></i> 7-day download window</p>
                        <p class="text-success"><i class="bi bi-check-circle"></i> Secure bKash payment</p>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-lg-4">
            <div class="card book-card sticky-top" style="top: 20px;">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Complete Your Purchase</h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('order.store') }}">
                        @csrf
                        <input type="hidden" name="book_id" value="{{ $book->id }}">
                        
                        @if($errors->any())
                        <div class="alert alert-danger mb-3">
                            @foreach($errors->all() as $error)
                                <div>{{ $error }}</div>
                            @endforeach
                        </div>
                        @endif
                        
                        <div class="mb-3">
                            <label class="form-label">Phone Number</label>
                            <input name="phone" class="form-control @error('phone') is-invalid @enderror" placeholder="01XXXXXXXXX" required>
                            @error('phone') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Email Address</label>
                            <input name="email" type="email" class="form-control @error('email') is-invalid @enderror" placeholder="your@email.com" required>
                            @error('email') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">bKash Transaction ID</label>
                            <input name="transaction_id" class="form-control @error('transaction_id') is-invalid @enderror" placeholder="Enter transaction ID" required>
                            @error('transaction_id') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>
                        
                        <button type="submit" class="btn btn-success w-100 btn-lg">
                            <i class="bi bi-check-circle"></i> Place Order
                        </button>
                        
                        <small class="d-block text-center mt-3 text-muted">
                            Admin will verify and send download link via email
                        </small>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
