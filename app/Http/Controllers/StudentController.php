<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Http\Requests\StoreStudentRequest;

class StudentController extends Controller
{
    // 👇 YAHAN likhna hai (inside class)

    public function create()
    {
        return view('students.create');
    }

    public function store(StoreStudentRequest $request)
    {
        Student::create($request->all());

        return back()->with('success', 'Student Registered Successfully');
    }
}
