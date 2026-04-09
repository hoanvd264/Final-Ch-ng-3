<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Http\Requests\CourseRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class CourseController extends Controller
{
    public function index(Request $request)
    {
        $query = Course::with(['lessons', 'enrollments']);
        
        // Nếu xem thùng rác
        if ($request->trashed) {
            $query->onlyTrashed();
        }

        // Search & Filter
        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('price_min')) {
            $query->where('price', '>=', $request->price_min);
        }

        if ($request->filled('price_max')) {
            $query->where('price', '<=', $request->price_max);
        }

        // Sorting
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        
        if ($sortBy === 'student_count') {
            $query->withCount('students')->orderBy('students_count', $sortOrder);
        } elseif ($sortBy === 'price') {
            $query->orderBy('price', $sortOrder);
        } else {
            $query->orderBy($sortBy, $sortOrder);
        }

        $courses = $query->paginate(10)->withQueryString();

        return view('courses.index', compact('courses'));
    }

    public function create()
    {
        return view('courses.create');
    }

    public function store(CourseRequest $request)
    {
        $data = $request->validated();
        
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('courses', 'public');
        }
        
        $data['slug'] = Str::slug($data['name']);
        
        Course::create($data);
        
        return redirect()->route('courses.index')
            ->with('success', 'Khóa học đã được tạo thành công!');
    }

    public function show(Course $course)
    {
        $course->load([
            'lessons' => function($q) {
                $q->orderBy('order');
            }, 
            'enrollments.student'
        ]);
        
        return view('courses.show', compact('course'));
    }

    public function edit(Course $course)
    {
        return view('courses.edit', compact('course'));
    }

    public function update(CourseRequest $request, Course $course)
    {
        $data = $request->validated();
        
        if ($request->hasFile('image')) {
            if ($course->image) {
                Storage::disk('public')->delete($course->image);
            }
            $data['image'] = $request->file('image')->store('courses', 'public');
        }
        
        $data['slug'] = Str::slug($data['name']);
        $course->update($data);
        
        return redirect()->route('courses.index')
            ->with('success', 'Khóa học đã được cập nhật!');
    }

    public function destroy(Course $course)
    {
        $course->delete();
        
        return redirect()->route('courses.index')
            ->with('success', 'Khóa học đã được chuyển vào thùng rác!');
    }

    public function restore($id)
    {
        $course = Course::withTrashed()->findOrFail($id);
        $course->restore();
        
        return redirect()->route('courses.index')
            ->with('success', 'Khóa học "' . $course->name . '" đã được khôi phục!');
    }

    public function forceDelete($id)
    {
        $course = Course::withTrashed()->findOrFail($id);
        
        if ($course->image) {
            Storage::disk('public')->delete($course->image);
        }
        
        $course->forceDelete();
        
        return redirect()->route('courses.index')
            ->with('success', 'Khóa học đã bị xóa vĩnh viễn!');
    }
}