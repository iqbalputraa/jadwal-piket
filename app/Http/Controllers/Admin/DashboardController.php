<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\CleaningSchedule;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_classes' => SchoolClass::count(),
            'total_students' => Student::count(),
            'total_schedules' => CleaningSchedule::count(),
            'total_admins' => User::where('role', 'admin')->count(),
        ];

        return view('admin.dashboard', $stats);
    }
}
