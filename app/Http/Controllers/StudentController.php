<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;

class StudentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $title = "Data Student";
        $students = Student::get();

        return view('student.index', compact('title', 'students'));
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $title = "Create New Student";
        return view('student.create', compact('title'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'name'     => 'required|string',
            'email'    => 'required|string|unique:students,email',
            'gender'   => 'nullable',
            'phone'    => 'nullable',
            'address'  => 'nullable',
            'image'    => 'nullable|image|mimes:jpg,png,jpeg|max:2048',
        ]);

        $imageName = null;

        if ($request->hasFile('image')) {
            $imageName = time() . '.' . $request->image->extension();
            $request->image->move(public_path('uploads/students/'), $imageName);
        }

        // Simpan data
        Student::create([
            'name'     => $request->name,
            'email'     => $request->email,
            'phone'     => $request->phone,
            'gender'     => $request->gender,
            'address'     => $request->address,
            'image'     => $imageName,

        ]);
        Alert::success('Success', 'Student created successfully');
        return redirect()->route('student.index');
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
        $title = "Edit Student";
        $student  = Student::find($id);

        return view('student.edit', compact('title', 'student'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        // Ambil Student
        $student = Student::find($id);

        // Validasi
        $request->validate([
            'name'     => 'required|string',
            'email'    => 'required|string|unique:students,email,' . $id,
            'gender'   => 'nullable',
            'phone'    => 'nullable',
            'address'  => 'nullable',
            'image'    => 'nullable|image|mimes:jpg,png,jpeg|max:2048',
        ]);

        $imageName = $student->image;

        if ($request->hasFile('image')) {
            if ($student->image && file_exists(public_path('uploads/students/' . $student->image))) {
                unlink(public_path('uploads/students/' . $student->image));
            }

            $imageName = time() . '.' . $request->image->extension();
            $request->image->move(public_path('uploads/students/'), $imageName);
        }

        // Update data
        // Update data
        $student->name = $request->name;
        $student->email = $request->email;
        $student->phone = $request->phone;
        $student->gender = $request->gender;
        $student->address = $request->address;
        $student->image = $imageName;

        // Save perubahan
        $student->save();
        Alert::success('success', 'Student updated successfully!');
        return redirect()->route('student.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $student = Student::find($id);
        $student->delete();
        unlink(public_path('uploads/students/'. $student->image));
        Alert::success('success', 'Student deleted successfully!');
        return redirect()->route('student.index');
    }
}