@extends('backend.layout')

@section('content')
<h2>Product Recommendations</h2>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<a href="{{ route('recommendations.create') }}" class="btn btn-primary mb-3">Add Recommendation</a>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>ID</th>
            <th>Product</th>
            <th>Doctor</th>
            <th>Recommended For</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($recommendations as $rec)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $rec->product->name }}</td>
            <td>{{ $rec->doctor->name }}</td>
            <td>{{ $rec->recommended_for }}</td>
            <td>
                <a href="{{ route('recommendations.edit', $rec->id) }}" class="btn btn-sm btn-warning">Edit</a>
                <form action="{{ route('recommendations.destroy', $rec->id) }}" method="POST" style="display:inline-block;">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-sm btn-danger" onclick="return confirm('Delete this recommendation?')">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
