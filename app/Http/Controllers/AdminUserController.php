<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminUserController extends Controller
{
    // Admin list
    public function index()
    {
        $admins = User::where('role', 'admin')->get();
        return view('super.admin_management', compact('admins'));
    }
    public function addForm()
    {
       
        return view('admin.users.index');
    }

    // Store Admin
    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required',
            'email'    => 'required|email|unique:users',
            'password' => 'required|min:6'
        ]);

        User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => 'admin',
            'status'   => 'active'
        ]);

        return redirect()->back()->with('success', 'Admin added successfully');
    }

    // Edit view
    public function edit($id)
    {
        $admin = User::findOrFail($id);
        return view('admin.users.edit', compact('admin'));
    }

    // Update admin
    public function update(Request $request, $id)
    {
        $admin = User::findOrFail($id);

        $request->validate([
            'name'  => 'required',
            'email' => 'required|email|unique:users,email,' . $admin->id,
        ]);

        $admin->update([
            'name'  => $request->name,
            'email' => $request->email,
        ]);

        return redirect()->route('admin.users.index')->with('success', 'Admin updated');
    }

    // Block / Unblock
    public function changeStatus($id)
    {
        $admin = User::findOrFail($id);

        $admin->status = $admin->status === 'active' ? 'blocked' : 'active';
        $admin->save();

        return redirect()->back()->with('success', 'Status updated');
    }
}
