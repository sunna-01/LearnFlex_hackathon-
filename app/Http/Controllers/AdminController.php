<?php

namespace App\Http\Controllers;

use App\Models\Badge;
use App\Models\Course;
use App\Models\ForumAnswer;
use App\Models\ForumQuestion;
use App\Models\Progress;
use App\Models\Quiz;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    // Dashboard admin
    public function dashboard()
    {
        $totalCourses = Course::count();
        $totalUsers = User::count();
        $totalQuizzes = Quiz::count();
        $completedCourses = Progress::where('completed', true)->count();
        
        return view('admin.dashboard', compact('totalCourses', 'totalUsers', 'totalQuizzes', 'completedCourses'));
    }
    
    // Gestion des cours
    public function courses()
    {
        $courses = Course::latest()->paginate(10);
        return view('admin.courses', compact('courses'));
    }
    
    public function createCourse()
    {
        return view('admin.courses-create');
    }
    
    public function storeCourse(Request $request)
    {
        $request->validate([
            'title' => 'required|min:3|max:255',
            'description' => 'required',
            'content' => 'required',
            'level' => 'required',
            'duration' => 'nullable|integer',
        ]);
        
        Course::create([
            'title' => $request->input('title'),
            'description' => $request->input('description'),
            'content' => $request->input('content'),
            'level' => $request->input('level'),
            'duration' => $request->input('duration'),
            'published_at' => now(),
            'author' => Auth::user()->name,
        ]);
        
        return redirect()->route('admin.courses')->with('success', 'Cours ajouté avec succès.');
    }
    
    public function editCourse(Course $course)
    {
        return view('admin.courses-edit', compact('course'));
    }
    
    public function updateCourse(Request $request, Course $course)
    {
        $request->validate([
            'title' => 'required|min:3|max:255',
            'description' => 'required',
            'content' => 'required',
            'level' => 'required',
            'duration' => 'nullable|integer',
        ]);
        
        $course->update([
            'title' => $request->input('title'),
            'description' => $request->input('description'),
            'content' => $request->input('content'),
            'level' => $request->input('level'),
            'duration' => $request->input('duration'),
        ]);
        
        return redirect()->route('admin.courses')->with('success', 'Cours modifié avec succès.');
    }
    
    public function deleteCourse(Course $course)
    {
        $course->delete();
        return redirect()->route('admin.courses')->with('success', 'Cours supprimé.');
    }
    
    // Gestion des quiz
    public function quizzes(Course $course)
    {
        $quizzes = $course->quizzes;
        return view('admin.quizzes', compact('course', 'quizzes'));
    }
    
    public function createQuiz(Course $course)
    {
        return view('admin.quizzes-create', compact('course'));
    }
    
    public function storeQuiz(Request $request, Course $course)
    {
        $request->validate([
            'question' => 'required',
            'option_a' => 'required',
            'option_b' => 'required',
            'option_c' => 'required',
            'option_d' => 'required',
            'correct_answer' => 'required|in:a,b,c,d',
            'points' => 'required|integer|min:1',
        ]);
        
        Quiz::create([
            'course_id' => $course->id,
            'question' => $request->question,
            'option_a' => $request->option_a,
            'option_b' => $request->option_b,
            'option_c' => $request->option_c,
            'option_d' => $request->option_d,
            'correct_answer' => $request->correct_answer,
            'points' => $request->points,
        ]);
        
        return redirect()->route('admin.quizzes', $course)->with('success', 'Quiz ajouté.');
    }
    
    public function editQuiz(Quiz $quiz)
    {
        return view('admin.quizzes-edit', compact('quiz'));
    }
    
    public function updateQuiz(Request $request, Quiz $quiz)
    {
        $request->validate([
            'question' => 'required',
            'option_a' => 'required',
            'option_b' => 'required',
            'option_c' => 'required',
            'option_d' => 'required',
            'correct_answer' => 'required|in:a,b,c,d',
            'points' => 'required|integer|min:1',
        ]);
        
        $quiz->update($request->all());
        
        return redirect()->route('admin.quizzes', $quiz->course)->with('success', 'Quiz modifié.');
    }
    
    public function deleteQuiz(Quiz $quiz)
    {
        $course = $quiz->course;
        $quiz->delete();
        return redirect()->route('admin.quizzes', $course)->with('success', 'Quiz supprimé.');
    }
    
    // Gestion des badges
    public function badges()
    {
        $badges = Badge::all();
        return view('admin.badges', compact('badges'));
    }
    
    public function storeBadge(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'description' => 'required',
            'required_points' => 'required|integer',
        ]);
        
        Badge::create($request->all());
        
        return redirect()->route('admin.badges')->with('success', 'Badge ajouté.');
    }
    
    public function deleteBadge(Badge $badge)
    {
        $badge->delete();
        return redirect()->route('admin.badges')->with('success', 'Badge supprimé.');
    }
    
    // Gestion des utilisateurs
    public function users()
    {
        $users = User::latest()->paginate(15);
        return view('admin.users', compact('users'));
    }
    
    public function makeAdmin(User $user)
    {
        $user->is_admin = !$user->is_admin;
        $user->save();
        
        $status = $user->is_admin ? 'Admin promu avec succès.' : 'Admin révoqué.';
        return redirect()->route('admin.users')->with('success', $status);
    }

    // Supprimer une question du forum
public function deleteForumQuestion(ForumQuestion $question)
{
    $question->delete();
    return redirect()->route('admin.forum')->with('success', 'Question supprimée avec succès.');
}

// Supprimer une réponse du forum
public function deleteForumAnswer(ForumAnswer $answer)
{
    $answer->delete();
    return redirect()->route('admin.forum')->with('success', 'Réponse supprimée avec succès.');
}

public function forumManage()
{
    $questions = ForumQuestion::with(['user', 'course', 'answers.user'])->latest()->get();
    return view('admin.forum', compact('questions'));
}
}