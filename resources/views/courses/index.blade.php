@extends('layouts.app')

@section('content')
<h1 class="text-xl md:text-2xl font-bold mb-4 md:mb-6 flex items-center">
    <i class="fas fa-book-open text-accent mr-3"></i>
    Tous les cours
</h1>

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 md:gap-6">
    @foreach($courses as $course)
        <div class="bg-white rounded-xl shadow-sm p-4 md:p-6 hover:shadow-md transition">
            <div class="flex items-start justify-between">
                <i class="fas fa-graduation-cap text-2xl md:text-3xl text-accent/50"></i>
            </div>
            <h3 class="font-bold text-lg md:text-xl mt-2">{{ $course->title }}</h3>
            <p class="text-gray-600 text-sm md:text-base mt-1">{{ Str::limit($course->description, 80) }}</p>
            <div class="flex items-center justify-between mt-4">
                <span class="text-xs text-gray-400">
                    <i class="fas fa-clock mr-1"></i> {{ $course->duration ?? '30' }} min
                </span>
                <a href="{{ route('courses.show', $course) }}" class="bg-accent text-white px-3 py-1.5 md:px-4 md:py-2 rounded-lg text-sm hover:bg-accent/80 transition">
                    <i class="fas fa-eye mr-1"></i> Voir
                </a>
            </div>
        </div>
    @endforeach
</div>
@endsection