@extends('layouts.app')

@section('content')
<div class="bg-white rounded-2xl shadow-md p-6 mb-8">
    <div>
        <h1 class="text-2xl font-bold text-primary flex items-center">
            <i class="fas fa-users text-accent mr-3"></i>
            Gestion des utilisateurs
        </h1>
        <p class="text-gray-500 mt-1">Gérer les administrateurs.</p>
    </div>
</div>

<div class="bg-white rounded-2xl shadow-md overflow-hidden">
    <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nom</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Email</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Points</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Badges</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Rôle</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-200">
            @foreach($users as $user)
            <tr class="hover:bg-gray-50">
                <td class="px-6 py-4 font-medium text-gray-900">{{ $user->name }}</td>
                <td class="px-6 py-4 text-gray-600">{{ $user->email }}</td>
                <td class="px-6 py-4 text-gray-600">{{ $user->points }}</td>
                <td class="px-6 py-4 text-gray-600">{{ $user->badges_count }}</td>
                <td class="px-6 py-4">
                    @if($user->is_admin)
                        <span class="px-2 py-1 text-xs rounded-full bg-purple-100 text-purple-700">Admin</span>
                    @else
                        <span class="px-2 py-1 text-xs rounded-full bg-gray-100 text-gray-600">Utilisateur</span>
                    @endif
                </td>
                <td class="px-6 py-4">
                    @if(!$user->is_admin || $user->id != Auth::id())
                        <form action="{{ route('admin.users.make-admin', $user) }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="text-accent hover:underline text-sm">
                                @if($user->is_admin)
                                    <i class="fas fa-user"></i> Retirer admin
                                @else
                                    <i class="fas fa-shield-alt"></i> Promouvoir admin
                                @endif
                            </button>
                        </form>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<div class="mt-6">
    {{ $users->links() }}
</div>

<div class="mt-6">
    <a href="{{ route('admin.dashboard') }}" class="text-gray-500 hover:text-accent">
        <i class="fas fa-arrow-left mr-1"></i> Retour au dashboard
    </a>
</div>
@endsection