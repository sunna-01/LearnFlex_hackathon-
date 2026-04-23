@extends('layouts.app')

@section('content')
<!-- En-tête -->
<div class="mb-6 md:mb-8">
    <h1 class="text-xl md:text-2xl font-bold text-primary flex items-center">
        <i class="fas fa-chart-line text-accent mr-3"></i>
        Mes statistiques
    </h1>
    <p class="text-gray-500 text-sm mt-1">Visualisez votre progression et vos performances</p>
</div>

<!-- Cartes statistiques responsive -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 md:gap-6 mb-6 md:mb-8">
    <!-- Cours terminés -->
    <div class="bg-white rounded-xl shadow-md p-4 md:p-6 border border-gray-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-xs uppercase tracking-wide">Cours terminés</p>
                <p class="text-2xl md:text-3xl font-bold text-primary mt-1">{{ $completedCourses }}/{{ $totalCourses }}</p>
            </div>
            <div class="w-10 h-10 md:w-12 md:h-12 bg-blue-100 rounded-xl flex items-center justify-center">
                <i class="fas fa-book-open text-blue-600 text-lg md:text-xl"></i>
            </div>
        </div>
        <div class="mt-3">
            <div class="w-full bg-gray-200 rounded-full h-1.5">
                <div class="bg-blue-500 h-1.5 rounded-full" style="width: {{ $totalCourses > 0 ? ($completedCourses / $totalCourses) * 100 : 0 }}%"></div>
            </div>
        </div>
    </div>

    <!-- Points gagnés -->
    <div class="bg-white rounded-xl shadow-md p-4 md:p-6 border border-gray-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-xs uppercase tracking-wide">Points gagnés</p>
                <p class="text-2xl md:text-3xl font-bold text-primary mt-1">{{ $totalPoints }}</p>
            </div>
            <div class="w-10 h-10 md:w-12 md:h-12 bg-yellow-100 rounded-xl flex items-center justify-center">
                <i class="fas fa-star text-yellow-600 text-lg md:text-xl"></i>
            </div>
        </div>
    </div>

    <!-- Badges débloqués -->
    <div class="bg-white rounded-xl shadow-md p-4 md:p-6 border border-gray-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-xs uppercase tracking-wide">Badges</p>
                <p class="text-2xl md:text-3xl font-bold text-primary mt-1">{{ $badgesObtained }}/{{ $totalBadges }}</p>
            </div>
            <div class="w-10 h-10 md:w-12 md:h-12 bg-purple-100 rounded-xl flex items-center justify-center">
                <i class="fas fa-medal text-purple-600 text-lg md:text-xl"></i>
            </div>
        </div>
        <div class="mt-3">
            <div class="w-full bg-gray-200 rounded-full h-1.5">
                <div class="bg-purple-500 h-1.5 rounded-full" style="width: {{ $totalBadges > 0 ? ($badgesObtained / $totalBadges) * 100 : 0 }}%"></div>
            </div>
        </div>
    </div>

    <!-- Progression -->
    <div class="bg-gradient-to-br from-accent to-secondary rounded-xl shadow-md p-4 md:p-6 text-white">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-white/70 text-xs uppercase tracking-wide">Progression</p>
                <p class="text-2xl md:text-3xl font-bold mt-1">{{ round($progressPercent) }}%</p>
            </div>
            <div class="w-10 h-10 md:w-12 md:h-12 bg-white/20 rounded-xl flex items-center justify-center">
                <i class="fas fa-chart-line text-white text-lg md:text-xl"></i>
            </div>
        </div>
        <div class="mt-3">
            <div class="w-full bg-white/20 rounded-full h-1.5">
                <div class="bg-white h-1.5 rounded-full" style="width: {{ $progressPercent }}%"></div>
            </div>
        </div>
    </div>
</div>

<!-- Graphique d'activité -->
<div class="bg-white rounded-xl shadow-md p-4 md:p-6 mb-6 md:mb-8 border border-gray-100">
    <div class="flex items-center justify-between mb-4 md:mb-6">
        <h3 class="font-semibold text-primary flex items-center text-sm md:text-base">
            <i class="fas fa-calendar-alt text-accent mr-2"></i>
            Activité des 7 derniers jours
        </h3>
        <span class="text-xs text-gray-400">Quiz complétés</span>
    </div>
    
    <div class="flex items-end justify-center h-40 md:h-48 gap-2 md:gap-4">
        @foreach($activity as $day)
            <div class="flex-1 max-w-[60px] flex flex-col items-center">
                <!-- Conteneur barre -->
                <div class="w-full bg-gray-100 rounded-t-lg relative" style="height: 100px;">
                    @if($day['count'] > 0)
                        <div class="absolute bottom-0 w-full bg-accent rounded-t-lg transition-all duration-500" style="height: {{ min(100, $day['count'] * 40) }}px;"></div>
                    @endif
                </div>
                <!-- Date -->
                <div class="text-xs text-gray-500 mt-2 text-center">
                    {{ substr($day['date'], 5) }}
                </div>
                <!-- Valeur -->
                @if($day['count'] > 0)
                    <span class="text-xs text-accent font-bold mt-1">{{ $day['count'] }}</span>
                @endif
            </div>
        @endforeach
    </div>
    
    @php
        $totalActivity = 0;
        foreach($activity as $day) { $totalActivity += $day['count']; }
    @endphp
    @if($totalActivity == 0)
        <p class="text-center text-gray-400 text-sm mt-6">Aucune activité cette semaine. Commencez un quiz !</p>
    @endif
</div>

<!-- Derniers quiz et objectifs responsives -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-4 md:gap-6">
    <!-- Derniers quiz -->
    <div class="bg-white rounded-xl shadow-md p-4 md:p-6 border border-gray-100">
        <h3 class="font-semibold text-primary flex items-center mb-4 text-sm md:text-base">
            <i class="fas fa-history text-accent mr-2"></i>
            Derniers quiz
        </h3>
        <div class="space-y-3">
            @forelse($recentQuizzes as $quiz)
                <div class="flex items-center justify-between py-2 border-b border-gray-100">
                    <div class="flex items-center">
                        <div class="w-7 h-7 md:w-8 md:h-8 bg-green-100 rounded-lg flex items-center justify-center mr-2 md:mr-3">
                            <i class="fas fa-check text-green-600 text-xs"></i>
                        </div>
                        <div>
                            <p class="font-medium text-gray-700 text-sm">Cours #{{ $quiz->course_id }}</p>
                            <p class="text-xs text-gray-400">{{ $quiz->updated_at->diffForHumans() }}</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <span class="font-bold text-green-600 text-sm">{{ $quiz->quiz_score }} pts</span>
                    </div>
                </div>
            @empty
                <div class="text-center py-6">
                    <i class="fas fa-inbox text-gray-300 text-3xl mb-2"></i>
                    <p class="text-gray-400 text-sm">Aucun quiz complété</p>
                    <a href="{{ route('courses.index') }}" class="text-accent text-sm hover:underline mt-2 inline-block">Commencer un cours →</a>
                </div>
            @endforelse
        </div>
    </div>

    <!-- Objectifs personnalisés -->
    <div class="bg-gradient-to-br from-primary to-secondary rounded-xl shadow-md p-4 md:p-6 text-white">
        <h3 class="font-semibold flex items-center mb-4 text-sm md:text-base">
            <i class="fas fa-bullseye mr-2"></i>
            Vos objectifs
        </h3>
        <div class="space-y-4">
            <div>
                <div class="flex justify-between text-xs md:text-sm mb-1">
                    <span>Prochain badge: Premier pas</span>
                    <span>{{ min(50, $totalPoints) }}/50 pts</span>
                </div>
                <div class="w-full bg-white/20 rounded-full h-2">
                    <div class="bg-yellow-400 h-2 rounded-full" style="width: {{ min(100, ($totalPoints / 50) * 100) }}%"></div>
                </div>
            </div>
            <div>
                <div class="flex justify-between text-xs md:text-sm mb-1">
                    <span>Objectif: Terminer tous les cours</span>
                    <span>{{ $completedCourses }}/{{ $totalCourses }}</span>
                </div>
                <div class="w-full bg-white/20 rounded-full h-2">
                    <div class="bg-green-400 h-2 rounded-full" style="width: {{ $progressPercent }}%"></div>
                </div>
            </div>
        </div>
        <div class="mt-5 pt-3 border-t border-white/20">
            <p class="text-white/70 text-xs md:text-sm">
                <i class="fas fa-lightbulb mr-1"></i>
                @if($totalPoints < 50)
                    Continuez à apprendre pour débloquer votre premier badge !
                @elseif($totalPoints < 200)
                    Bravo ! Visez les 200 points pour le badge "Apprenant actif"
                @else
                    Excellent travail ! Vous êtes sur la bonne voie
                @endif
            </p>
        </div>
    </div>
</div>
@endsection