<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $students = Student::query()
            ->when($search, function ($query, $search) {
                $query->where('name', 'like', "%{$search}%")
                      ->orWhere('city', 'like', "%{$search}%");
            })
            ->orderBy('id', 'desc')
            ->paginate(5);

        return view('students.index', compact('students', 'search'));
    }

    public function create()
    {
        return view('students.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|min:3',
            'email' => 'required|email|unique:students,email',
            'phone' => 'required|digits:10',
            'city' => 'required',
        ]);

        Student::create($validated);

        return redirect()->route('students.index')->with('success', 'Student added successfully.');
    }

    public function edit(Student $student)
    {
        return view('students.edit', compact('student'));
    }

    public function update(Request $request, Student $student)
    {
        $validated = $request->validate([
            'name' => 'required|min:3',
            'email' => 'required|email|unique:students,email,' . $student->id,
            'phone' => 'required|digits:10',
            'city' => 'required',
        ]);

        $student->update($validated);

        return redirect()->route('students.index')->with('success', 'Student updated successfully.');
    }

    public function destroy(Student $student)
    {
        $student->delete();
        return redirect()->route('students.index')->with('success', 'Student deleted.');
    }
}



















// use App\Models\Student;
// use Illuminate\Http\Request;


// class StudentController extends Controller

// public function index(Request $request)
// {
//     $search = $request->input('search');
//     $students = Student::query()
//         ->when($search, function ($query, $search) {
//             $query->where('name', 'like', "%$search%")
//                   ->orWhere('city', 'like', "%$search%");
//         })
//         ->latest()
//         ->paginate(10);

//     return view('students.index', compact('students', 'search'));
// }

// public function create()
// {
//     return view('students.create');
// }

// public function store(Request $request)
// {
//     $validated = $request->validate([
//         'name' => 'required|string|min:3',
//         'email' => 'required|email|unique:students,email',
//         'phone' => 'required|digits:10',
//         'city' => 'required|string',
//     ]);

//     Student::create($validated);

//     return redirect()->route('students.index')->with('success', 'Student created successfully!');
// }

// public function edit(Student $student)
// {
//     return view('students.edit', compact('student'));
// }

// public function update(Request $request, Student $student)
// {
//     $validated = $request->validate([
//         'name' => 'required|string|min:3',
//         'email' => 'required|email|unique:students,email,' . $student->id,
//         'phone' => 'required|digits:10',
//         'city' => 'required|string',
//     ]);

//     $student->update($validated);

//     return redirect()->route('students.index')->with('success', 'Student updated successfully!');
// }

// public function destroy(Student $student)
// {
//     $student->delete();
//     return redirect()->route('students.index')->with('success', 'Student deleted successfully!');
// }