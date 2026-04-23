<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Course;
use App\Models\Progress;
use App\Models\Badge;
use Illuminate\Support\Facades\Auth;

class StatsController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        // Nombre de cours terminés
        $completedCourses = Progress::where('user_id', $user->id)
            ->where('completed', true)
            ->count();
        
        // Total des cours
        $totalCourses = Course::count();
        
        // Pourcentage de progression
        $progressPercent = $totalCourses > 0 ? ($completedCourses / $totalCourses) * 100 : 0;
        
        // Total des points
        $totalPoints = $user->points;
        
        // Badges obtenus
        $badgesObtained = $user->badges_count;
        $totalBadges = Badge::count();
        $badgesPercent = $totalBadges > 0 ? ($badgesObtained / $totalBadges) * 100 : 0;
        
        // Quiz récents (scores)
        $recentQuizzes = Progress::where('user_id', $user->id)
            ->where('completed', true)
            ->orderBy('updated_at', 'desc')
            ->take(5)
            ->get();
        
        // Activité par jour (7 derniers jours)
        $activity = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i)->format('Y-m-d');
            $count = Progress::where('user_id', $user->id)
                ->whereDate('updated_at', $date)
                ->count();
            $activity[] = ['date' => $date, 'count' => $count];
        }
        
        return view('stats.index', compact(
            'user', 'completedCourses', 'totalCourses', 'progressPercent',
            'totalPoints', 'badgesObtained', 'totalBadges', 'badgesPercent',
            'recentQuizzes', 'activity'
        ));
    }
}