<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Department;
use App\Models\Doctor;
use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    // Store appointment
     public function store(Request $request)
    {
        $validated = $request->validate([
            'patient_name'  => 'required|string|max:255',
            'email'         => 'required|email|max:255',
            'phone'         => 'required|string|max:20',
            'date'          => 'required|date',
            'department_id' => 'required|integer',
            'doctor_id'     => 'required|integer',
            'description'   => 'nullable|string',
        ]);

        Appointment::create($validated);

        return redirect()->back()->with('success', 'Your appointment has been booked successfully!');
    }

    // Get doctors by department (AJAX)
    public function getDoctors($department_id)
    {
        $doctors = Doctor::where('department_id', $department_id)->get();
        return response()->json($doctors);
    }
}
