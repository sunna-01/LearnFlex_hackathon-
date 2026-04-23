<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Progress;
use App\Models\Badge;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $courses = Course::all();
        $progresses = Progress::where('user_id', $user->id)->get();
        
        $completedCourses = $progresses->where('completed', true)->count();
        $totalPoints = $user->points;
        $totalCourses = $courses->count();
        $progressPercent = $totalCourses > 0 ? ($completedCourses / $totalCourses) * 100 : 0;
        
        $userBadges = $user->badges()->get();
        $totalBadges = Badge::count();
        
        $recentActivities = Progress::where('user_id', $user->id)
            ->where('completed', true)
            ->orderBy('updated_at', 'desc')
            ->take(5)
            ->get();
        
        return view('dashboard', compact(
            'user', 'courses', 'progresses', 'completedCourses',
            'totalPoints', 'userBadges', 'totalCourses', 
            'progressPercent', 'totalBadges', 'recentActivities'
        ));
    }
}