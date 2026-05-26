@extends('admin.layout')
@section('title', 'Admin Login')
@section('content')
<div class="d-flex justify-content-center align-items-center" style="min-height: 100vh; margin-left: -250px;">
    <div class="card w-100" style="max-width: 400px;">
        <div class="card-body">
            <h3 class="text-center mb-4">Admin Login</h3>
            @if($errors->any())
                <div class="alert alert-danger">{{ $errors->first() }}</div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif
            <form method="POST" action="{{ route('admin.authenticate') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-primary w-100">Login</button>
            </form>
        </div>
    </div>
</div>
@endsection
