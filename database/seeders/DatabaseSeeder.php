<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\CleaningSchedule;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create an admin user (password: password)
        User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
        ]);

        // Sample classes
        $classA = SchoolClass::create(['name' => '7A', 'grade_level' => '7']);
        $classB = SchoolClass::create(['name' => '8B', 'grade_level' => '8']);
        $classC = SchoolClass::create(['name' => '9C', 'grade_level' => '9']);

        // Sample students
        $students = [];
        $students[] = Student::create(['name' => 'Ali', 'student_number' => 'S001', 'school_class_id' => $classA->id]);
        $students[] = Student::create(['name' => 'Budi', 'student_number' => 'S002', 'school_class_id' => $classA->id]);
        $students[] = Student::create(['name' => 'Cici', 'student_number' => 'S003', 'school_class_id' => $classA->id]);

        $students[] = Student::create(['name' => 'Dina', 'student_number' => 'S004', 'school_class_id' => $classB->id]);
        $students[] = Student::create(['name' => 'Eko', 'student_number' => 'S005', 'school_class_id' => $classB->id]);
        $students[] = Student::create(['name' => 'Fita', 'student_number' => 'S006', 'school_class_id' => $classB->id]);

        $students[] = Student::create(['name' => 'Gilang', 'student_number' => 'S007', 'school_class_id' => $classC->id]);
        $students[] = Student::create(['name' => 'Hani', 'student_number' => 'S008', 'school_class_id' => $classC->id]);
        $students[] = Student::create(['name' => 'Ika', 'student_number' => 'S009', 'school_class_id' => $classC->id]);

        // Sample schedules (assign first three students to different days for class A)
        $days = ['Monday','Tuesday','Wednesday','Thursday','Friday'];

        // Simple distribution: for each class, assign its students to days
        foreach ([$classA, $classB, $classC] as $idx => $cls) {
            $clsStudents = Student::where('school_class_id', $cls->id)->get();
            foreach ($clsStudents as $i => $stu) {
                $day = $days[$i % count($days)];
                CleaningSchedule::create([
                    'school_class_id' => $cls->id,
                    'student_id' => $stu->id,
                    'day' => $day,
                ]);
            }
        }
    }
}
