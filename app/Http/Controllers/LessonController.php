<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Lesson;
use App\Http\Requests\LessonRequest;

class LessonController extends Controller
{
    public function index(Course $course)
    {
        $lessons = $course->lessons()->orderBy('order')->get();
        return view('lessons.index', compact('course', 'lessons'));
    }

    public function create(Course $course)
    {
        return view('lessons.create', compact('course'));
    }

    public function store(LessonRequest $request, Course $course)
    {
        $data = $request->validated();
        $data['course_id'] = $course->id;
        
        if (!isset($data['order'])) {
            $data['order'] = $course->lessons()->max('order') + 1;
        }
        
        Lesson::create($data);
        
        return redirect()->route('courses.lessons.index', $course)
            ->with('success', 'Bài học đã được thêm!');
    }

    public function edit(Course $course, Lesson $lesson)
    {
        return view('lessons.edit', compact('course', 'lesson'));
    }

    public function update(LessonRequest $request, Course $course, Lesson $lesson)
    {
        $lesson->update($request->validated());
        
        return redirect()->route('courses.lessons.index', $course)
            ->with('success', 'Bài học đã được cập nhật!');
    }

    public function destroy(Course $course, Lesson $lesson)
    {
        $lesson->delete();
        
        return redirect()->route('courses.lessons.index', $course)
            ->with('success', 'Bài học đã được xóa!');
    }
}