@extends('layouts.app')

@section('content')
<div class="bg-white rounded-2xl shadow-md p-6 mb-8">
    <div>
        <h1 class="text-2xl font-bold text-primary flex items-center">
            <i class="fas fa-comments text-accent mr-3"></i>
            Gestion du forum
        </h1>
        <p class="text-gray-500 mt-1">Supprimer des questions ou des réponses.</p>
    </div>
</div>

<!-- Questions -->
<div class="bg-white rounded-2xl shadow-md p-6 mb-8">
    <h2 class="text-xl font-bold text-primary mb-4 flex items-center">
        <i class="fas fa-question-circle mr-2"></i>
        Questions ({{ $questions->count() }})
    </h2>
    <div class="space-y-4">
        @forelse($questions as $question)
            <div class="border rounded-lg p-4">
                <div class="flex justify-between items-start">
                    <div class="flex-1">
                        <h3 class="font-bold">{{ $question->title }}</h3>
                        <p class="text-gray-600 text-sm mt-1">{{ Str::limit($question->content, 100) }}</p>
                        <p class="text-xs text-gray-400 mt-1">
                            Par {{ $question->user->name }} - {{ $question->created_at->diffForHumans() }}
                            @if($question->course)
                                - Cours: {{ $question->course->title }}
                            @endif
                        </p>
                        <p class="text-sm text-accent mt-1">{{ $question->answers->count() }} réponses</p>
                    </div>
                    <form action="{{ route('admin.forum.question.delete', $question) }}" method="POST" onsubmit="return confirm('Supprimer cette question ?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-danger hover:text-red-700">
                            <i class="fas fa-trash"></i>
                        </button>
                    </form>
                </div>
                
                <!-- Réponses de cette question -->
                @if($question->answers->count() > 0)
                    <div class="mt-3 pl-4 border-l-2 border-gray-200">
                        <p class="text-sm font-medium text-gray-500 mb-2">Réponses :</p>
                        @foreach($question->answers as $answer)
                            <div class="flex justify-between items-start bg-gray-50 p-2 rounded mb-2">
                                <div class="flex-1">
                                    <p class="text-sm">{{ Str::limit($answer->content, 80) }}</p>
                                    <p class="text-xs text-gray-400">Par {{ $answer->user->name }} - {{ $answer->created_at->diffForHumans() }}</p>
                                </div>
                                <form action="{{ route('admin.forum.answer.delete', $answer) }}" method="POST" onsubmit="return confirm('Supprimer cette réponse ?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-danger hover:text-red-700 text-sm">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        @empty
            <p class="text-gray-500 text-center py-4">Aucune question pour le moment.</p>
        @endforelse
    </div>
</div>

<div class="mt-6">
    <a href="{{ route('admin.dashboard') }}" class="text-gray-500 hover:text-accent">
        <i class="fas fa-arrow-left mr-1"></i> Retour au dashboard
    </a>
</div>
@endsection