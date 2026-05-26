@extends('admin.layout')
@section('title', 'Order Details')
@section('content')
<h3 class="mb-4">Order #{{ $order->id }}</h3>

<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Order Information</h5>
            </div>
            <div class="card-body">
                <p><strong>Book:</strong> {{ $order->book->title }}</p>
                <p><strong>Price:</strong> ${{ number_format($order->book->price, 2) }}</p>
                <p><strong>Status:</strong> 
                    @if($order->status === 'pending')
                        <span class="badge bg-warning">Pending</span>
                    @elseif($order->status === 'approved')
                        <span class="badge bg-success">Approved</span>
                    @else
                        <span class="badge bg-danger">Rejected</span>
                    @endif
                </p>
                <p><strong>Date:</strong> {{ $order->created_at->format('Y-m-d H:i') }}</p>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-secondary text-white">
                <h5 class="mb-0">Customer Information</h5>
            </div>
            <div class="card-body">
                <p><strong>Email:</strong> {{ $order->email }}</p>
                <p><strong>Phone:</strong> {{ $order->phone }}</p>
                <p><strong>Transaction ID:</strong> {{ $order->transaction_id }}</p>
            </div>
        </div>
    </div>
</div>

@if($order->status === 'pending')
<div class="mt-3">
    <form method="POST" action="{{ route('admin.orders.approve', $order->id) }}" style="display: inline;">
        @csrf
        <button type="submit" class="btn btn-success"><i class="bi bi-check"></i> Approve Order</button>
    </form>
</div>
@endif

<a href="{{ route('admin.orders.index') }}" class="btn btn-secondary mt-3">Back</a>
@endsection
