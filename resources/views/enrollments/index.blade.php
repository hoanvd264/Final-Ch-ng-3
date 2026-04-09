@extends('layouts.master')

@section('title', 'Enrollments')
@section('header', isset($course) ? 'Học viên khóa: ' . $course->name : 'Danh sách đăng ký')

@section('content')
@if(isset($course))
    <div class="mb-3">
        <a href="{{ route('courses.enrollments.create', $course) }}" class="btn btn-primary">
            <i class="fas fa-user-plus"></i> Đăng ký học viên mới
        </a>
        <a href="{{ route('courses.show', $course) }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Quay lại
        </a>
    </div>
@else
    <div class="mb-3">
        <a href="{{ route('enrollments.create') }}" class="btn btn-primary">
            <i class="fas fa-user-plus"></i> Đăng ký mới
        </a>
    </div>
@endif

<div class="card">
    <div class="card-body">
        @php
            $enrollmentList = isset($course) ? $enrollments : $enrollments->items();
        @endphp
        
        @if(count($enrollmentList) > 0)
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>#</th>
                        @if(!isset($course))<th>Khóa học</th>@endif
                        <th>Học viên</th>
                        <th>Email</th>
                        <th>Giá khi đăng ký</th>
                        <th>Ngày đăng ký</th>
                        <th>Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($enrollmentList as $index => $enrollment)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        @if(!isset($course))
                        <td>
                            <a href="{{ route('courses.show', $enrollment->course) }}">
                                {{ $enrollment->course->name }}
                            </a>
                        </td>
                        @endif
                        <td>{{ $enrollment->student->name }}</td>
                        <td>{{ $enrollment->student->email }}</td>
                        <td>{{ number_format($enrollment->price_at_enrollment) }}đ</td>
                        <td>{{ $enrollment->created_at->format('d/m/Y H:i') }}</td>
                        <td>
                            @if(isset($course))
                            <form action="{{ route('courses.enrollments.destroy', [$course, $enrollment]) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Hủy đăng ký?')">
                                    <i class="fas fa-trash"></i> Hủy
                                </button>
                            </form>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            
            @if(!isset($course))
            <div class="d-flex justify-content-center">
                {{ $enrollments->links() }}
            </div>
            @endif
        @else
            <p class="text-muted">Chưa có đăng ký nào.</p>
        @endif
    </div>
</div>
@endsection