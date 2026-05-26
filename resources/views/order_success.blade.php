@extends('layouts.app')

@section('title', 'Order Received')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="card text-center">
                <div class="card-body py-5">
                    <div class="mb-4">
                        <i class="bi bi-check-circle text-success" style="font-size: 4rem;"></i>
                    </div>
                    <h2 class="card-title mb-3">Thank You!</h2>
                    <p class="lead">Your order has been successfully received.</p>
                    
                    <div class="alert alert-info mt-4">
                        <p class="mb-0">
                            <strong>Next Steps:</strong><br>
                            We've received your payment information. Our admin team will verify your bKash transaction shortly. Once approved, you'll receive an email with your download link.
                        </p>
                    </div>
                    
                    <p class="text-muted small mt-3">Check your email for updates. Download link will be valid for 7 days.</p>
                    
                    <a href="{{ route('landing') }}" class="btn btn-primary btn-lg">
                        <i class="bi bi-arrow-left"></i> Back to Store
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
