@extends('layouts.master')

@section('title', 'Edit Lesson')
@section('header', 'Chỉnh sửa bài học: ' . $lesson->title)

@section('content')
<div class="row">
    <div class="col-md-8">
        <form action="{{ route('courses.lessons.update', [$course, $lesson]) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="mb-3">
                <label for="title" class="form-label">Tiêu đề *</label>
                <input type="text" class="form-control @error('title') is-invalid @enderror" 
                       id="title" name="title" value="{{ old('title', $lesson->title) }}" required>
                @error('title')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="mb-3">
                <label for="content" class="form-label">Nội dung</label>
                <textarea class="form-control @error('content') is-invalid @enderror" 
                          id="content" name="content" rows="6">{{ old('content', $lesson->content) }}</textarea>
                @error('content')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="mb-3">
                <label for="video_url" class="form-label">Video URL</label>
                <input type="url" class="form-control @error('video_url') is-invalid @enderror" 
                       id="video_url" name="video_url" value="{{ old('video_url', $lesson->video_url) }}">
                @error('video_url')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="mb-3">
                <label for="order" class="form-label">Thứ tự</label>
                <input type="number" class="form-control @error('order') is-invalid @enderror" 
                       id="order" name="order" value="{{ old('order', $lesson->order) }}">
                @error('order')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            
            <button type="submit" class="btn btn-primary">Cập nhật</button>
            <a href="{{ route('courses.lessons.index', $course) }}" class="btn btn-secondary">Hủy</a>
        </form>
        
        <form action="{{ route('courses.lessons.destroy', [$course, $lesson]) }}" method="POST" class="mt-3">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger" onclick="return confirm('Xóa bài học này?')">
                Xóa bài học
            </button>
        </form>
    </div>
</div>
@endsection