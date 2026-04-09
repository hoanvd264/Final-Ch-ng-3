@extends('layouts.master')

@section('title', 'Create Enrollment')
@section('header', isset($course) ? 'Đăng ký học viên cho: ' . $course->name : 'Đăng ký khóa học mới')

@section('content')
<div class="row">
    <div class="col-md-6">
        <form action="{{ route('enrollments.store') }}" method="POST">
            @csrf
            
            <div class="mb-3">
                <label for="course_id" class="form-label">Chọn khóa học *</label>
                <select class="form-select @error('course_id') is-invalid @enderror" 
                        id="course_id" name="course_id" required>
                    <option value="">-- Chọn khóa học --</option>
                    @foreach($courses as $c)
                        <option value="{{ $c->id }}" 
                            {{ (old('course_id') == $c->id || (isset($course) && $course->id == $c->id)) ? 'selected' : '' }}>
                            {{ $c->name }} - {{ number_format($c->price) }}đ
                        </option>
                    @endforeach
                </select>
                @error('course_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="mb-3">
                <label for="student_name" class="form-label">Tên học viên *</label>
                <input type="text" class="form-control @error('student_name') is-invalid @enderror" 
                       id="student_name" name="student_name" value="{{ old('student_name') }}" required>
                @error('student_name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="mb-3">
                <label for="student_email" class="form-label">Email *</label>
                <input type="email" class="form-control @error('student_email') is-invalid @enderror" 
                       id="student_email" name="student_email" value="{{ old('student_email') }}" required>
                <small class="text-muted">Email sẽ dùng để đăng nhập (nếu có)</small>
                @error('student_email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            
            <button type="submit" class="btn btn-primary">Đăng ký</button>
            <a href="{{ isset($course) ? route('courses.enrollments.index', $course) : route('enrollments.index') }}" class="btn btn-secondary">Hủy</a>
        </form>
    </div>
</div>
@endsection