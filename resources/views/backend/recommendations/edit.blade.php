@extends('backend.layout')

@section('content')
<h2 class="mb-4">Edit Recommendation</h2>

<form action="{{ route('recommendations.update', $recommendation->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label>Product</label>
        <select name="product_id" class="form-control" required>
            <option value="">Select Product</option>
            @foreach($products as $product)
            <option value="{{ $product->id }}" {{ $recommendation->product_id == $product->id ? 'selected' : '' }}>
                {{ $product->name }}
            </option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label>Doctor</label>
        <select name="doctor_id" class="form-control" required>
            <option value="">Select Doctor</option>
            @foreach($doctors as $doctor)
            <option value="{{ $doctor->id }}" {{ $recommendation->doctor_id == $doctor->id ? 'selected' : '' }}>
                {{ $doctor->name }}
            </option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label>Recommended For (Skin Type)</label>
        <select name="recommended_for" class="form-control" required>
            <option value="">Select Skin Type</option>
            <option value="Normal" {{ $recommendation->recommended_for == 'Normal' ? 'selected' : '' }}>Normal</option>
            <option value="Oily" {{ $recommendation->recommended_for == 'Oily' ? 'selected' : '' }}>Oily</option>
            <option value="Dry" {{ $recommendation->recommended_for == 'Dry' ? 'selected' : '' }}>Dry</option>
            <option value="Combination" {{ $recommendation->recommended_for == 'Combination' ? 'selected' : '' }}>Combination</option>
        </select>
    </div>

    <button class="btn btn-success">Update</button>
    <a href="{{ route('recommendations.index') }}" class="btn btn-secondary">Cancel</a>
</form>
@endsection
