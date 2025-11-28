<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\CleaningSchedule;
use App\Models\SchoolClass;
use Illuminate\Http\Request;

class CleaningScheduleController extends Controller
{
    public function index()
    {
        $classes = SchoolClass::all();
        return view('schedules.index', compact('classes'));
    }

    public function showClass(SchoolClass $class)
    {
        $schedules = CleaningSchedule::with(['student'])
            ->where('school_class_id', $class->id)
            ->orderBy('day')
            ->get()
            ->groupBy('day');

        return view('schedules.class', compact('class', 'schedules'));
    }
}
