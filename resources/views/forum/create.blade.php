@extends('layouts.app')

@section('content')
<div class="bg-white rounded-lg shadow p-6">
    <h1 class="text-2xl font-bold mb-6 flex items-center">
        <i class="fas fa-question-circle text-indigo-600 mr-3"></i>
        Poser une question
    </h1>

    <form method="POST" action="{{ route('forum.store') }}">
        @csrf
        <div class="mb-4">
            <label class="block text-gray-700 mb-2">Titre de la question</label>
            <input type="text" name="title" class="w-full border rounded-lg px-4 py-2" required>
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 mb-2">Cours associé (optionnel)</label>
            <select name="course_id" class="w-full border rounded-lg px-4 py-2">
                <option value="">-- Aucun cours spécifique --</option>
                @foreach($courses as $course)
                    <option value="{{ $course->id }}">{{ $course->title }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 mb-2">Votre question</label>
            <textarea name="content" rows="6" class="w-full border rounded-lg px-4 py-2" required></textarea>
        </div>

        <button type="submit" class="bg-indigo-600 text-white px-6 py-2 rounded-lg hover:bg-indigo-700">
            <i class="fas fa-paper-plane mr-2"></i> Publier la question
        </button>
    </form>
</div>
@endsection