<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ProductRecommendation;
use App\Models\Product;
use App\Models\Doctor;

class ProductRecommendationController extends Controller
{
    public function index() {
        $recommendations = ProductRecommendation::with(['product','doctor'])->get();
        return view('backend.recommendations.index', compact('recommendations'));
    }

    public function create() {
        $products = Product::all();
        $doctors = Doctor::all();
        return view('backend.recommendations.create', compact('products','doctors'));
    }

    public function store(Request $request) {
        $data = $request->validate([
            'product_id' => 'required|exists:products,id',
            'doctor_id' => 'required|exists:doctors,id',
            'recommended_for' => 'required|string|max:255',
        ]);

        ProductRecommendation::create($data);
        return redirect()->route('recommendations.index')->with('success','Recommendation added successfully!');
    }

    public function edit(ProductRecommendation $recommendation) {
        $products = Product::all();
        $doctors = Doctor::all();
        return view('backend.recommendations.edit', compact('recommendation','products','doctors'));
    }

    public function update(Request $request, ProductRecommendation $recommendation) {
        $data = $request->validate([
            'product_id' => 'required|exists:products,id',
            'doctor_id' => 'required|exists:doctors,id',
            'recommended_for' => 'required|string|max:255',
        ]);

        $recommendation->update($data);
        return redirect()->route('recommendations.index')->with('success','Recommendation updated successfully!');
    }

    public function destroy(ProductRecommendation $recommendation) {
        $recommendation->delete();
        return redirect()->route('recommendations.index')->with('success','Recommendation deleted successfully!');
    }
}
