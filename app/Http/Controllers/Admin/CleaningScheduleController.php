<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CleaningSchedule;
use App\Models\SchoolClass;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CleaningScheduleController extends Controller
{
    public function index()
    {
        $schedules = CleaningSchedule::with(['schoolClass', 'student'])->get();
        return view('admin.schedules.index', compact('schedules'));
    }

    public function create()
    {
        $classes = SchoolClass::all();
        $days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];

        // If a class is preselected (from class page), only show students from that class
        $classId = request('school_class_id');
        if ($classId) {
            $students = Student::where('school_class_id', $classId)->get();
        } else {
            $students = Student::all();
        }

        return view('admin.schedules.create', compact('classes', 'students', 'days'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'school_class_id' => ['required', 'exists:school_classes,id'],
            'student_id' => [
                'required',
                'integer',
                // ensure the selected student belongs to the selected class
                Rule::exists('students', 'id')->where(function ($query) use ($request) {
                    return $query->where('school_class_id', $request->input('school_class_id'));
                }),
            ],
            'day' => 'required|in:Monday,Tuesday,Wednesday,Thursday,Friday,Saturday',
        ]);

        CleaningSchedule::create($validated);

        return redirect()->route('admin.schedules.index')
            ->with('success', 'Cleaning schedule created successfully.');
    }

    public function edit(CleaningSchedule $schedule)
    {
        $classes = SchoolClass::all();
        $students = Student::all();
        $days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];

        return view('admin.schedules.edit', compact('schedule', 'classes', 'students', 'days'));
    }

    public function update(Request $request, CleaningSchedule $schedule)
    {
        $validated = $request->validate([
            'school_class_id' => 'required|exists:school_classes,id',
            'student_id' => 'required|exists:students,id',
            'day' => 'required|in:Monday,Tuesday,Wednesday,Thursday,Friday,Saturday',
        ]);

        $schedule->update($validated);

        return redirect()->route('admin.schedules.index')
            ->with('success', 'Cleaning schedule updated successfully.');
    }

    public function destroy(CleaningSchedule $schedule)
    {
        $schedule->delete();

        return redirect()->route('admin.schedules.index')
            ->with('success', 'Cleaning schedule deleted successfully.');
    }
}
