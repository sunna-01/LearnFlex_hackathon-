<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>LearnFlex - Plateforme E-learning</title>
    
    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700&display=swap" rel="stylesheet">
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        'sans': ['Inter', 'sans-serif'],
                    },
                    colors: {
                        primary: '#1E3A5F',
                        secondary: '#2E5A88',
                        accent: '#3498DB',
                        success: '#27AE60',
                        warning: '#F39C12',
                        danger: '#E74C3C',
                    }
                }
            }
        }
    </script>
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 font-sans">

<!-- Bandeaux hors-ligne -->
<div id="offline-banner" class="hidden bg-orange-500 text-white text-center py-2 text-sm fixed top-0 left-0 right-0 z-50">
    <i class="fas fa-wifi mr-2"></i> Connexion faible ou absente. Vos réponses seront sauvegardées localement.
</div>
<div id="online-banner" class="hidden bg-green-500 text-white text-center py-2 text-sm fixed top-0 left-0 right-0 z-50">
    <i class="fas fa-check-circle mr-2"></i> Connexion rétablie. Synchronisation en cours...
</div>

<!-- Bouton menu mobile -->
<button id="menuBtn" class="fixed top-4 left-4 z-50 md:hidden bg-primary text-white p-2 rounded-lg shadow-lg">
    <i class="fas fa-bars text-xl"></i>
</button>

<div class="flex min-h-screen">
    <!-- Sidebar -->
    <aside id="sidebar" class="w-64 md:w-80 bg-primary text-white flex flex-col fixed h-full overflow-y-auto shadow-xl transform -translate-x-full md:translate-x-0 transition-transform duration-300 z-40">
        <!-- Logo -->
        <div class="p-4 md:p-6 border-b border-white/10">
            <div class="flex items-center justify-center space-x-2">
                <i class="fas fa-graduation-cap text-2xl text-accent"></i>
                <span class="text-xl font-bold">LearnFlex</span>
            </div>
            <p class="text-center text-white/60 text-xs md:text-sm mt-2">Apprendre partout, à tout moment</p>
        </div>

        <!-- Navigation -->
        <nav class="flex-1 px-3 md:px-4 py-4 md:py-6 space-y-1">
            @auth
                <a href="{{ route('dashboard') }}" class="flex items-center px-3 md:px-4 py-2 md:py-3 rounded-lg transition-all duration-200 {{ request()->routeIs('dashboard') ? 'bg-secondary text-white' : 'text-white/70 hover:bg-white/10 hover:text-white' }}">
                    <i class="fas fa-tachometer-alt w-5 mr-3 text-accent"></i>
                    <span class="text-sm md:text-base">Tableau de bord</span>
                </a>

                <a href="{{ route('courses.index') }}" class="flex items-center px-3 md:px-4 py-2 md:py-3 rounded-lg transition-all duration-200 {{ request()->routeIs('courses.*') ? 'bg-secondary text-white' : 'text-white/70 hover:bg-white/10 hover:text-white' }}">
                    <i class="fas fa-book-open w-5 mr-3 text-accent"></i>
                    <span class="text-sm md:text-base">Mes cours</span>
                </a>

                <a href="{{ route('badges.index') }}" class="flex items-center px-3 md:px-4 py-2 md:py-3 rounded-lg transition-all duration-200 {{ request()->routeIs('badges.*') ? 'bg-secondary text-white' : 'text-white/70 hover:bg-white/10 hover:text-white' }}">
                    <i class="fas fa-medal w-5 mr-3 text-accent"></i>
                    <span class="text-sm md:text-base">Mes badges</span>
                </a>

                <a href="{{ route('stats.index') }}" class="flex items-center px-3 md:px-4 py-2 md:py-3 rounded-lg transition-all duration-200 {{ request()->routeIs('stats.*') ? 'bg-secondary text-white' : 'text-white/70 hover:bg-white/10 hover:text-white' }}">
                    <i class="fas fa-chart-line w-5 mr-3 text-accent"></i>
                    <span class="text-sm md:text-base">Statistiques</span>
                </a>

                <a href="{{ route('forum.index') }}" class="flex items-center px-3 md:px-4 py-2 md:py-3 rounded-lg transition-all duration-200 {{ request()->routeIs('forum.*') ? 'bg-secondary text-white' : 'text-white/70 hover:bg-white/10 hover:text-white' }}">
                    <i class="fas fa-users w-5 mr-3 text-accent"></i>
                    <span class="text-sm md:text-base">Communauté</span>
                </a>
             @if(Auth::user() && Auth::user()->is_admin)
                <div class="border-t border-white/10 my-3"></div>
                <a href="{{ route('admin.dashboard') }}" class="flex items-center px-3 md:px-4 py-2 md:py-3 rounded-lg transition-all duration-200 {{ request()->routeIs('admin.dashboard') ? 'bg-secondary text-white' : 'text-white/70 hover:bg-white/10 hover:text-white' }}">
                    <i class="fas fa-shield-alt w-5 mr-3 text-accent"></i>
                    <span class="text-sm md:text-base">Administration</span>
                </a>
                <a href="{{ route('admin.courses') }}" class="flex items-center px-3 md:px-4 py-2 md:py-3 rounded-lg transition-all duration-200 {{ request()->routeIs('admin.courses') ? 'bg-secondary text-white' : 'text-white/70 hover:bg-white/10 hover:text-white' }}">
                    <i class="fas fa-book-open w-5 mr-3 text-accent"></i>
                    <span class="text-sm md:text-base">Gérer les cours</span>
                </a>
                <a href="{{ route('admin.badges') }}" class="flex items-center px-3 md:px-4 py-2 md:py-3 rounded-lg transition-all duration-200 {{ request()->routeIs('admin.badges') ? 'bg-secondary text-white' : 'text-white/70 hover:bg-white/10 hover:text-white' }}">
                    <i class="fas fa-medal w-5 mr-3 text-accent"></i>
                    <span class="text-sm md:text-base">Gérer les badges</span>
                </a>
                <a href="{{ route('admin.users') }}" class="flex items-center px-3 md:px-4 py-2 md:py-3 rounded-lg transition-all duration-200 {{ request()->routeIs('admin.users') ? 'bg-secondary text-white' : 'text-white/70 hover:bg-white/10 hover:text-white' }}">
                    <i class="fas fa-users w-5 mr-3 text-accent"></i>
                    <span class="text-sm md:text-base">Gérer les utilisateurs</span>
                </a>
                <a href="{{ route('admin.forum') }}" class="flex items-center px-3 md:px-4 py-2 md:py-3 rounded-lg transition-all duration-200 {{ request()->routeIs('admin.forum') ? 'bg-secondary text-white' : 'text-white/70 hover:bg-white/10 hover:text-white' }}">
                    <i class="fas fa-comments w-5 mr-3 text-accent"></i>
                    <span class="text-sm md:text-base">Gérer le forum</span>
                </a>
            @endif
    
            @endauth

            @guest
                <a href="{{ route('login') }}" class="flex items-center px-3 md:px-4 py-2 md:py-3 rounded-lg transition-all duration-200 text-white/70 hover:bg-white/10 hover:text-white">
                    <i class="fas fa-sign-in-alt w-5 mr-3 text-accent"></i>
                    <span>Connexion</span>
                </a>
                <a href="{{ route('register') }}" class="flex items-center px-3 md:px-4 py-2 md:py-3 rounded-lg transition-all duration-200 text-white/70 hover:bg-white/10 hover:text-white">
                    <i class="fas fa-user-plus w-5 mr-3 text-accent"></i>
                    <span>Inscription</span>
                </a>
            @endguest
        </nav>

        <!-- Footer sidebar avec profil -->
        @auth
            <div class="p-3 md:p-4 border-t border-white/10">
                <div class="flex items-center space-x-3 mb-3">
                    <div class="w-8 h-8 md:w-10 md:h-10 rounded-full bg-accent flex items-center justify-center">
                        <i class="fas fa-user text-white text-sm md:text-base"></i>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-white font-medium text-sm md:text-base truncate">{{ Auth::user()->name }}</p>
                        <p class="text-white/50 text-xs truncate">{{ Auth::user()->email }}</p>
                    </div>
                </div>
                <div class="flex items-center justify-between text-xs md:text-sm mb-2">
                    <span class="text-white/60">Points</span>
                    <span class="text-accent font-bold">{{ Auth::user()->points }}</span>
                </div>
                <div class="flex items-center justify-between text-xs md:text-sm mb-3">
                    <span class="text-white/60">Badges</span>
                    <span class="text-accent font-bold">{{ Auth::user()->badges_count }}</span>
                </div>
                <form method="POST" action="{{ route('logout') }}" class="mt-4">
                    @csrf
                    <button type="submit" class="flex items-center justify-center w-full px-3 py-2 rounded-lg bg-white/5 text-white/70 hover:bg-danger hover:text-white transition-all duration-200 text-sm">
                        <i class="fas fa-sign-out-alt mr-2"></i>
                        Déconnexion
                    </button>
                </form>
            </div>
        @endauth
    </aside>

    <!-- Main Content -->
    <main class="flex-1 md:ml-80 overflow-y-auto bg-gray-50 min-h-screen">
        <div class="px-3 md:px-8 py-4 md:py-6 pt-16 md:pt-6">
            <!-- Messages flash -->
            @if(session('success'))
                <div class="mb-4 md:mb-6 bg-success/10 border-l-4 border-success text-success p-3 md:p-4 rounded-lg flex items-center text-sm md:text-base">
                    <i class="fas fa-check-circle mr-3"></i>
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="mb-4 md:mb-6 bg-danger/10 border-l-4 border-danger text-danger p-3 md:p-4 rounded-lg flex items-center text-sm md:text-base">
                    <i class="fas fa-exclamation-circle mr-3"></i>
                    {{ session('error') }}
                </div>
            @endif

            @if(session('info'))
                <div class="mb-4 md:mb-6 bg-info/10 border-l-4 border-info text-info p-3 md:p-4 rounded-lg flex items-center text-sm md:text-base">
                    <i class="fas fa-info-circle mr-3"></i>
                    {{ session('info') }}
                </div>
            @endif

            @yield('content')
        </div>
    </main>
</div>

<script>
    // Menu mobile toggle
    const menuBtn = document.getElementById('menuBtn');
    const sidebar = document.getElementById('sidebar');
    if (menuBtn) {
        menuBtn.addEventListener('click', () => {
            sidebar.classList.toggle('-translate-x-full');
        });
        // Fermer le menu en cliquant à l'extérieur (mobile)
        document.addEventListener('click', function(event) {
            if (window.innerWidth < 768) {
                const isClickInside = sidebar.contains(event.target) || menuBtn.contains(event.target);
                if (!isClickInside && !sidebar.classList.contains('-translate-x-full')) {
                    sidebar.classList.add('-translate-x-full');
                }
            }
        });
    }

    // Détection de connexion
    function updateConnectionStatus() {
        const offlineBanner = document.getElementById('offline-banner');
        const onlineBanner = document.getElementById('online-banner');
        
        if (!navigator.onLine) {
            if (offlineBanner) {
                offlineBanner.classList.remove('hidden');
                setTimeout(() => { offlineBanner.classList.add('hidden'); }, 3000);
            }
            saveProgressLocally();
        } else {
            if (onlineBanner) {
                onlineBanner.classList.remove('hidden');
                setTimeout(() => { onlineBanner.classList.add('hidden'); }, 2000);
            }
            syncLocalProgress();
        }
    }

    function saveProgressLocally() {
        const currentCourseId = document.querySelector('meta[name="course-id"]')?.content;
        const currentAnswer = document.querySelector('input[type="radio"]:checked')?.value;
        
        if (currentCourseId && currentAnswer) {
            let localProgress = JSON.parse(localStorage.getItem('quiz_progress') || '{}');
            localProgress[currentCourseId] = {
                answer: currentAnswer,
                timestamp: new Date().toISOString()
            };
            localStorage.setItem('quiz_progress', JSON.stringify(localProgress));
        }
    }

    async function syncLocalProgress() {
        const localProgress = JSON.parse(localStorage.getItem('quiz_progress') || '{}');
        if (Object.keys(localProgress).length > 0) {
            console.log('Synchronisation des données locales...', localProgress);
        }
    }

    window.addEventListener('online', updateConnectionStatus);
    window.addEventListener('offline', updateConnectionStatus);
    
    document.addEventListener('DOMContentLoaded', function() {
        if (!navigator.onLine) {
            const offlineBanner = document.getElementById('offline-banner');
            if (offlineBanner) {
                offlineBanner.classList.remove('hidden');
                setTimeout(() => { offlineBanner.classList.add('hidden'); }, 3000);
            }
        }
    });
</script>
</body>
</html>