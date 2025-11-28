<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\SchoolClass;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index()
    {
        $students = Student::with('schoolClass')->get();
        return view('admin.students.index', compact('students'));
    }

    public function create()
    {
        $classes = SchoolClass::all();
        return view('admin.students.create', compact('classes'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'student_number' => 'required|string|max:255|unique:students',
            'school_class_id' => 'required|exists:school_classes,id',
        ]);

        Student::create($validated);

        // If creating from class page, redirect back there
        if ($request->has('school_class_id')) {
            return redirect()->route('admin.classes.show', $validated['school_class_id'])
                ->with('success', 'Siswa berhasil ditambahkan ke kelas.');
        }

        return redirect()->route('admin.students.index')
            ->with('success', 'Siswa berhasil ditambahkan.');
    }

    public function edit(Student $student)
    {
        $classes = SchoolClass::all();
        return view('admin.students.edit', compact('student', 'classes'));
    }

    public function update(Request $request, Student $student)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'student_number' => 'required|string|max:255|unique:students,student_number,' . $student->id,
            'school_class_id' => 'required|exists:school_classes,id',
        ]);

        $student->update($validated);

        // If editing from class page, redirect back there
        if ($request->has('redirect_class_id')) {
            return redirect()->route('admin.classes.show', $request->input('redirect_class_id'))
                ->with('success', 'Data siswa berhasil diperbarui.');
        }

        return redirect()->route('admin.students.index')
            ->with('success', 'Data siswa berhasil diperbarui.');
    }

    public function destroy(Student $student)
    {
        $classId = $student->school_class_id;
        $student->delete();

        // If deleting from class page, redirect back there
        if (request()->has('redirect_class_id')) {
            return redirect()->route('admin.classes.show', request('redirect_class_id'))
                ->with('success', 'Siswa berhasil dihapus dari kelas.');
        }

        return redirect()->route('admin.students.index')
            ->with('success', 'Siswa berhasil dihapus.');
    }
}
