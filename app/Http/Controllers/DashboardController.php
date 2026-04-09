<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Student;
use App\Models\Enrollment;

class DashboardController extends Controller
{
    public function index()
    {
        $totalCourses = Course::count();
        $totalStudents = Student::count();
        $totalRevenue = Enrollment::sum('price_at_enrollment');
        
        $topCourse = Course::withCount('students')
            ->orderBy('students_count', 'desc')
            ->first();
        
        $latestCourses = Course::withCount('lessons')
            ->latest()
            ->take(5)
            ->get();
        
        $revenueByCourse = Course::withSum('enrollments', 'price_at_enrollment')
            ->having('enrollments_sum_price_at_enrollment', '>', 0)
            ->orderBy('enrollments_sum_price_at_enrollment', 'desc')
            ->take(5)
            ->get();
        
        return view('dashboard', compact(
            'totalCourses',
            'totalStudents', 
            'totalRevenue',
            'topCourse',
            'latestCourses',
            'revenueByCourse'
        ));
    }
}