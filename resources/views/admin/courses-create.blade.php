@extends('layouts.app')

@section('content')
<div class="bg-white rounded-2xl shadow-md p-6">
    <h1 class="text-2xl font-bold text-primary flex items-center mb-6">
        <i class="fas fa-plus-circle text-accent mr-3"></i>
        Nouveau cours
    </h1>

    <form method="POST" action="{{ route('admin.courses.store') }}">
        @csrf
        <div class="grid grid-cols-1 gap-6">
            <div>
                <label class="block text-gray-700 mb-2">Titre du cours</label>
                <input type="text" name="title" class="w-full border rounded-xl px-4 py-2 focus:outline-none focus:ring-2 focus:ring-accent" required>
            </div>

            <div>
                <label class="block text-gray-700 mb-2">Description</label>
                <textarea name="description" rows="3" class="w-full border rounded-xl px-4 py-2 focus:outline-none focus:ring-2 focus:ring-accent" required></textarea>
            </div>

            <div>
                <label class="block text-gray-700 mb-2">Contenu</label>
                <textarea name="content" rows="6" class="w-full border rounded-xl px-4 py-2 focus:outline-none focus:ring-2 focus:ring-accent" required></textarea>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-gray-700 mb-2">Niveau</label>
                    <select name="level" class="w-full border rounded-xl px-4 py-2">
                        <option value="débutant">Débutant</option>
                        <option value="intermédiaire">Intermédiaire</option>
                        <option value="avancé">Avancé</option>
                    </select>
                </div>
                <div>
                    <label class="block text-gray-700 mb-2">Durée (minutes)</label>
                    <input type="number" name="duration" class="w-full border rounded-xl px-4 py-2">
                </div>
            </div>

            <div class="flex justify-end gap-3">
                <a href="{{ route('admin.courses') }}" class="px-5 py-2 border rounded-xl hover:bg-gray-50">Annuler</a>
                <button type="submit" class="bg-accent text-white px-5 py-2 rounded-xl hover:bg-accent/80">Créer le cours</button>
            </div>
        </div>
    </form>
</div>
@endsection