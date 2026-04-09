<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Student;
use App\Models\Enrollment;
use App\Http\Requests\EnrollmentRequest;

class EnrollmentController extends Controller
{
    public function index(Course $course = null)
    {
        if ($course) {
            $enrollments = $course->enrollments()->with('student')->get();
            return view('enrollments.index', compact('course', 'enrollments'));
        }
        
        $enrollments = Enrollment::with(['course', 'student'])->paginate(20);
        return view('enrollments.index', compact('enrollments'));
    }

    public function create(Course $course = null)
    {
        $courses = Course::published()->get();
        return view('enrollments.create', compact('courses', 'course'));
    }

    public function store(EnrollmentRequest $request)
    {
        // Create or get student
        $student = Student::firstOrCreate(
            ['email' => $request->student_email],
            ['name' => $request->student_name]
        );
        
        // Get course with price
        $course = Course::findOrFail($request->course_id);
        
        // Check if already enrolled
        if (Enrollment::where('course_id', $course->id)
                     ->where('student_id', $student->id)
                     ->exists()) {
            return redirect()->back()
                ->with('error', 'Học viên đã đăng ký khóa học này rồi!');
        }
        
        // Create enrollment
        Enrollment::create([
            'course_id' => $course->id,
            'student_id' => $student->id,
            'price_at_enrollment' => $course->price
        ]);
        
        return redirect()->route('courses.enrollments.index', $course)
            ->with('success', 'Đăng ký khóa học thành công!');
    }

    public function destroy(Enrollment $enrollment)
    {
        $course = $enrollment->course;
        $enrollment->delete();
        
        return redirect()->route('courses.enrollments.index', $course)
            ->with('success', 'Hủy đăng ký thành công!');
    }
}