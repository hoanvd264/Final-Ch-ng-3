@extends('layouts.master')

@section('title', 'Dashboard')
@section('header', 'Dashboard')

@section('content')
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <h5 class="card-title">Tổng số khóa học</h5>
                <h2 class="mb-0">{{ $totalCourses }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-success text-white">
            <div class="card-body">
                <h5 class="card-title">Tổng số học viên</h5>
                <h2 class="mb-0">{{ $totalStudents }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-info text-white">
            <div class="card-body">
                <h5 class="card-title">Tổng doanh thu</h5>
                <h2 class="mb-0">{{ number_format($totalRevenue) }}đ</h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-warning text-white">
            <div class="card-body">
                <h5 class="card-title">Khóa học HOT nhất</h5>
                <h6 class="mb-0">{{ $topCourse->name ?? 'Chưa có' }}</h6>
                <small>{{ $topCourse->students_count ?? 0 }} học viên</small>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5>5 khóa học mới nhất</h5>
            </div>
            <div class="card-body">
                <ul class="list-group">
                    @foreach($latestCourses as $course)
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            {{ $course->name }}
                            <span class="badge bg-primary rounded-pill">{{ $course->lessons_count }} bài học</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5>Doanh thu theo khóa học</h5>
            </div>
            <div class="card-body">
                <ul class="list-group">
                    @foreach($revenueByCourse as $course)
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            {{ $course->name }}
                            <span class="badge bg-success rounded-pill">{{ number_format($course->enrollments_sum_price_at_enrollment) }}đ</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection