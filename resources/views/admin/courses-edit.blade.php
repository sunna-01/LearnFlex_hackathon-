@extends('layouts.app')

@section('content')
<div class="bg-white rounded-2xl shadow-md p-6">
    <h1 class="text-2xl font-bold text-primary flex items-center mb-6">
        <i class="fas fa-edit text-accent mr-3"></i>
        Modifier le cours
    </h1>

    <form method="POST" action="{{ route('admin.courses.update', $course) }}">
        @csrf
        @method('PUT')
        <div class="grid grid-cols-1 gap-6">
            <div>
                <label class="block text-gray-700 mb-2">Titre</label>
                <input type="text" name="title" value="{{ $course->title }}" class="w-full border rounded-xl px-4 py-2" required>
            </div>

            <div>
                <label class="block text-gray-700 mb-2">Description</label>
                <textarea name="description" rows="3" class="w-full border rounded-xl px-4 py-2" required>{{ $course->description }}</textarea>
            </div>

            <div>
                <label class="block text-gray-700 mb-2">Contenu</label>
                <textarea name="content" rows="6" class="w-full border rounded-xl px-4 py-2" required>{{ $course->content }}</textarea>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-gray-700 mb-2">Niveau</label>
                    <select name="level" class="w-full border rounded-xl px-4 py-2">
                        <option value="débutant" {{ $course->level == 'débutant' ? 'selected' : '' }}>Débutant</option>
                        <option value="intermédiaire" {{ $course->level == 'intermédiaire' ? 'selected' : '' }}>Intermédiaire</option>
                        <option value="avancé" {{ $course->level == 'avancé' ? 'selected' : '' }}>Avancé</option>
                    </select>
                </div>
                <div>
                    <label class="block text-gray-700 mb-2">Durée (minutes)</label>
                    <input type="number" name="duration" value="{{ $course->duration }}" class="w-full border rounded-xl px-4 py-2">
                </div>
            </div>

            <div class="flex justify-end gap-3">
                <a href="{{ route('admin.courses') }}" class="px-5 py-2 border rounded-xl hover:bg-gray-50">Annuler</a>
                <button type="submit" class="bg-accent text-white px-5 py-2 rounded-xl hover:bg-accent/80">Mettre à jour</button>
            </div>
        </div>
    </form>
</div>
@endsection