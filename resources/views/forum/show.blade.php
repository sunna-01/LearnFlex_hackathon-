@extends('layouts.app')

@section('content')
<div class="bg-white rounded-lg shadow p-6 mb-6">
    <div class="flex justify-between items-start">
        <div>
            <h1 class="text-2xl font-bold">{{ $question->title }}</h1>
            <div class="text-sm text-gray-500 mt-1">
                <i class="fas fa-user mr-1"></i> {{ $question->user->name }}
                <i class="fas fa-clock ml-3 mr-1"></i> {{ $question->created_at->diffForHumans() }}
                @if($question->course)
                    <span class="ml-3 bg-gray-200 px-2 py-1 rounded text-xs">{{ $question->course->title }}</span>
                @endif
            </div>
        </div>
        <a href="{{ route('forum.index') }}" class="text-indigo-600 hover:underline">
            <i class="fas fa-arrow-left mr-1"></i> Retour
        </a>
    </div>
    <div class="mt-4 p-4 bg-gray-50 rounded-lg">
        {{ $question->content }}
    </div>
</div>

<div class="bg-white rounded-lg shadow p-6 mb-6">
    <h3 class="font-bold text-lg mb-4">
        <i class="fas fa-reply-all mr-2 text-indigo-600"></i>
        Réponses ({{ $question->answers->count() }})
    </h3>
    
    @forelse($question->answers as $answer)
        <div class="border-b py-4">
            <div class="flex justify-between items-start">
                <div>
                    <strong>{{ $answer->user->name }}</strong>
                    <span class="text-xs text-gray-500 ml-2">{{ $answer->created_at->diffForHumans() }}</span>
                </div>
            </div>
            <p class="text-gray-700 mt-2">{{ $answer->content }}</p>
        </div>
    @empty
        <p class="text-gray-500">Aucune réponse pour le moment. Soyez le premier à répondre !</p>
    @endforelse
</div>

<div class="bg-white rounded-lg shadow p-6">
    <h3 class="font-bold text-lg mb-4">
        <i class="fas fa-edit mr-2 text-indigo-600"></i>
        Votre réponse
    </h3>
    <form method="POST" action="{{ route('forum.answer', $question) }}">
        @csrf
        <textarea name="content" rows="4" class="w-full border rounded-lg px-4 py-2" placeholder="Écrivez votre réponse ici..." required></textarea>
        <button type="submit" class="mt-3 bg-green-600 text-white px-6 py-2 rounded-lg hover:bg-green-700">
            <i class="fas fa-paper-plane mr-2"></i> Envoyer la réponse
        </button>
    </form>
</div>
@endsection