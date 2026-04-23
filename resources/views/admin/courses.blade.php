@extends('layouts.app')

@section('content')
<div class="bg-white rounded-2xl shadow-md p-6 mb-8">
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold text-primary flex items-center">
                <i class="fas fa-book-open text-accent mr-3"></i>
                Gestion des cours
            </h1>
            <p class="text-gray-500 mt-1">Ajouter, modifier ou supprimer des cours.</p>
        </div>
        <a href="{{ route('admin.courses.create') }}" class="bg-accent text-white px-5 py-2 rounded-lg hover:bg-accent/80 transition">
            <i class="fas fa-plus mr-2"></i> Nouveau cours
        </a>
    </div>
</div>

<div class="bg-white rounded-2xl shadow-md overflow-hidden">
    <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Titre</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Niveau</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Durée</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Auteur</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-200">
            @foreach($courses as $course)
            <tr class="hover:bg-gray-50">
                <td class="px-6 py-4 font-medium text-gray-900">{{ $course->title }}</td>
                <td class="px-6 py-4">
                    <span class="px-2 py-1 text-xs rounded-full bg-blue-100 text-blue-700">{{ $course->level }}</span>
                </td>
                <td class="px-6 py-4 text-gray-600">{{ $course->duration ?? '-' }} min</td>
                <td class="px-6 py-4 text-gray-600">{{ $course->author ?? '-' }}</td>
                <td class="px-6 py-4 space-x-2">
                    <a href="{{ route('admin.quizzes', $course) }}" class="text-accent hover:underline text-sm">
                        <i class="fas fa-question-circle"></i> Quiz
                    </a>
                    <a href="{{ route('admin.courses.edit', $course) }}" class="text-yellow-600 hover:underline text-sm">
                        <i class="fas fa-edit"></i>
                    </a>
                    <form action="{{ route('admin.courses.delete', $course) }}" method="POST" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-600 hover:underline text-sm" onclick="return confirm('Supprimer ce cours ?')">
                            <i class="fas fa-trash"></i>
                        </button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<div class="mt-6">
    {{ $courses->links() }}
</div>
@endsection