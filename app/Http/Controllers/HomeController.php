<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use App\Models\Department;
use App\Models\ResearchLab;
use App\Models\Faq; 
use App\Models\Testimonial;


class HomeController extends Controller
{
    public function index()
    {
        $stats = [
            'doctors'      => Doctor::count(),
            'departments'  => Department::count(),
            'labs'         => ResearchLab::count(),
            'awards'       => 15
        ];

        
        $faqs = \App\Models\Faq::where('active', true)->get();
        $testimonials = Testimonial::where('active', true)->get();
         $departments = Department::all();

        return view('home', compact('stats', 'faqs' ,'testimonials' ,'departments' ));
    }
}           
