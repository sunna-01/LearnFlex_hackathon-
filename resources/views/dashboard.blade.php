@extends('layouts.app')

@section('content')
<!-- Bannière de bienvenue -->
<div class="bg-gradient-to-r from-primary to-secondary rounded-2xl p-6 mb-8 text-white shadow-lg">
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold">Bonjour, {{ $user->name }} ! 😊</h1>
            <p class="text-white/80 mt-1">Continuez sur votre lancée, chaque point compte !</p>
        </div>
        <div class="text-right">
            <div class="text-4xl font-bold">{{ $totalPoints }}</div>
            <div class="text-white/70 text-sm">points gagnés</div>
        </div>
    </div>
</div>

<!-- Cartes statistiques colorées -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
    <!-- Cours terminés -->
    <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-2xl p-5 shadow-lg text-white">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-blue-100 text-sm uppercase tracking-wide">Cours terminés</p>
                <p class="text-3xl font-bold mt-1">{{ $completedCourses }}/{{ $totalCourses }}</p>
            </div>
            <div class="w-12 h-12 bg-white/20 rounded-full flex items-center justify-center">
                <i class="fas fa-book-open text-white text-xl"></i>
            </div>
        </div>
    </div>

    <!-- Badges obtenus -->
    <div class="bg-gradient-to-br from-yellow-500 to-yellow-600 rounded-2xl p-5 shadow-lg text-white">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-yellow-100 text-sm uppercase tracking-wide">Badges obtenus</p>
                <p class="text-3xl font-bold mt-1">{{ $userBadges->count() }}/{{ $totalBadges }}</p>
            </div>
            <div class="w-12 h-12 bg-white/20 rounded-full flex items-center justify-center">
                <i class="fas fa-medal text-white text-xl"></i>
            </div>
        </div>
    </div>

    <!-- Progression -->
    <div class="bg-gradient-to-br from-green-500 to-green-600 rounded-2xl p-5 shadow-lg text-white">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-green-100 text-sm uppercase tracking-wide">Progression</p>
                <p class="text-3xl font-bold mt-1">{{ round($progressPercent) }}%</p>
            </div>
            <div class="w-12 h-12 bg-white/20 rounded-full flex items-center justify-center">
                <i class="fas fa-chart-line text-white text-xl"></i>
            </div>
        </div>
    </div>

    <!-- Niveau -->
    <div class="bg-gradient-to-br from-purple-500 to-purple-600 rounded-2xl p-5 shadow-lg text-white">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-purple-100 text-sm uppercase tracking-wide">Niveau</p>
                <p class="text-2xl font-bold mt-1">
                    @if($totalPoints < 50) Débutant
                    @elseif($totalPoints < 200) Apprenti
                    @elseif($totalPoints < 500) Avancé
                    @else Expert
                    @endif
                </p>
            </div>
            <div class="w-12 h-12 bg-white/20 rounded-full flex items-center justify-center">
                <i class="fas fa-star text-white text-xl"></i>
            </div>
        </div>
    </div>
</div>

<!-- Barre de progression -->
<div class="bg-white rounded-2xl shadow-md p-6 mb-8 border border-gray-100">
    <h3 class="font-semibold text-gray-700 mb-3 flex items-center">
        <i class="fas fa-chart-simple text-accent mr-2"></i>
        Progression globale
    </h3>
    <div class="w-full bg-gray-200 rounded-full h-3">
        <div class="bg-accent h-3 rounded-full transition-all duration-500" style="width: {{ $progressPercent }}%"></div>
    </div>
    <p class="text-gray-500 text-sm mt-2">{{ $completedCourses }} cours terminés sur {{ $totalCourses }}</p>
</div>

<!-- Badges -->
<div class="bg-white rounded-2xl shadow-md p-6 mb-8 border border-gray-100">
    <div class="flex justify-between items-center mb-4">
        <h3 class="font-semibold text-gray-700 flex items-center">
            <i class="fas fa-award text-yellow-500 mr-2"></i>
            Mes badges
        </h3>
        <a href="{{ route('badges.index') }}" class="text-sm text-accent hover:underline">Voir tout →</a>
    </div>
    <div class="flex flex-wrap gap-3">
        @forelse($userBadges as $badge)
            <div class="bg-gradient-to-r from-yellow-50 to-yellow-100 text-yellow-800 px-4 py-2 rounded-full text-sm flex items-center border border-yellow-200 shadow-sm">
                <i class="fas fa-award mr-2 text-yellow-600"></i>
                {{ $badge->name }}
            </div>
        @empty
            <p class="text-gray-500 text-sm">Aucun badge pour l'instant. Continuez à apprendre !</p>
        @endforelse
    </div>
</div>

<!-- Cours -->
<div class="bg-white rounded-2xl shadow-md p-6 border border-gray-100">
    <div class="flex justify-between items-center mb-4">
        <h3 class="font-semibold text-gray-700 flex items-center">
            <i class="fas fa-graduation-cap text-accent mr-2"></i>
            Mes cours
        </h3>
        <a href="{{ route('courses.index') }}" class="text-sm text-accent hover:underline">Voir tout →</a>
    </div>
    <div class="space-y-3">
        @forelse($courses as $course)
            @php $progress = $progresses->where('course_id', $course->id)->first(); $isCompleted = $progress && $progress->completed; @endphp
            <div class="border rounded-xl p-4 {{ $isCompleted ? 'bg-green-50 border-green-200' : 'bg-white border-gray-200' }} hover:shadow-md transition-all">
                <div class="flex justify-between items-center">
                    <div class="flex-1">
                        <h4 class="font-semibold text-primary">{{ $course->title }}</h4>
                        <p class="text-gray-500 text-sm mt-1">{{ Str::limit($course->description, 80) }}</p>
                        @if($isCompleted)
                            <span class="inline-block mt-2 text-green-600 text-sm">
                                <i class="fas fa-check-circle mr-1"></i> Terminé - {{ $progress->quiz_score }} pts
                            </span>
                        @else
                            <a href="{{ route('courses.show', $course) }}" class="inline-block mt-2 text-accent text-sm hover:underline">
                                <i class="fas fa-play-circle mr-1"></i> Continuer le cours
                            </a>
                        @endif
                    </div>
                    @if(!$isCompleted)
                        <i class="fas fa-chevron-right text-gray-300 text-xl"></i>
                    @else
                        <i class="fas fa-check-circle text-green-500 text-2xl"></i>
                    @endif
                </div>
            </div>
        @empty
            <p class="text-gray-500 text-center py-4">Aucun cours disponible pour le moment.</p>
        @endforelse
    </div>
</div>
@endsection