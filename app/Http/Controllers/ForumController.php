<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ForumQuestion;
use App\Models\ForumAnswer;
use App\Models\Course;
use Illuminate\Support\Facades\Auth;

class ForumController extends Controller
{
    public function index()
    {
        $questions = ForumQuestion::with(['user', 'course', 'answers'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);
        return view('forum.index', compact('questions'));
    }

    public function create()
    {
        $courses = Course::all();
        return view('forum.create', compact('courses'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|min:5|max:255',
            'content' => 'required|min:10',
            'course_id' => 'nullable|exists:courses,id'
        ]);

        ForumQuestion::create([
            'user_id' => Auth::id(),
            'course_id' => $request->input('course_id'),
            'title' => $request->input('title'),
            'content' => $request->input('content')
        ]);

        return redirect()->route('forum.index')->with('success', 'Question publiée avec succès !');
    }

    public function show(ForumQuestion $question)
    {
        $question->load(['user', 'course', 'answers.user']);
        return view('forum.show', compact('question'));
    }

    public function answer(Request $request, ForumQuestion $question)
    {
        $request->validate([
            'content' => 'required|min:3'
        ]);

        ForumAnswer::create([
            'question_id' => $question->id,
            'user_id' => Auth::id(),
            'content' => $request->input('content')
        ]);

        return redirect()->route('forum.show', $question)->with('success', 'Réponse ajoutée !');
    }
}