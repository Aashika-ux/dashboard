<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
 
    public function index()
    {
        // You can fetch stats here, like number of users, products
        $usersCount = \App\Models\User::count();
        $productsCount = \App\Models\Product::count();
        $DoctorCount = \App\Models\Doctor::count();


        return view('backend.dashboard', compact('usersCount', 'productsCount','DoctorCount'));
    }
}


