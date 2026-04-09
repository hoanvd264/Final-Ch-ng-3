@extends('layouts.master')

@section('title', 'Add Lesson')
@section('header', 'Thêm bài học mới cho: ' . $course->name)

@section('content')
<div class="row">
    <div class="col-md-8">
        <form action="{{ route('courses.lessons.store', $course) }}" method="POST">
            @csrf
            
            <div class="mb-3">
                <label for="title" class="form-label">Tiêu đề *</label>
                <input type="text" class="form-control @error('title') is-invalid @enderror" 
                       id="title" name="title" value="{{ old('title') }}" required>
                @error('title')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="mb-3">
                <label for="content" class="form-label">Nội dung</label>
                <textarea class="form-control @error('content') is-invalid @enderror" 
                          id="content" name="content" rows="6">{{ old('content') }}</textarea>
                @error('content')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="mb-3">
                <label for="video_url" class="form-label">Video URL (YouTube, Vimeo...)</label>
                <input type="url" class="form-control @error('video_url') is-invalid @enderror" 
                       id="video_url" name="video_url" value="{{ old('video_url') }}" placeholder="https://...">
                @error('video_url')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="mb-3">
                <label for="order" class="form-label">Thứ tự</label>
                <input type="number" class="form-control @error('order') is-invalid @enderror" 
                       id="order" name="order" value="{{ old('order', $course->lessons->max('order') + 1) }}">
                <small class="text-muted">Để trống sẽ tự động thêm vào cuối</small>
                @error('order')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            
            <button type="submit" class="btn btn-primary">Thêm bài học</button>
            <a href="{{ route('courses.lessons.index', $course) }}" class="btn btn-secondary">Hủy</a>
        </form>
    </div>
</div>
@endsection