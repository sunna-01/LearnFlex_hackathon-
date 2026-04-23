@extends('layouts.app')

@section('content')
<div class="bg-white rounded-2xl shadow-md p-6 mb-8">
    <h1 class="text-2xl font-bold text-primary flex items-center">
        <i class="fas fa-shield-alt text-accent mr-3"></i>
        Administration
    </h1>
    <p class="text-gray-500 mt-1">Gérez les cours, quiz, badges et utilisateurs.</p>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-2xl p-6 text-white">
        <div class="flex justify-between items-center">
            <div>
                <p class="text-white/70">Total cours</p>
                <p class="text-3xl font-bold">{{ $totalCourses }}</p>
            </div>
            <i class="fas fa-book-open text-4xl text-white/30"></i>
        </div>
    </div>
    <div class="bg-gradient-to-br from-green-500 to-green-600 rounded-2xl p-6 text-white">
        <div class="flex justify-between items-center">
            <div>
                <p class="text-white/70">Total quiz</p>
                <p class="text-3xl font-bold">{{ $totalQuizzes }}</p>
            </div>
            <i class="fas fa-question-circle text-4xl text-white/30"></i>
        </div>
    </div>
    <div class="bg-gradient-to-br from-purple-500 to-purple-600 rounded-2xl p-6 text-white">
        <div class="flex justify-between items-center">
            <div>
                <p class="text-white/70">Utilisateurs</p>
                <p class="text-3xl font-bold">{{ $totalUsers }}</p>
            </div>
            <i class="fas fa-users text-4xl text-white/30"></i>
        </div>
    </div>
    <div class="bg-gradient-to-br from-yellow-500 to-yellow-600 rounded-2xl p-6 text-white">
        <div class="flex justify-between items-center">
            <div>
                <p class="text-white/70">Cours terminés</p>
                <p class="text-3xl font-bold">{{ $completedCourses }}</p>
            </div>
            <i class="fas fa-check-circle text-4xl text-white/30"></i>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <div class="bg-white rounded-2xl shadow-md p-6">
        <h3 class="font-semibold text-primary mb-4 flex items-center">
            <i class="fas fa-chart-line text-accent mr-2"></i>
            Actions rapides
        </h3>
        <div class="space-y-3">
            <a href="{{ route('admin.courses') }}" class="block bg-gray-50 hover:bg-gray-100 rounded-xl p-4 transition">
                <i class="fas fa-book-open text-accent mr-3"></i> Gérer les cours
            </a>
            <a href="{{ route('admin.users') }}" class="block bg-gray-50 hover:bg-gray-100 rounded-xl p-4 transition">
                <i class="fas fa-users text-accent mr-3"></i> Gérer les utilisateurs
            </a>
            <a href="{{ route('admin.badges') }}" class="block bg-gray-50 hover:bg-gray-100 rounded-xl p-4 transition">
                <i class="fas fa-medal text-accent mr-3"></i> Gérer les badges
            </a>
        </div>
    </div>
</div>
@endsection