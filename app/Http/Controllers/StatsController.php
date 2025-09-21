<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Doctor;
use App\Models\Department;
use App\Models\ResearchLab;

class StatsController extends Controller
{
    public function index()
    {
        $stats = [
            'doctors' => Doctor::count(),
            'departments' => Department::count(),
            'labs' => ResearchLab::count(),
            'awards' => 12,
        ];

        return view('home', compact('stats'));
    }
}
