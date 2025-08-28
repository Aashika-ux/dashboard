@extends('backend.layout')

@section('content')
<h2>Add Doctor</h2>
<form action="{{ route('doctors.store') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label>Name</label>
        <input type="text" name="name" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Specialization</label>
        <input type="text" name="specialization" class="form-control">
    </div>
    <button class="btn btn-success">Save</button>
    <a href="{{ route('doctors.index') }}" class="btn btn-secondary">Cancel</a>
</form>
@endsection
