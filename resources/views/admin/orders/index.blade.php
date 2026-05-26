@extends('admin.layout')
@section('title', 'Orders')
@section('content')
<h3 class="mb-4">Orders</h3>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="bg-light">
                <tr>
                    <th>ID</th>
                    <th>Book</th>
                    <th>Customer</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($orders as $order)
                <tr>
                    <td>#{{ $order->id }}</td>
                    <td>{{ $order->book->title }}</td>
                    <td>{{ $order->email }}</td>
                    <td>
                        @if($order->status === 'pending')
                            <span class="badge bg-warning">Pending</span>
                        @elseif($order->status === 'approved')
                            <span class="badge bg-success">Approved</span>
                        @else
                            <span class="badge bg-danger">Rejected</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('admin.orders.show', $order->id) }}" class="btn btn-sm btn-info"><i class="bi bi-eye"></i></a>
                        @if($order->status === 'pending')
                            <form method="POST" action="{{ route('admin.orders.approve', $order->id) }}" style="display: inline;">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-success"><i class="bi bi-check"></i> Approve</button>
                            </form>
                        @endif
                        <form method="POST" action="{{ route('admin.orders.destroy', $order->id) }}" style="display: inline;" onsubmit="return confirm('Delete?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
{{ $orders->links() }}
@endsection
