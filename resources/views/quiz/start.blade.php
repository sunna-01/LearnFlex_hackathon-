@extends('layouts.app')

@section('content')
<meta name="course-id" content="{{ $course->id }}">

<div class="bg-white rounded-lg shadow p-4 md:p-6">
    <h1 class="text-xl md:text-2xl font-bold flex items-center">
        <i class="fas fa-question-circle text-accent mr-3"></i>
        Quiz : {{ $course->title }}
    </h1>
    
    <form method="POST" action="{{ route('quiz.submit', $course) }}">
        @csrf
        @foreach($quizzes as $index => $quiz)
            <div class="mt-4 md:mt-6 p-3 md:p-4 border rounded-lg">
                <p class="font-bold text-sm md:text-base flex items-center">
                    <i class="fas fa-question text-accent mr-2"></i>
                    {{ $index + 1 }}. {{ $quiz->question }}
                </p>
                <div class="mt-2 md:mt-3 space-y-2 ml-2 md:ml-6">
                    <label class="flex items-center cursor-pointer text-sm md:text-base">
                        <input type="radio" name="quiz_{{ $quiz->id }}" value="a" class="w-4 h-4 text-accent focus:ring-accent mr-2" required>
                        <span>A. {{ $quiz->option_a }}</span>
                    </label>
                    <label class="flex items-center cursor-pointer text-sm md:text-base">
                        <input type="radio" name="quiz_{{ $quiz->id }}" value="b" class="w-4 h-4 text-accent focus:ring-accent mr-2" required>
                        <span>B. {{ $quiz->option_b }}</span>
                    </label>
                    <label class="flex items-center cursor-pointer text-sm md:text-base">
                        <input type="radio" name="quiz_{{ $quiz->id }}" value="c" class="w-4 h-4 text-accent focus:ring-accent mr-2" required>
                        <span>C. {{ $quiz->option_c }}</span>
                    </label>
                    <label class="flex items-center cursor-pointer text-sm md:text-base">
                        <input type="radio" name="quiz_{{ $quiz->id }}" value="d" class="w-4 h-4 text-accent focus:ring-accent mr-2" required>
                        <span>D. {{ $quiz->option_d }}</span>
                    </label>
                </div>
            </div>
        @endforeach
        
        <button type="submit" class="mt-4 md:mt-6 bg-success text-white px-4 md:px-6 py-2 rounded-lg hover:bg-success/80 transition w-full md:w-auto">
            <i class="fas fa-paper-plane mr-2"></i> Valider mes réponses
        </button>
    </form>
</div>
@endsection