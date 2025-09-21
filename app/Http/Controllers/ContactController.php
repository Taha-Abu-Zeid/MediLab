<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Contact; // <--- استخدم اسم الموديل الصح

class ContactController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'client_name' => 'required|string|max:255',
            'email'       => 'required|email|max:255',
            'subject'     => 'required|string|max:255',
            'message'     => 'required|string',
        ]);

        Contact::create($validated); // <--- استخدم الموديل Contact

        return redirect()->back()->with('success', 'Your message has been sent successfully!');
    }
}
