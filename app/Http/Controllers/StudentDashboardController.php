<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;

class StudentDashboardController extends Controller
{
    public function index()
    {
        $students = Student::all();
        return view('dashboard', compact('students'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email|unique:students,email',
            'age'   => 'required|integer|min:0',
        ]);

        Student::create($validated);

        return redirect()->route('students.index')->with('message', 'Student added successfully!');
    }

    public function edit($id)
    {
        $student = Student::findOrFail($id);
        $students = Student::all();
        $isEdit = true;

        return view('dashboard', compact('student', 'students', 'isEdit'));
    }

    public function update(Request $request, $id)
    {
        $student = Student::findOrFail($id);

        $validated = $request->validate([
            'name'  => 'required|string|max:255',
            'email' => "required|email|unique:students,email,{$student->id}",
            'age'   => 'required|integer|min:0',
        ]);

        $student->update($validated);

        return redirect()->route('dashboard')->with('message', 'Student updated successfully!');
    }

    public function destroy($id)
    {
        $student = Student::findOrFail($id);
        $student->delete();

        return redirect()->route('dashboard')->with('message', 'Student deleted successfully!');
    }
}
