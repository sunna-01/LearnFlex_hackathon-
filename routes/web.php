<?php

use App\Http\Controllers\CourseController;
use App\Http\Controllers\QuizController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BadgeController;
use App\Http\Controllers\StatsController;
use App\Http\Controllers\ForumController;
use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

require __DIR__.'/auth.php';

// Routes pour tous les utilisateurs connectés
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/courses', [CourseController::class, 'index'])->name('courses.index');
    Route::get('/courses/{course}', [CourseController::class, 'show'])->name('courses.show');
    Route::get('/quiz/{course}', [QuizController::class, 'start'])->name('quiz.start');
    Route::post('/quiz/{course}/submit', [QuizController::class, 'submit'])->name('quiz.submit');
    Route::get('/badges', [BadgeController::class, 'index'])->name('badges.index');
    Route::get('/statistiques', [StatsController::class, 'index'])->name('stats.index');
    Route::get('/forum', [ForumController::class, 'index'])->name('forum.index');
    Route::get('/forum/create', [ForumController::class, 'create'])->name('forum.create');
    Route::post('/forum', [ForumController::class, 'store'])->name('forum.store');
    Route::get('/forum/{question}', [ForumController::class, 'show'])->name('forum.show');
    Route::post('/forum/{question}/answer', [ForumController::class, 'answer'])->name('forum.answer');
});

// Routes admin
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    
    // Gestion des cours
    Route::get('/courses', [AdminController::class, 'courses'])->name('courses');
    Route::get('/courses/create', [AdminController::class, 'createCourse'])->name('courses.create');
    Route::post('/courses', [AdminController::class, 'storeCourse'])->name('courses.store');
    Route::get('/courses/{course}/edit', [AdminController::class, 'editCourse'])->name('courses.edit');
    Route::put('/courses/{course}', [AdminController::class, 'updateCourse'])->name('courses.update');
    Route::delete('/courses/{course}', [AdminController::class, 'deleteCourse'])->name('courses.delete');
    
    // Gestion des quiz
    Route::get('/quizzes/{course}', [AdminController::class, 'quizzes'])->name('quizzes');
    Route::get('/quizzes/{course}/create', [AdminController::class, 'createQuiz'])->name('quizzes.create');
    Route::post('/quizzes/{course}', [AdminController::class, 'storeQuiz'])->name('quizzes.store');
    Route::get('/quizzes/{quiz}/edit', [AdminController::class, 'editQuiz'])->name('quizzes.edit');
    Route::put('/quizzes/{quiz}', [AdminController::class, 'updateQuiz'])->name('quizzes.update');
    Route::delete('/quizzes/{quiz}', [AdminController::class, 'deleteQuiz'])->name('quizzes.delete');
    
    // Gestion des badges
    Route::get('/badges', [AdminController::class, 'badges'])->name('badges');
    Route::post('/badges', [AdminController::class, 'storeBadge'])->name('badges.store');
    Route::delete('/badges/{badge}', [AdminController::class, 'deleteBadge'])->name('badges.delete');
    
    // Gestion des utilisateurs
    Route::get('/users', [AdminController::class, 'users'])->name('users');
    Route::post('/users/{user}/make-admin', [AdminController::class, 'makeAdmin'])->name('users.make-admin');
    Route::delete('/forum/question/{question}', [App\Http\Controllers\AdminController::class, 'deleteForumQuestion'])->name('forum.question.delete');
    Route::delete('/forum/answer/{answer}', [App\Http\Controllers\AdminController::class, 'deleteForumAnswer'])->name('forum.answer.delete');
    Route::get('/forum', [App\Http\Controllers\AdminController::class, 'forumManage'])->name('forum');
});