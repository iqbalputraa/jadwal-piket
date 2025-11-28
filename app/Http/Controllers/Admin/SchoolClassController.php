<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SchoolClass;
use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\CleaningSchedule;

class SchoolClassController extends Controller
{
    public function index()
    {
        $classes = SchoolClass::all();
        return view('admin.classes.index', compact('classes'));
    }

    public function create()
    {
        return view('admin.classes.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'grade_level' => 'required|string|max:255',
        ]);

        SchoolClass::create($validated);

        return redirect()->route('admin.classes.index')
            ->with('success', 'Class created successfully.');
    }

    public function edit(SchoolClass $class)
    {
        return view('admin.classes.edit', compact('class'));
    }

    public function update(Request $request, SchoolClass $class)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'grade_level' => 'required|string|max:255',
        ]);

        $class->update($validated);

        return redirect()->route('admin.classes.index')
            ->with('success', 'Class updated successfully.');
    }

    public function destroy(SchoolClass $class)
    {
        $class->delete();

        return redirect()->route('admin.classes.index')
            ->with('success', 'Class deleted successfully.');
    }

    /**
     * Show class detail page where admin can add students and assign schedules per class.
     */
    public function show(SchoolClass $class)
    {
        $students = $class->students()->get();
        $days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'];
        // current schedules grouped by day (with student relation) for display
        $current = CleaningSchedule::with('student')
            ->where('school_class_id', $class->id)
            ->get()
            ->groupBy('day');

        // scheduled ids per day for checkbox checked state
        $scheduled = [];
        foreach ($days as $day) {
            $scheduled[$day] = isset($current[$day]) ? $current[$day]->pluck('student_id')->toArray() : [];
        }

        return view('admin.classes.show', compact('class', 'students', 'days', 'current', 'scheduled'));
    }

    /**
     * Assign schedules for students in a class. Accepts an assignments array like:
     * assignments[Monday] => [1,2], assignments[Tuesday] => [3]
     */
    public function assignSchedules(Request $request, SchoolClass $class)
    {
        $data = $request->validate([
            'assignments' => 'array',
            'assignments.*' => 'array',
            'assignments.*.*' => 'integer',
        ]);

        $daysAllowed = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'];
        // Only sync the day(s) that were actually submitted by the form
        $submittedAssignments = $data['assignments'] ?? [];

        // If assignments empty but form included a specific _day, use that day only
        if (empty($submittedAssignments) && $request->filled('_day')) {
            $day = $request->input('_day');
            if (in_array($day, $daysAllowed)) {
                $submittedAssignments = [ $day => $request->input('assignments.' . $day, []) ];
            }
        }

        foreach ($submittedAssignments as $day => $studentIds) {
            if (!in_array($day, $daysAllowed)) {
                continue;
            }

            $submitted = array_map('intval', (array) $studentIds);

            // ensure submitted IDs actually belong to this class
            $validSubmitted = Student::whereIn('id', $submitted)
                ->where('school_class_id', $class->id)
                ->pluck('id')
                ->toArray();

            // existing scheduled student ids for this class/day
            $existing = CleaningSchedule::where('school_class_id', $class->id)
                ->where('day', $day)
                ->pluck('student_id')
                ->toArray();

            // to create: in validSubmitted but not in existing
            $toCreate = array_diff($validSubmitted, $existing);
            // to delete: in existing but not in validSubmitted
            $toDelete = array_diff($existing, $validSubmitted);

            // create new schedules
            foreach ($toCreate as $studentId) {
                CleaningSchedule::create([
                    'school_class_id' => $class->id,
                    'student_id' => $studentId,
                    'day' => $day,
                ]);
            }

            // delete removed schedules
            if (!empty($toDelete)) {
                CleaningSchedule::where('school_class_id', $class->id)
                    ->where('day', $day)
                    ->whereIn('student_id', $toDelete)
                    ->delete();
            }
        }

        return redirect()->route('admin.classes.show', $class)->with('success', 'Schedules synchronized.');
    }
}
