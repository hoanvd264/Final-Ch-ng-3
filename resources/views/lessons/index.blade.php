@extends('layouts.master')

@section('title', 'Lessons of ' . $course->name)
@section('header', 'Bài học: ' . $course->name)

@section('content')
<div class="mb-3">
    <a href="{{ route('courses.lessons.create', $course) }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Thêm bài học mới
    </a>
    <a href="{{ route('courses.show', $course) }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Quay lại
    </a>
</div>

<div class="card">
    <div class="card-body">
        @if($lessons->count() > 0)
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Thứ tự</th>
                        <th>Tiêu đề</th>
                        <th>Nội dung</th>
                        <th>Video</th>
                        <th>Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($lessons as $lesson)
                    <tr>
                        <td>{{ $lesson->order }}</td>
                        <td><strong>{{ $lesson->title }}</strong></td>
                        <td>{{ Str::limit($lesson->content, 50) }}</td>
                        <td>
                            @if($lesson->video_url)
                                <a href="{{ $lesson->video_url }}" target="_blank" class="btn btn-sm btn-info">
                                    <i class="fas fa-play"></i> Xem
                                </a>
                            @else
                                <span class="text-muted">Không có</span>
                            @endif
                        </td>
                        <td>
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
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <p class="text-muted">Chưa có bài học nào trong khóa học này.</p>
        @endif
    </div>
</div>
@endsection