<?php

namespace App\View\Components;

use Closure;
use App\Models\Department;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Appointment extends Component
{
     public $departments;

    public function __construct()
    {
        // نجيب كل الأقسام للفورم
        $this->departments = Department::all();
    }

    public function render()
    {
        // نوجهه للملف الجديد
        return view('components.appointment');
    }
}
