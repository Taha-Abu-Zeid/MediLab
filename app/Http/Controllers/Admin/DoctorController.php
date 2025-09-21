<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Doctor;
use App\Models\Department;
use Illuminate\Http\Request;

class DoctorController extends Controller
{
    public function index()
    {
        $doctors = Doctor::with('department')->get();
        return view('admin.doctors.index', compact('doctors'));
    }

    public function create()
    {
        $departments = Department::all();
        return view('admin.doctors.create', compact('departments'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'          => 'required|string|max:255',
            'specialization'=> 'required|string|max:255',
            'description'   => 'nullable|string',
            'degree'        => 'required|string|max:50',
            'contact'       => 'required|string|max:20',
            'image'         => 'required|image|mimes:jpg,jpeg,png|max:2048',
            'department_id' => 'required|exists:departments,id',
        ]);

        $imageName = time() . '.' . $request->image->extension();
        $request->image->move(public_path('uploads/doctors'), $imageName);

        Doctor::create([
            'name'          => $request->name,
            'specialization'=> $request->specialization,
            'description'   => $request->description,
            'degree'        => $request->degree,
            'contact'       => $request->contact,
            'image'         => $imageName,
            'department_id' => $request->department_id,
        ]);

        return redirect()->route('doctors.index')->with('success', 'Doctor created successfully.');
    }

    public function edit(Doctor $doctor)
    {
        $departments = Department::all();
        return view('admin.doctors.edit', compact('doctor', 'departments'));
    }

    public function update(Request $request, Doctor $doctor)
    {
        $request->validate([
            'name'          => 'required|string|max:255',
            'specialization'=> 'required|string|max:255',
            'description'   => 'nullable|string',
            'degree'        => 'required|string|max:50',
            'contact'       => 'required|string|max:20',
            'image'         => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'department_id' => 'required|exists:departments,id',
        ]);

        $imageName = $doctor->image;
        if ($request->hasFile('image')) {
            $imageName = time() . '.' . $request->image->extension();
            $request->image->move(public_path('uploads/doctors'), $imageName);
        }

        $doctor->update([
            'name'          => $request->name,
            'specialization'=> $request->specialization,
            'description'   => $request->description,
            'degree'        => $request->degree,
            'contact'       => $request->contact,
            'image'         => $imageName,
            'department_id' => $request->department_id,
        ]);

        return redirect()->route('doctors.index')->with('success', 'Doctor updated successfully.');
    }

    public function destroy(Doctor $doctor)
    {
        if ($doctor->image && file_exists(public_path('uploads/doctors/' . $doctor->image))) {
            unlink(public_path('uploads/doctors/' . $doctor->image));
        }

        $doctor->delete();
        return redirect()->route('doctors.index')->with('success', 'Doctor deleted successfully.');
    }
}
