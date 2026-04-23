<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Progress;
use Illuminate\Support\Facades\Auth;

class CourseController extends Controller
{
    public function index()
    {
        $courses = Course::all();
        return view('courses.index', compact('courses'));
    }

    public function show(Course $course)
    {
        $progress = Progress::where('user_id', Auth::id())
            ->where('course_id', $course->id)
            ->first();
        
        return view('courses.show', compact('course', 'progress'));
    }
}