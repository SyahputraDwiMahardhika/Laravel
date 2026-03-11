<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $title = "Data User";
        $users = User::with('role')->get();

        return view('user.index', compact('title', 'users'));
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $title = "Create New User";
        $roles = Role::all();
        return view('user.create', compact('title', 'roles'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'name'     => 'required|string',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:8',
        ]);

        // Simpan data
        User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => bcrypt($request->password),
            'role_id' => $request->role_id
        ]);
        Alert::success('Success', 'User created successfully');
        return redirect()->route('user.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $title = "Edit User";
        $user  = User::find($id);
        $roles = Role::all();

        return view('user.edit', compact('title','user', 'roles'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        // Ambil user
        $user = User::findOrFail($id);

        // Validasi
        $request->validate([
            'role_id'  => 'required|exists:roles,id',
            'name'     => 'required',
            'email'    => 'required|email|unique:users,email,' . $user->id,
            'password' => 'nullable|min:8',
        ]);

        // Update role
        $user->role_id = $request->role_id;

        // Update name & email
        $user->name  = $request->name;
        $user->email = $request->email;

        // Update password hanya jika diisi
        if (!empty($request->password)) {
            $user->password = bcrypt($request->password);
        }

        $user->save();

        Alert::success('success', 'User updated successfully!');
        return redirect()->route('user.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        User::find($id)->delete();
        Alert::success('success', 'User deleted successfully!');
        return redirect()->route('user.index');
    }
}
