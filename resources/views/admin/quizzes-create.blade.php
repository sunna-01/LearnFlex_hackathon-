@extends('layouts.app')

@section('content')
<div class="bg-white rounded-2xl shadow-md p-6">
    <h1 class="text-2xl font-bold text-primary flex items-center mb-6">
        <i class="fas fa-plus-circle text-accent mr-3"></i>
        Nouvelle question pour : {{ $course->title }}
    </h1>

    <form method="POST" action="{{ route('admin.quizzes.store', $course) }}">
        @csrf
        <div class="grid grid-cols-1 gap-6">
            <div>
                <label class="block text-gray-700 mb-2">Question</label>
                <textarea name="question" rows="3" class="w-full border rounded-xl px-4 py-2 focus:outline-none focus:ring-2 focus:ring-accent" required></textarea>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-gray-700 mb-2">Option A</label>
                    <input type="text" name="option_a" class="w-full border rounded-xl px-4 py-2" required>
                </div>
                <div>
                    <label class="block text-gray-700 mb-2">Option B</label>
                    <input type="text" name="option_b" class="w-full border rounded-xl px-4 py-2" required>
                </div>
                <div>
                    <label class="block text-gray-700 mb-2">Option C</label>
                    <input type="text" name="option_c" class="w-full border rounded-xl px-4 py-2" required>
                </div>
                <div>
                    <label class="block text-gray-700 mb-2">Option D</label>
                    <input type="text" name="option_d" class="w-full border rounded-xl px-4 py-2" required>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-gray-700 mb-2">Bonne réponse</label>
                    <select name="correct_answer" class="w-full border rounded-xl px-4 py-2">
                        <option value="a">A</option>
                        <option value="b">B</option>
                        <option value="c">C</option>
                        <option value="d">D</option>
                    </select>
                </div>
                <div>
                    <label class="block text-gray-700 mb-2">Points</label>
                    <input type="number" name="points" value="10" class="w-full border rounded-xl px-4 py-2" required>
                </div>
            </div>

            <div class="flex justify-end gap-3">
                <a href="{{ route('admin.quizzes', $course) }}" class="px-5 py-2 border rounded-xl hover:bg-gray-50">Annuler</a>
                <button type="submit" class="bg-accent text-white px-5 py-2 rounded-xl hover:bg-accent/80">Créer la question</button>
            </div>
        </div>
    </form>
</div>
@endsection