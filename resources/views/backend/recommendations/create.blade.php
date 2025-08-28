@extends('backend.layout')

@section('content')
<h2>Add Recommendation</h2>
<form action="{{ route('recommendations.store') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label>Product</label>
        <select name="product_id" class="form-control" required>
            <option value="">Select Product</option>
            @foreach($products as $product)
            <option value="{{ $product->id }}">{{ $product->name }}</option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label>Doctor</label>
        <select name="doctor_id" class="form-control" required>
            <option value="">Select Doctor</option>
            @foreach($doctors as $doctor)
            <option value="{{ $doctor->id }}">{{ $doctor->name }}</option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label>Recommended For (Skin Type)</label>
        <select name="recommended_for" class="form-control" required>
            <option value="">Select Skin Type</option>
            <option value="Normal">Normal</option>
            <option value="Oily">Oily</option>
            <option value="Dry">Dry</option>
            <option value="Combination">Combination</option>
        </select>
    </div>

    <button class="btn btn-success">Save</button>
    <a href="{{ route('recommendations.index') }}" class="btn btn-secondary">Cancel</a>
</form>
@endsection
