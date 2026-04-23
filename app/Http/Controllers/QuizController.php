<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Progress;
use App\Models\Badge;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class QuizController extends Controller
{
    public function start(Course $course)
    {
        $quizzes = $course->quizzes;
        return view('quiz.start', compact('course', 'quizzes'));
    }

    public function submit(Request $request, Course $course)
    {
        $user = Auth::user();
        $score = 0;

        foreach ($course->quizzes as $quiz) {
            $userAnswer = $request->input('quiz_' . $quiz->id);
            if ($userAnswer == $quiz->correct_answer) {
                $score += $quiz->points;
            }
        }

        $user->points += $score;
        $user->save();

        Progress::updateOrCreate(
            ['user_id' => $user->id, 'course_id' => $course->id],
            [
                'completed' => true,
                'quiz_score' => $score,
                'last_accessed_at' => now()
            ]
        );

        // Vérifier et attribuer les badges
        $badges = Badge::all();
        foreach ($badges as $badge) {
            if ($user->points >= $badge->required_points && !$user->badges()->where('badge_id', $badge->id)->exists()) {
                $user->badges()->attach($badge->id, ['awarded_at' => now()]);
                $user->badges_count++;
                $user->save();
            }
        }

        return redirect()->route('dashboard')->with('success', "Félicitations ! Vous avez gagné {$score} points !");
    }
}