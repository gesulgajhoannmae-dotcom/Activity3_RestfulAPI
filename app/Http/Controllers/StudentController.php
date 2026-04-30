<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    // GET /api/students — Retrieve all students
    public function index()
    {
        $students = Student::all();
        return response()->json($students, 200);
    }

    // POST /api/students — Create a new student
    public function store(Request $request)
    {
        $request->validate([
            'name'   => 'required|string|max:255',
            'email'  => 'required|email|unique:students',
            'course' => 'required|string|max:255',
        ]);

        $student = Student::create($request->all());

        return response()->json([
            'message' => 'Student created successfully.',
            'data'    => $student
        ], 201);
    }

    // GET /api/students/{id} — Retrieve a specific student
    public function show(Student $student)
    {
        return response()->json($student, 200);
    }

    // PUT /api/students/{id} — Update a student
    public function update(Request $request, Student $student)
    {
        $request->validate([
            'name'   => 'sometimes|string|max:255',
            'email'  => 'sometimes|email|unique:students,email,' . $student->id,
            'course' => 'sometimes|string|max:255',
        ]);

        $student->update($request->all());

        return response()->json([
            'message' => 'Student updated successfully.',
            'data'    => $student
        ], 200);
    }

    // DELETE /api/students/{id} — Delete a student
    public function destroy(Student $student)
    {
        $student->delete();

        return response()->json([
            'message' => 'Student deleted successfully.'
        ], 200);
    }
}