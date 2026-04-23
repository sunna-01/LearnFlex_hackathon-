@extends('layouts.app')

@section('content')
<div class="bg-white rounded-2xl shadow-md p-6 mb-8">
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold text-primary flex items-center">
                <i class="fas fa-medal text-accent mr-3"></i>
                Gestion des badges
            </h1>
            <p class="text-gray-500 mt-1">Ajouter ou supprimer des badges.</p>
        </div>
    </div>
</div>

<!-- Formulaire d'ajout -->
<div class="bg-white rounded-2xl shadow-md p-6 mb-8">
    <h3 class="font-semibold text-primary mb-4 flex items-center">
        <i class="fas fa-plus-circle text-accent mr-2"></i>
        Ajouter un badge
    </h3>
    <form method="POST" action="{{ route('admin.badges.store') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4">
        @csrf
        <input type="text" name="name" placeholder="Nom du badge" class="border rounded-xl px-4 py-2" required>
        <input type="text" name="description" placeholder="Description" class="border rounded-xl px-4 py-2" required>
        <input type="number" name="required_points" placeholder="Points requis" class="border rounded-xl px-4 py-2" required>
        <button type="submit" class="bg-accent text-white px-5 py-2 rounded-xl hover:bg-accent/80">
            <i class="fas fa-save mr-1"></i> Ajouter
        </button>
    </form>
</div>

<!-- Liste des badges -->
<div class="bg-white rounded-2xl shadow-md overflow-hidden">
    <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nom</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Description</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Points requis</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-200">
            @foreach($badges as $badge)
            <tr class="hover:bg-gray-50">
                <td class="px-6 py-4 font-medium text-gray-900">
                    <i class="fas fa-award text-yellow-500 mr-2"></i>
                    {{ $badge->name }}
                </td>
                <td class="px-6 py-4 text-gray-600">{{ $badge->description }}</td>
                <td class="px-6 py-4 text-gray-600">{{ $badge->required_points }} pts</td>
                <td class="px-6 py-4">
                    <form action="{{ route('admin.badges.delete', $badge) }}" method="POST" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-600 hover:underline text-sm" onclick="return confirm('Supprimer ce badge ?')">
                            <i class="fas fa-trash"></i> Supprimer
                        </button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<div class="mt-6">
    <a href="{{ route('admin.dashboard') }}" class="text-gray-500 hover:text-accent">
        <i class="fas fa-arrow-left mr-1"></i> Retour au dashboard
    </a>
</div>
@endsection