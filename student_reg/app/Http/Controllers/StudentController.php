<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;

class StudentController extends Controller
{
    public function studentForm() {
        $students = Student::all(); //send registered student data from view
        return view('student-reg', compact('students')); 

    }

    public function addStudent(Request $request) {
        //dum and die
        //dd($request->all());
        Student::create($request->all());
        return redirect()->route('register')->with('meassage','Student create Successfully!..');
    }
}
