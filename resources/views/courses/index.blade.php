@extends('layouts.master')

@section('title', 'Courses Management')
@section('header', 'Danh sách khóa học')

@section('content')
<div class="row mb-3">
    <div class="col-md-6">
        <a href="{{ route('courses.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Thêm khóa học mới
        </a>
        
        @if(request('trashed'))
            <a href="{{ route('courses.index') }}" class="btn btn-secondary">
                <i class="fas fa-list"></i> Danh sách khóa học
            </a>
        @else
            <a href="{{ route('courses.index', ['trashed' => 'true']) }}" class="btn btn-warning">
                <i class="fas fa-trash-restore"></i> Thùng rác 
                ({{ App\Models\Course::onlyTrashed()->count() }})
            </a>
        @endif
    </div>
    <div class="col-md-6">
        <form method="GET" class="row g-2">
            <div class="col-md-5">
                <input type="text" name="search" class="form-control" placeholder="Tìm kiếm..." value="{{ request('search') }}">
            </div>
            <div class="col-md-4">
                <select name="status" class="form-select">
                    <option value="">Tất cả trạng thái</option>
                    <option value="published" {{ request('status') == 'published' ? 'selected' : '' }}>Published</option>
                    <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>Draft</option>
                </select>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-secondary w-100">Lọc</button>
            </div>
        </form>
    </div>
</div>

<div class="row">
    @foreach($courses as $course)
        <div class="col-md-4 mb-4">
            <div class="card h-100">
                @if($course->image)
                    <img src="{{ Storage::url($course->image) }}" class="card-img-top" alt="{{ $course->name }}" style="height: 200px; object-fit: cover;">
                @else
                    <div class="card-img-top bg-secondary d-flex align-items-center justify-content-center" style="height: 200px;">
                        <i class="fas fa-image fa-3x text-white"></i>
                    </div>
                @endif
                <div class="card-body">
                    <h5 class="card-title">{{ $course->name }}</h5>
                    <p class="card-text text-muted">{{ Str::limit($course->description, 100) }}</p>
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="h5 text-primary">{{ number_format($course->price) }}đ</span>
                        <x-badge :status="$course->status" />
                    </div>
                    <div class="mt-2">
                        <small class="text-muted">
                            <i class="fas fa-book"></i> {{ $course->lessons->count() }} bài học
                        </small>
                    </div>
                </div>
                <div class="card-footer bg-white">
                    @if($course->trashed())
                        <div class="d-flex gap-1">
                            <form action="{{ route('courses.restore', $course->id) }}" method="POST" class="flex-fill">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-sm btn-success w-100">
                                    <i class="fas fa-trash-restore"></i> Khôi phục
                                </button>
                            </form>
                            <form action="{{ route('courses.force-delete', $course->id) }}" method="POST" class="flex-fill" 
                                  onsubmit="return confirm('Xóa vĩnh viễn khóa học này? Không thể khôi phục!')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger w-100">
                                    <i class="fas fa-trash"></i> Xóa vĩnh viễn
                                </button>
                            </form>
                        </div>
                    @else
                        <div class="d-flex gap-1">
                            <a href="{{ route('courses.show', $course) }}" class="btn btn-sm btn-outline-primary flex-fill">
                                <i class="fas fa-eye"></i> Xem
                            </a>
                            <a href="{{ route('courses.edit', $course) }}" class="btn btn-sm btn-outline-warning flex-fill">
                                <i class="fas fa-edit"></i> Sửa
                            </a>
                            <form action="{{ route('courses.destroy', $course) }}" method="POST" class="flex-fill" 
                                  onsubmit="return confirm('Xóa khóa học {{ $course->name }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger w-100">
                                    <i class="fas fa-trash"></i> Xóa
                                </button>
                            </form>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    @endforeach
</div>

<div class="d-flex justify-content-center">
    {{ $courses->links() }}
</div>
@endsection