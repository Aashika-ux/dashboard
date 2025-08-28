@extends('backend.layout')

@section('content')
<h2>Edit Doctor</h2>
<form action="{{ route('doctors.update', $doctor->id) }}" method="POST">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label>Name</label>
        <input type="text" name="name" class="form-control" value="{{ $doctor->name }}" required>
    </div>
    <div class="mb-3">
        <label>Specialization</label>
        <input type="text" name="specialization" class="form-control" value="{{ $doctor->specialization }}">
    </div>
    <button class="btn btn-success">Update</button>
    <a href="{{ route('doctors.index') }}" class="btn btn-secondary">Cancel</a>
</form>
@endsection
