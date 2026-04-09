@extends('layouts.master')

@section('title', 'Edit Course')
@section('header', 'Chỉnh sửa khóa học')

@section('content')
<div class="row">
    <div class="col-md-8">
        <form action="{{ route('courses.update', $course) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <div class="mb-3">
                <label for="name" class="form-label">Tên khóa học *</label>
                <input type="text" class="form-control @error('name') is-invalid @enderror" 
                       id="name" name="name" value="{{ old('name', $course->name) }}" required>
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="mb-3">
                <label for="price" class="form-label">Giá *</label>
                <input type="number" step="0.01" class="form-control @error('price') is-invalid @enderror" 
                       id="price" name="price" value="{{ old('price', $course->price) }}" required>
                @error('price')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="mb-3">
                <label for="description" class="form-label">Mô tả</label>
                <textarea class="form-control" id="description" name="description" rows="4">{{ old('description', $course->description) }}</textarea>
            </div>
            
            <div class="mb-3">
                <label for="image" class="form-label">Ảnh khóa học</label>
                @if($course->image)
                    <div class="mb-2">
                        <img src="{{ Storage::url($course->image) }}" alt="Current image" style="height: 100px;">
                    </div>
                @endif
                <input type="file" class="form-control @error('image') is-invalid @enderror" 
                       id="image" name="image" accept="image/*">
                @error('image')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="mb-3">
                <label for="status" class="form-label">Trạng thái *</label>
                <select class="form-select @error('status') is-invalid @enderror" id="status" name="status" required>
                    <option value="draft" {{ old('status', $course->status) == 'draft' ? 'selected' : '' }}>Draft</option>
                    <option value="published" {{ old('status', $course->status) == 'published' ? 'selected' : '' }}>Published</option>
                </select>
                @error('status')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            
            <button type="submit" class="btn btn-primary">Cập nhật</button>
            <a href="{{ route('courses.index') }}" class="btn btn-secondary">Hủy</a>
        </form>
        
        <!-- Delete Form -->
        <form action="{{ route('courses.destroy', $course) }}" method="POST" class="mt-3" onsubmit="return confirm('Bạn có chắc muốn xóa khóa học này?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger">Xóa khóa học</button>
        </form>
    </div>
</div>
@endsection