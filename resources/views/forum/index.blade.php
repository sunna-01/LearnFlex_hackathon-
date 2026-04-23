@extends('layouts.app')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold flex items-center">
        <i class="fas fa-comments text-indigo-600 mr-3"></i>
        Communauté d'entraide
    </h1>
    <a href="{{ route('forum.create') }}" class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700">
        <i class="fas fa-plus mr-2"></i> Poser une question
    </a>
</div>

<div class="space-y-4">
    @forelse($questions as $question)
        <div class="bg-white rounded-lg shadow p-4 hover:shadow-md transition">
            <div class="flex items-start justify-between">
                <div class="flex-1">
                    <a href="{{ route('forum.show', $question) }}" class="text-lg font-bold text-indigo-700 hover:underline">
                        {{ $question->title }}
                    </a>
                    @if($question->course)
                        <span class="inline-block ml-2 text-xs bg-gray-200 text-gray-700 px-2 py-1 rounded">
                            {{ $question->course->title }}
                        </span>
                    @endif
                    <p class="text-gray-600 text-sm mt-1">{{ Str::limit($question->content, 150) }}</p>
                    <div class="flex items-center gap-4 mt-2 text-xs text-gray-400">
                        <span><i class="fas fa-user mr-1"></i> {{ $question->user->name }}</span>
                        <span><i class="fas fa-clock mr-1"></i> {{ $question->created_at->diffForHumans() }}</span>
                        <span><i class="fas fa-reply mr-1"></i> {{ $question->answers->count() }} réponses</span>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="bg-white rounded-lg shadow p-8 text-center">
            <i class="fas fa-comments text-4xl text-gray-300 mb-3"></i>
            <p class="text-gray-500">Aucune question pour le moment. Soyez le premier à poser une question !</p>
        </div>
    @endforelse
</div>

<div class="mt-6">
    {{ $questions->links() }}
</div>
@endsection