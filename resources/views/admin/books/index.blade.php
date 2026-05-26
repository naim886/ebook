@extends('admin.layout')
@section('title', 'Books')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3>Books</h3>
    <a href="{{ route('admin.books.create') }}" class="btn btn-primary"><i class="bi bi-plus"></i> New Book</a>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="bg-light">
                <tr>
                    <th>Title</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($books as $book)
                <tr>
                    <td>{{ $book->title }}</td>
                    <td>{{ $book->category->name ?? 'N/A' }}</td>
                    <td>${{ number_format($book->price, 2) }}</td>
                    <td>
                        <a href="{{ route('admin.books.edit', $book->id) }}" class="btn btn-sm btn-warning"><i class="bi bi-pencil"></i></a>
                        <form method="POST" action="{{ route('admin.books.destroy', $book->id) }}" style="display: inline;" onsubmit="return confirm('Delete?')">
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
{{ $books->links() }}
@endsection
