<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    // List all users
    public function index() {
        $users = User::all();
        return view('backend.users.index', compact('users'));
    }

    // Show create form
    public function create() {
        return view('backend.users.create');
    }

    // Save new user
    public function store(Request $request) {
        $data = $request->validate([
            'name'=>'required|string|max:255',
            'email'=>'required|email|unique:users,email',
            'password'=>'required|string|min:6|confirmed',
            'role'=>'required|string|in:user,admin',
        ]);

        $data['password'] = Hash::make($data['password']);
        User::create($data);

        return redirect()->route('users.index')->with('success','User added successfully!');
    }

    // Show edit form
    public function edit(User $user) {
        return view('backend.users.edit', compact('user'));
    }

    // Update user
    public function update(Request $request, User $user) {
        $data = $request->validate([
            'name'=>'required|string|max:255',
            'email'=>'required|email|unique:users,email,'.$user->id,
            'password'=>'nullable|string|min:6|confirmed',
            'role'=>'required|string|in:user,admin',
        ]);

        if(!empty($data['password'])){
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        $user->update($data);

        return redirect()->route('users.index')->with('success','User updated successfully!');
    }

    // Delete user
    public function destroy(User $user) {
        $user->delete();
        return redirect()->route('users.index')->with('success','User deleted successfully!');
    }
}
