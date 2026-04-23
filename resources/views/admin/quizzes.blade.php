@extends('layouts.app')

@section('content')
<div class="bg-white rounded-2xl shadow-md p-6 mb-8">
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold text-primary flex items-center">
                <i class="fas fa-question-circle text-accent mr-3"></i>
                Quiz du cours : {{ $course->title }}
            </h1>
            <p class="text-gray-500 mt-1">Gérer les questions du quiz.</p>
        </div>
        <a href="{{ route('admin.quizzes.create', $course) }}" class="bg-accent text-white px-5 py-2 rounded-lg hover:bg-accent/80 transition">
            <i class="fas fa-plus mr-2"></i> Ajouter une question
        </a>
    </div>
</div>

<div class="bg-white rounded-2xl shadow-md overflow-hidden">
    <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Question</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Bonne réponse</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Points</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-200">
            @forelse($quizzes as $quiz)
            <tr class="hover:bg-gray-50">
                <td class="px-6 py-4 text-gray-900">{{ Str::limit($quiz->question, 60) }}</td>
                <td class="px-6 py-4">
                    <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-700">
                        {{ $quiz->{'option_' . $quiz->correct_answer} }}
                    </span>
                </td>
                <td class="px-6 py-4 text-gray-600">{{ $quiz->points }} pts</td>
                <td class="px-6 py-4 space-x-2">
                    <a href="{{ route('admin.quizzes.edit', $quiz) }}" class="text-yellow-600 hover:underline text-sm">
                        <i class="fas fa-edit"></i>
                    </a>
                    <form action="{{ route('admin.quizzes.delete', $quiz) }}" method="POST" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-600 hover:underline text-sm" onclick="return confirm('Supprimer cette question ?')">
                            <i class="fas fa-trash"></i>
                        </button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="4" class="px-6 py-8 text-center text-gray-400">
                    <i class="fas fa-inbox text-3xl mb-2 block"></i>
                    Aucune question pour ce cours.
                    <a href="{{ route('admin.quizzes.create', $course) }}" class="text-accent block mt-2">Ajouter une question →</a>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-6">
    <a href="{{ route('admin.courses') }}" class="text-gray-500 hover:text-accent">
        <i class="fas fa-arrow-left mr-1"></i> Retour aux cours
    </a>
</div>
@endsection