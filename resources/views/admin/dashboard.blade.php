@extends('admin.layout')
@section('title', 'Dashboard')
@section('content')
<h3 class="mb-4">Dashboard</h3>
<div class="row">
    <div class="col-md-3">
        <div class="card stat-card bg-primary">
            <div class="stat-value">{{ $pendingOrders }}</div>
            <div class="stat-label">Pending Orders</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card bg-success">
            <div class="stat-value">{{ $approvedOrders }}</div>
            <div class="stat-label">Approved Orders</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card bg-info">
            <div class="stat-value">{{ $books }}</div>
            <div class="stat-label">Total Books</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card bg-warning">
            <div class="stat-value">{{ $categories }}</div>
            <div class="stat-label">Categories</div>
        </div>
    </div>
</div>

<div class="row mt-5">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Quick Actions</h5>
            </div>
            <div class="card-body">
                <a href="{{ route('admin.books.create') }}" class="btn btn-primary mb-2"><i class="bi bi-plus"></i> New Book</a>
                <a href="{{ route('admin.categories.create') }}" class="btn btn-secondary mb-2"><i class="bi bi-plus"></i> New Category</a>
                <a href="{{ route('admin.orders.index') }}" class="btn btn-warning"><i class="bi bi-list"></i> View Pending Orders</a>
            </div>
        </div>
    </div>
</div>
@endsection
