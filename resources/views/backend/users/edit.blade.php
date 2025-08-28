@extends('backend.layout')

@section('content')
<div class="container-fluid">
<h2>Edit User</h2>
<form action="{{ route('users.update', $user->id) }}" method="POST">
@csrf
@method('PUT')

<div class="mb-3">
<label>Name</label>
<input type="text" name="name" class="form-control" value="{{ $user->name }}" required>
</div>

<div class="mb-3">
<label>Email</label>
<input type="email" name="email" class="form-control" value="{{ $user->email }}" required>
</div>

<div class="mb-3">
<label>Password (leave blank to keep current)</label>
<input type="password" name="password" class="form-control">
</div>

<div class="mb-3">
<label>Confirm Password</label>
<input type="password" name="password_confirmation" class="form-control">
</div>

<div class="mb-3">
<label>Role</label>
<select name="role" class="form-control" required>
<option value="user" @if($user->role=='user') selected @endif>User</option>
<option value="admin" @if($user->role=='admin') selected @endif>Admin</option>
</select>
</div>

<button class="btn btn-success">Update User</button>
<a href="{{ route('users.index') }}" class="btn btn-secondary">Cancel</a>
</form>
</div>
@endsection
