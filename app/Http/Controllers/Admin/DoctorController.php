<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Doctor;

class DoctorController extends Controller
{
    public function index() {
        $doctors = Doctor::all();
        return view('backend.doctors.index', compact('doctors'));
    }

    public function create() {
        return view('backend.doctors.create');
    }

    public function store(Request $request) {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'specialization' => 'nullable|string|max:255',
        ]);

        Doctor::create($data);

        return redirect()->route('doctors.index')->with('success','Doctor added successfully!');
    }

    public function edit(Doctor $doctor) {
        return view('backend.doctors.edit', compact('doctor'));
    }

    public function update(Request $request, Doctor $doctor) {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'specialization' => 'nullable|string|max:255',
        ]);

        $doctor->update($data);

        return redirect()->route('doctors.index')->with('success','Doctor updated successfully!');
    }

    public function destroy(Doctor $doctor) {
        $doctor->delete();
        return redirect()->route('doctors.index')->with('success','Doctor deleted successfully!');
    }
}
