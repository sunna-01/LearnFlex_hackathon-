<x-guest-layout>
    <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- Name -->
        <div>
            <x-input-label for="name" :value="'Nom complet'" />
            <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <!-- Email Address -->
        <div class="mt-4">
            <x-input-label for="email" :value="'Email'" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <label class="block font-medium text-gray-700 mb-1">Mot de passe</label>
            <div class="password-toggle">
                <input id="password" type="password" name="password" required class="w-full border-gray-300 rounded-lg shadow-sm focus:border-accent focus:ring-accent">
                <button type="button" onclick="togglePassword('password', 'eyeIcon')">
                    <i id="eyeIcon" class="fas fa-eye"></i>
                </button>
            </div>
        </div>

        <!-- Confirm Password -->
        <div class="mt-4">
            <label class="block font-medium text-gray-700 mb-1">Confirmer le mot de passe</label>
            <div class="password-toggle">
                <input id="password_confirmation" type="password" name="password_confirmation" required class="w-full border-gray-300 rounded-lg shadow-sm focus:border-accent focus:ring-accent">
                <button type="button" onclick="togglePassword('password_confirmation', 'eyeIconConfirm')">
                    <i id="eyeIconConfirm" class="fas fa-eye"></i>
                </button>
            </div>
        </div>

        <div class="flex items-center justify-end mt-4">
            <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" href="{{ route('login') }}">
                Déjà inscrit ?
            </a>

            <x-primary-button class="ms-4">
                S'inscrire
            </x-primary-button>
        </div>
    </form>

    <script>
        function togglePassword(inputId, iconId) {
            const input = document.getElementById(inputId);
            const icon = document.getElementById(iconId);
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }
    </script>
</x-guest-layout>