@extends('layouts.master')

@section('title', $course->name)
@section('header', $course->name)

@section('content')
<div class="row">
    <div class="col-md-4">
        @if($course->image)
            <img src="{{ Storage::url($course->image) }}" class="img-fluid rounded" alt="{{ $course->name }}">
        @endif
        
        <div class="card mt-3">
            <div class="card-body">
                <h5>Thông tin khóa học</h5>
                <p><strong>Giá:</strong> {{ number_format($course->price) }}đ</p>
                <p><strong>Trạng thái:</strong> <x-badge :status="$course->status" /></p>
                <p><strong>Số bài học:</strong> {{ $course->lessons->count() }}</p>
                <p><strong>Số học viên:</strong> {{ $course->students->count() }}</p>
                <p><strong>Doanh thu:</strong> {{ number_format($course->revenue) }}đ</p>
            </div>
        </div>
        
        <div class="mt-3">
            <div class="d-grid gap-2">
                <a href="{{ route('courses.edit', $course) }}" class="btn btn-warning">
                    <i class="fas fa-edit"></i> Sửa khóa học
                </a>
                <a href="{{ route('courses.lessons.create', $course) }}" class="btn btn-success">
                    <i class="fas fa-plus"></i> Thêm bài học
                </a>
                <a href="{{ route('courses.enrollments.create', $course) }}" class="btn btn-info">
                    <i class="fas fa-user-plus"></i> Đăng ký học viên
                </a>
                <form action="{{ route('courses.destroy', $course) }}" method="POST" 
                      onsubmit="return confirm('Xóa khóa học {{ $course->name }}?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger w-100">
                        <i class="fas fa-trash"></i> Xóa khóa học
                    </button>
                </form>
                <a href="{{ route('courses.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Quay lại
                </a>
            </div>
        </div>
    </div>
    
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5>Mô tả khóa học</h5>
            </div>
            <div class="card-body">
                <p>{{ $course->description ?: 'Chưa có mô tả' }}</p>
            </div>
        </div>
        
        <div class="card mt-3">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5>Danh sách bài học</h5>
                <a href="{{ route('courses.lessons.create', $course) }}" class="btn btn-sm btn-success">
                    <i class="fas fa-plus"></i> Thêm bài học
                </a>
            </div>
            <div class="card-body">
                @if($course->lessons->count() > 0)
                    <div class="list-group">
                        @foreach($course->lessons as $index => $lesson)
                            <div class="list-group-item">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6 class="mb-1">Bài {{ $lesson->order }}: {{ $lesson->title }}</h6>
                                        <small class="text-muted">{{ Str::limit($lesson->content, 100) }}</small>
                                        @if($lesson->video_url)
                                            <br><small><i class="fas fa-video"></i> Có video</small>
                                        @endif
                                    </div>
                                    <div>
                                        <a href="{{ route('courses.lessons.edit', [$course, $lesson]) }}" class="btn btn-sm btn-warning">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('courses.lessons.destroy', [$course, $lesson]) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Xóa bài học này?')">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-muted">Chưa có bài học nào</p>
                @endif
            </div>
        </div>
        
        <div class="card mt-3">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5>Danh sách học viên</h5>
                <a href="{{ route('courses.enrollments.create', $course) }}" class="btn btn-sm btn-info">
                    <i class="fas fa-user-plus"></i> Đăng ký học viên
                </a>
            </div>
            <div class="card-body">
                @if($course->enrollments->count() > 0)
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Tên học viên</th>
                                <th>Email</th>
                                <th>Ngày đăng ký</th>
                                <th>Hành động</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($course->enrollments as $index => $enrollment)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $enrollment->student->name }}</td>
                                <td>{{ $enrollment->student->email }}</td>
                                <td>{{ $enrollment->created_at->format('d/m/Y') }}</td>
                                <td>
                                    <form action="{{ route('courses.enrollments.destroy', [$course, $enrollment]) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Hủy đăng ký học viên này?')">
                                            <i class="fas fa-user-minus"></i> Hủy
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <p class="text-muted">Chưa có học viên nào</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection