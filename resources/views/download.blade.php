@extends('layouts.app')

@section('title', 'Download - ' . $book->title)

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="card">
                <div class="card-body text-center py-5">
                    <div class="mb-4">
                        <i class="bi bi-gift text-primary" style="font-size: 3rem;"></i>
                    </div>
                    <h2 class="card-title mb-2">{{ $book->title }}</h2>
                    <p class="lead text-success"><i class="bi bi-check-circle"></i> Your download is ready!</p>
                    
                    @if($book->file_path)
                        <div class="alert alert-info mb-4">
                            <small>Link expires: {{ $download->expires_at ? $download->expires_at->toDayDateTimeString() : 'soon' }}</small>
                        </div>
                        <a href="{{ asset('storage/' . $book->file_path) }}" class="btn btn-success btn-lg">
                            <i class="bi bi-download"></i> Download Now
                        </a>
                    @else
                        <p class="text-muted">No file assigned. Please contact support.</p>
                    @endif
                    
                    <a href="{{ route('landing') }}" class="btn btn-outline-secondary mt-3">
                        <i class="bi bi-arrow-left"></i> Back to Store
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
