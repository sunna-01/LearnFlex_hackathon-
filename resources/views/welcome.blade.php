<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LearnFlex - Plateforme E-learning</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700&display=swap" rel="stylesheet">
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
                    }
                }
            }
        }
    </script>
</head>
<body class="font-sans">

<!-- Navbar -->
<nav class="bg-primary shadow-lg fixed w-full top-0 z-50">
    <div class="container mx-auto px-6 py-4 flex justify-between items-center">
        <div class="flex items-center space-x-2">
            <i class="fas fa-graduation-cap text-accent text-xl"></i>
            <span class="text-white text-xl font-bold">LearnFlex</span>
        </div>
        <div class="space-x-4">
            @guest
                <a href="{{ route('login') }}" class="text-white/80 hover:text-white transition">Connexion</a>
                <a href="{{ route('register') }}" class="bg-accent text-white px-5 py-2 rounded-lg hover:bg-accent/80 transition">Inscription</a>
            @endguest
            @auth
                <a href="{{ route('dashboard') }}" class="bg-accent text-white px-5 py-2 rounded-lg hover:bg-accent/80 transition">
                    Tableau de bord
                </a>
            @endauth
        </div>
    </div>
</nav>

<!-- Hero Section -->
<section class="bg-gradient-to-br from-primary via-secondary to-primary min-h-screen flex items-center pt-20">
    <div class="container mx-auto px-6 py-20 text-center">
        <div class="max-w-3xl mx-auto">
            <div class="inline-block p-3 bg-white/10 rounded-full mb-6">
                <i class="fas fa-chalkboard-user text-3xl text-accent"></i>
            </div>
            <h1 class="text-5xl md:text-6xl font-bold text-white mb-6">
                Apprenez <span class="text-accent">partout</span>,<br>à tout moment
            </h1>
            <p class="text-xl text-white/80 mb-10">
                LearnFlex est une plateforme e-learning gratuite, accessible même avec une connexion faible.
                Quiz interactifs, points, badges et entraide.
            </p>
            @guest
                <a href="{{ route('register') }}" class="inline-flex items-center bg-accent text-white px-8 py-4 rounded-xl text-lg font-semibold hover:bg-accent/80 transition shadow-xl">
                    Commencer gratuitement
                    <i class="fas fa-arrow-right ml-3"></i>
                </a>
            @endguest
        </div>
    </div>
</section>

<!-- Features -->
<section class="py-20 bg-white">
    <div class="container mx-auto px-6">
        <h2 class="text-3xl font-bold text-primary text-center mb-12">Pourquoi LearnFlex ?</h2>
        <div class="grid md:grid-cols-3 gap-8">
            <div class="text-center p-6">
                <div class="w-16 h-16 bg-accent/10 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-wifi text-2xl text-accent"></i>
                </div>
                <h3 class="text-xl font-semibold text-primary mb-2">Connexion faible</h3>
                <p class="text-gray-600">Contenu léger, synchronisation locale, pas de vidéo obligatoire.</p>
            </div>
            <div class="text-center p-6">
                <div class="w-16 h-16 bg-accent/10 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-gamepad text-2xl text-accent"></i>
                </div>
                <h3 class="text-xl font-semibold text-primary mb-2">Gamification</h3>
                <p class="text-gray-600">Points, badges, classement pour rester motivé.</p>
            </div>
            <div class="text-center p-6">
                <div class="w-16 h-16 bg-accent/10 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-comments text-2xl text-accent"></i>
                </div>
                <h3 class="text-xl font-semibold text-primary mb-2">Entraide</h3>
                <p class="text-gray-600">Forum pour poser des questions et aider les autres.</p>
            </div>
        </div>
    </div>
</section>

<div class="bg-white rounded-xl shadow-md p-6 mt-6 text-center">
    <h3 class="font-bold text-primary mb-3">Accéder à LearnFlex sur mobile</h3>
    <img src="https://api.qrserver.com/v1/create-qr-code/?size=150x150&data={{ urlencode(url('/')) }}" alt="QR Code" class="mx-auto">
    <p class="text-gray-500 text-sm mt-3">Scannez ce QR code avec votre téléphone</p>
</div>

<!-- Footer -->
<footer class="bg-primary text-white/60 py-8 text-center text-sm">
    © 2026 LearnFlex - Hackathon D-CLIC Togo
</footer>

</body>
</html>