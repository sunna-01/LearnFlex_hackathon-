@extends('layouts.app')

@section('content')

<meta name="course-id" content="{{ $course->id }}">

<div class="bg-white rounded-lg shadow p-6">
    <h1 class="text-2xl font-bold">{{ $course->title }}</h1>
    <p class="text-gray-600 mt-2">{{ $course->description }}</p>
    
 <div class="mt-6 p-4 bg-gray-50 rounded">
    <h3 class="font-bold mb-2 flex items-center">
        <i class="fas fa-book-open text-indigo-600 mr-2"></i> Contenu du cours
    </h3>
    <div class="prose max-w-none">
        @if($course->image)
            <img src="{{ asset('images/' . $course->image) }}" loading="lazy" alt="{{ $course->title }}" class="max-w-full h-auto rounded-lg my-4">
        @endif
        {{ $course->content }}
    </div>
</div>
    
    @if($progress && $progress->completed)
        <div class="mt-6 p-4 bg-green-100 rounded text-green-700">
            <i class="fas fa-check-circle mr-2"></i> 
            Cours terminé - Score: {{ $progress->quiz_score }} points
        </div>
    @else
        <a href="{{ route('quiz.start', $course) }}" class="inline-block mt-6 bg-indigo-600 text-white px-6 py-2 rounded hover:bg-indigo-700">
            <i class="fas fa-play mr-2"></i> Commencer le quiz
        </a>
    @endif
</div>
@endsection