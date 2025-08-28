@extends('backend.layout')

@section('content')
<div class="container-fluid">
    <h1 class="mb-4">Welcome to Skin Care Admin Dashboard</h1>

    <div class="row">
        <!-- Users Card -->
        <div class="col-md-4 mb-3">
            <div class="card text-white bg-primary h-100">
                <div class="card-body">
                    <h5 class="card-title">Users</h5>
                    <p class="card-text display-5">{{ $usersCount ?? 0 }}</p>
                </div>
            </div>
        </div>

        <!-- Products Card -->
        <div class="col-md-4 mb-3">
            <div class="card text-white bg-success h-100">
                <div class="card-body">
                    <h5 class="card-title">Products</h5>
                    <p class="card-text display-5">{{ $productsCount ?? 0 }}</p>
                </div>
            </div>
        </div>

         <!-- doctor count -->
         <div class="col-md-4 mb-3">
            <div class="card text-white bg-warning h-100">
                <div class="card-body">
                    <h5 class="card-title">Doctor</h5>
                    <p class="card-text display-5">{{ $DoctorCount ?? 0 }}</p>
                </div>
            </div>
        </div>

        <!-- Orders Card -->
        <!-- <div class="col-md-4 mb-3">
            <div class="card text-white bg-warning h-100">
                <div class="card-body">
                    <h5 class="card-title">Orders</h5>
                    <p class="card-text display-5">0</p>
                </div>
            </div>
        </div> -->
    </div>
</div>
@endsection
