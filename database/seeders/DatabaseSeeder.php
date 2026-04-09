<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Lesson;
use App\Models\Student;
use App\Models\Enrollment;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create 15 courses
        Course::factory(15)->create()->each(function ($course) {
            // Create 8-20 lessons per course
            $lessonsCount = rand(8, 20);
            Lesson::factory($lessonsCount)->create([
                'course_id' => $course->id
            ]);
            
            // Reorder lessons
            $order = 1;
            foreach ($course->lessons as $lesson) {
                $lesson->order = $order++;
                $lesson->save();
            }
            
            // Create 5-30 students per course
            $studentsCount = rand(5, 30);
            for ($i = 0; $i < $studentsCount; $i++) {
                $student = Student::factory()->create();
                Enrollment::create([
                    'course_id' => $course->id,
                    'student_id' => $student->id,
                    'price_at_enrollment' => $course->price
                ]);
            }
        });
        
        // Create some additional enrollments (students taking multiple courses)
        $students = Student::all();
        $courses = Course::all();
        
        foreach ($students as $student) {
            $additionalCourses = $courses->random(rand(0, 3));
            foreach ($additionalCourses as $course) {
                if (!Enrollment::where('course_id', $course->id)
                              ->where('student_id', $student->id)
                              ->exists()) {
                    Enrollment::create([
                        'course_id' => $course->id,
                        'student_id' => $student->id,
                        'price_at_enrollment' => $course->price
                    ]);
                }
            }
        }
    }
}