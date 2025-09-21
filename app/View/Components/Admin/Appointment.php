<?php

namespace App\View\Components\Admin;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;
use App\Models\Department;
use App\Models\Doctor;

class Appointment extends Component
{

    public $departments;
    public $doctors;
    /**
     * Create a new component instance.
     */
    public function __construct()
    {
        $this->departments = Department::all();
        $this->doctors = Doctor::all();
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render() 
    {
        return view('components.admin.appointment');
    }
}
