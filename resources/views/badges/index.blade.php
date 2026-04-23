@extends('layouts.app')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-800 flex items-center">
        <i class="fas fa-medal text-indigo-600 mr-3"></i>
        Mes badges
    </h1>
    <p class="text-gray-600 mt-1">Collectionne-les tous en gagnant des points !</p>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    @foreach($allBadges as $badge)
        @php
            $hasBadge = $userBadges->contains($badge);
        @endphp
        <div class="bg-white rounded-xl shadow-md p-6 text-center {{ $hasBadge ? 'border-2 border-indigo-400' : 'opacity-60' }}">
            <div class="w-20 h-20 mx-auto rounded-full {{ $hasBadge ? 'bg-indigo-100' : 'bg-gray-100' }} flex items-center justify-center mb-4">
                <i class="fas fa-award text-3xl {{ $hasBadge ? 'text-indigo-600' : 'text-gray-400' }}"></i>
            </div>
            <h3 class="text-xl font-bold {{ $hasBadge ? 'text-indigo-700' : 'text-gray-600' }}">{{ $badge->name }}</h3>
            <p class="text-gray-500 text-sm mt-1">{{ $badge->description }}</p>
            <p class="text-sm mt-2">
                <i class="fas fa-star text-yellow-500 mr-1"></i>
                {{ $badge->required_points }} points requis
            </p>
            @if($hasBadge)
                <span class="inline-block mt-3 text-sm text-green-600">
                    <i class="fas fa-check-circle mr-1"></i> Débloqué
                </span>
            @else
                <span class="inline-block mt-3 text-sm text-gray-400">
                    <i class="fas fa-lock mr-1"></i> Non débloqué
                </span>
            @endif
        </div>
    @endforeach
</div>

<!-- Barre de progression -->
<div class="mt-8 bg-white rounded-xl shadow-md p-6">
    <h3 class="font-bold text-gray-800 mb-3 flex items-center">
        <i class="fas fa-chart-line text-indigo-600 mr-2"></i>
        Progression des badges
    </h3>
    <div class="w-full bg-gray-200 rounded-full h-4">
        <div class="bg-indigo-600 h-4 rounded-full" style="width: {{ $allBadges->count() > 0 ? ($user->badges_count / $allBadges->count() * 100) : 0 }}%"></div>
    </div>
    <p class="text-gray-600 text-sm mt-2">
        {{ $user->badges_count }} / {{ $allBadges->count() }} badges débloqués
    </p>
</div>
@endsection