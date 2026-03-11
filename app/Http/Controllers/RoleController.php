<?php

namespace App\Http\Controllers;

use App\Models\Role;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;
class RoleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $title = "Data Role";
        $roles = Role::get();

        return view('role.index', compact('title', 'roles'));
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $title = "Create New Role";
         return view('role.create', compact('title'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'name'     => 'required|string|unique:roles,name',
            
        ]);

        // Simpan data
        Role::create([
            'name'     => $request->name,
            
        ]);
        Alert::success('Success', 'Role created successfully');
        return redirect()->route('role.index');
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
        $title = "Edit Role";
        $role  = Role::find($id);

        return view('role.edit', compact('title', 'role'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        // Ambil role
        $role = Role::find($id);

        // Validasi
        $request->validate([
            'name'  => 'required',
            
        ]);

        // Update data
        $role->name  = $request->name;
    

        $role->save();
        Alert::success('success', 'Role updated successfully!');
        return redirect()->route('role.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Role::find($id)->delete();
         Alert::success('success', 'Role deleted successfully!');
        return redirect()->route('role.index');
    }
}
