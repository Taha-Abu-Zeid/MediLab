<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Department;
use Illuminate\Http\Request;

class DepartmentController extends Controller
{
    // عرض كل الأقسام
    public function index()
    {
        $departments = Department::all();
        return view('admin.departments.index', compact('departments'));
    }

    // عرض فورم إضافة قسم جديد
    public function create()
    {
        return view('admin.departments.create');
    }

    // حفظ القسم الجديد
    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        Department::create($request->all());

        return redirect()->route('departments.index')
                         ->with('success', 'Department added successfully!');
    }

    // عرض قسم واحد (مش هنحتاجه كتير في لوحة التحكم غالباً)
    public function show(Department $department)
    {
        return view('admin.departments.show', compact('department'));
    }

    // عرض فورم التعديل
    public function edit(Department $department)
    {
        return view('admin.departments.edit', compact('department'));
    }

    // تحديث القسم
    public function update(Request $request, Department $department)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $department->update($request->all());

        return redirect()->route('departments.index')
                         ->with('success', 'Department updated successfully!');
    }

    // حذف القسم
    public function destroy(Department $department)
    {
        $department->delete();

        return redirect()->route('departments.index')
                         ->with('success', 'Department deleted successfully!');
    }
}
