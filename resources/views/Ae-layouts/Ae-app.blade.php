<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Event Planner')</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link
        href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Playfair+Display:wght@700&display=swap"
        rel="stylesheet">

    <style>
        :root {
            --navy: #112A46;
            --sky: #ACC8E5;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f8fafc;
            color: var(--navy);
            opacity: 0;
            transition: opacity 0.3s ease-in;
        }

        .display-font {
            font-family: 'Playfair Display', serif;
        }

        .navbar-floating {
            margin: 1rem auto;
            max-width: 95%;
            border-radius: 1.5rem;
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(172, 200, 229, 0.3);
            transition: all 0.3s ease;
        }

        .btn-signature {
            background-color: var(--navy);
            color: white;
            padding: 0.75rem 1.5rem;
            border-radius: 1rem;
            font-weight: 700;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            border: 2px solid var(--navy);
        }

        .btn-signature:hover {
            background-color: transparent;
            color: var(--navy);
            transform: scale(1.02);
        }

        .notification-dot {
            position: absolute;
            top: -2px;
            right: -8px;
            width: 8px;
            height: 8px;
            background-color: var(--sky);
            border-radius: 50%;
            box-shadow: 0 0 10px var(--sky);
        }

        .dropdown-card {
            transform-origin: top right;
            transform: scale(0.95);
            opacity: 0;
            visibility: hidden;
            transition: all 0.2s ease;
        }

        .group:hover .dropdown-card {
            transform: scale(1);
            opacity: 1;
            visibility: visible;
        }
    </style>
</head>

<body class="flex flex-col min-h-screen">

    <header class="fixed top-0 left-0 right-0 z-50">
        <nav class="navbar-floating px-6 lg:px-10 py-4 shadow-sm">
            <div class="flex justify-between items-center">
                <a href="{{ route('Ae.events.index') }}" class="flex items-center gap-3 group">
                    <div
                        class="w-12 h-12 bg-[#112A46] rounded-xl flex items-center justify-center transition-transform group-hover:rotate-12">
                        <i class="fas fa-star text-[#ACC8E5] text-xl"></i>
                    </div>
                    <div>
                        <span class="block font-black text-lg leading-none tracking-tighter uppercase">Event</span>
                        <span
                            class="block text-[10px] font-bold text-[#ACC8E5] tracking-[0.3em] uppercase">Planner</span>
                    </div>
                </a>

                <div class="hidden lg:flex items-center gap-10">
                    <a href="{{ route('Ae.events.index') }}"
                        class="text-sm font-bold hover:text-[#ACC8E5] transition uppercase tracking-widest">Accueil</a>
                    @auth
                        @if (auth()->user()->isAdmin())
                            <a href="{{ route('Ae.admin.dashboard') }}"
                                class="text-sm font-bold text-indigo-600 hover:opacity-70 transition uppercase tracking-widest">Administration</a>
                        @else
                            <a href="{{ route('Ae.user.registrations') }}"
                                class="relative text-sm font-bold hover:text-[#ACC8E5] transition uppercase tracking-widest">
                                Mes Billets
                                @if (isset($registrationsCount) && $registrationsCount > 0)
                                    <span class="notification-dot"></span>
                                @endif
                            </a>
                        @endif
                    @endauth
                </div>

                <div class="flex items-center gap-6">
                    @guest
                        <a href="{{ route('Ae.login') }}"
                            class="text-sm font-black uppercase hover:text-[#ACC8E5] transition">Se connecter</a>
                        <a href="{{ route('Ae.register') }}"
                            class="btn-signature text-xs uppercase tracking-widest">S'inscrire</a>
                    @else
                        <div class="relative group">
                            <button
                                class="flex items-center gap-4 bg-[#f8fafc] p-1.5 pr-5 rounded-2xl border border-gray-100 hover:border-[#ACC8E5] transition-all">
                                <div
                                    class="w-10 h-10 bg-[#112A46] text-[#ACC8E5] rounded-xl flex items-center justify-center font-bold">
                                    {{ substr(auth()->user()->name, 0, 1) }}
                                </div>
                                <span class="text-sm font-black tracking-tight uppercase">{{ auth()->user()->name }}</span>
                                <i class="fas fa-chevron-down text-[10px] opacity-30"></i>
                            </button>

                            <div
                                class="dropdown-card absolute right-0 mt-4 w-56 bg-white rounded-3xl shadow-2xl border border-gray-50 p-2">
                                <a href="{{ route('Ae.user.registrations') }}"
                                    class="flex items-center gap-3 px-4 py-4 rounded-2xl hover:bg-[#f8fafc] transition text-sm font-bold">
                                    <i class="fas fa-ticket-alt text-[#ACC8E5]"></i> Mon Espace
                                </a>
                                <div class="h-px bg-gray-50 mx-4 my-1"></div>
                                <form method="POST" action="{{ route('Ae.logout') }}">
                                    @csrf
                                    <button type="submit"
                                        class="w-full flex items-center gap-3 px-4 py-4 rounded-2xl hover:bg-red-50 text-red-500 transition text-sm font-bold text-left">
                                        <i class="fas fa-sign-out-alt"></i> Déconnexion
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endguest
                </div>
            </div>
        </nav>
    </header>

    <main class="flex-grow pt-32">
        @if (session('success') || session('error'))
            <div class="max-w-7xl mx-auto px-6 mb-8">
                <div
                    class="inline-flex items-center gap-4 {{ session('success') ? 'bg-emerald-50 text-emerald-700 border-emerald-100' : 'bg-red-50 text-red-700 border-red-100' }} border px-6 py-4 rounded-2xl shadow-sm">
                    <i class="fas {{ session('success') ? 'fa-check-circle' : 'fa-exclamation-triangle' }}"></i>
                    <p class="text-sm font-bold uppercase tracking-wide">{{ session('success') ?? session('error') }}
                    </p>
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="bg-[#112A46] text-white pt-24 pb-12 mt-20 rounded-t-[3rem] lg:rounded-t-[5rem] overflow-hidden">
        <div class="max-w-7xl mx-auto px-8 lg:px-12">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-16 mb-20">
                <div class="lg:col-span-5 space-y-8">
                    <h2 class="display-font text-5xl lg:text-6xl mb-8 leading-tight tracking-tighter font-black">
                        Créez des souvenirs,<br>
                        <span class="text-[#ACC8E5] relative inline-block">
                            pas juste des plans.
                            <svg class="absolute -bottom-2 left-0 w-full h-2 text-indigo-500/40" viewBox="0 0 100 10"
                                preserveAspectRatio="none">
                                <path d="M0 5 Q 25 0 50 5 T 100 5" fill="none" stroke="currentColor"
                                    stroke-width="2" />
                            </svg>
                        </span>
                    </h2>

                    <div class="flex flex-wrap gap-4">
                        <a href="https://www.facebook.com/aziz.essid.503" target="_blank"
                            class="group relative w-14 h-14 rounded-2xl border border-white/10 flex items-center justify-center transition-all duration-500 hover:border-blue-500 hover:-translate-y-2 overflow-hidden">
                            <div
                                class="absolute inset-0 bg-[#1877F2] opacity-0 group-hover:opacity-100 transition-opacity duration-500">
                            </div>
                            <i
                                class="fab fa-facebook-f text-xl relative z-10 group-hover:scale-110 transition-transform"></i>
                        </a>
                        <a href="https://www.instagram.com/azyyz.essid/" target="_blank"
                            class="group relative w-14 h-14 rounded-2xl border border-white/10 flex items-center justify-center transition-all duration-500 hover:border-pink-500 hover:-translate-y-2 overflow-hidden">
                            <div
                                class="absolute inset-0 bg-gradient-to-tr from-[#f9ce34] via-[#ee2a7b] to-[#6228d7] opacity-0 group-hover:opacity-100 transition-opacity duration-500">
                            </div>
                            <i
                                class="fab fa-instagram text-xl relative z-10 group-hover:scale-110 transition-transform"></i>
                        </a>
                        <a href="https://x.com/AzizEssid16" target="_blank"
                            class="group relative w-14 h-14 rounded-2xl border border-white/10 flex items-center justify-center transition-all duration-500 hover:border-gray-400 hover:-translate-y-2 overflow-hidden">
                            <div
                                class="absolute inset-0 bg-black opacity-0 group-hover:opacity-100 transition-opacity duration-500">
                            </div>
                            <i
                                class="fab fa-x-twitter text-xl relative z-10 group-hover:scale-110 transition-transform"></i>
                        </a>
                        <a href="https://wa.me/21625659965" target="_blank"
                            class="group relative w-14 h-14 rounded-2xl border border-white/10 flex items-center justify-center transition-all duration-500 hover:border-green-400 hover:-translate-y-2 overflow-hidden">
                            <div
                                class="absolute inset-0 bg-[#25D366] opacity-0 group-hover:opacity-100 transition-opacity duration-500">
                            </div>
                            <i
                                class="fab fa-whatsapp text-xl relative z-10 group-hover:scale-110 transition-transform"></i>
                        </a>
                    </div>
                </div>

                <div class="lg:col-span-3">
                    <p class="text-[10px] font-black uppercase tracking-[0.3em] text-[#ACC8E5] mb-8 opacity-70">
                        Navigation</p>
                    <ul class="space-y-5">
                        <li><a href="{{ route('Ae.events.index') }}"
                                class="group flex items-center text-lg font-bold transition-all"><span
                                    class="w-0 group-hover:w-6 h-[2px] bg-indigo-400 mr-0 group-hover:mr-3 transition-all"></span>Événements</a>
                        </li>
                     
                    </ul>
                </div>

                <div class="lg:col-span-4">
                    <p class="text-[10px] font-black uppercase tracking-[0.3em] text-[#ACC8E5] mb-8 opacity-70">Contact
                        Direct</p>
                    <button onclick="toggleContactModal()"
                        class="text-2xl font-bold text-white hover:text-indigo-300 transition-colors block mb-4">azizessid60@gmail.com</button>
                    <a href="tel:+21625659965"
                        class="flex items-center gap-4 text-white/50 font-medium text-lg hover:text-green-400 transition-colors">
                        <div
                            class="w-10 h-10 rounded-xl bg-white/5 flex items-center justify-center group-hover:bg-green-500/20 transition-all">
                            <i class="fas fa-phone-alt text-sm"></i>
                        </div>
                        <span>+216 25 659 965</span>
                    </a>
                </div>
            </div>

            <div
                class="flex flex-col md:flex-row justify-between items-center pt-10 border-t border-white/10 text-[10px] font-black uppercase tracking-widest text-white/20">
                <p>© {{ date('Y') }} Event Planner — Tous droits réservés</p>
                <p>Designed by <span class="text-white/40">Aziz Essid</span></p>
            </div>
        </div>
    </footer>

    <div id="contactModal"
        class="fixed inset-0 z-[100] hidden items-center justify-center p-4 bg-[#112A46]/90 backdrop-blur-md transition-all duration-300">
        <div id="modalContent"
            class="bg-white w-full max-w-lg rounded-[2.5rem] p-8 md:p-10 shadow-2xl transform scale-95 opacity-0 transition-all duration-300">
            <div class="flex justify-between items-center mb-8">
                <h3 class="text-2xl font-black text-[#112A46]">Nouveau <span class="text-indigo-500">Message</span>
                </h3>
                <button onclick="toggleContactModal()"
                    class="w-10 h-10 rounded-full bg-gray-100 flex items-center justify-center text-gray-400 hover:bg-red-500 hover:text-white transition-all"><i
                        class="fas fa-times"></i></button>
            </div>
            <form action="{{ route('contact.send') }}" method="POST" class="space-y-5">
                @csrf
                <div>
                    <label class="block text-[10px] font-black uppercase tracking-widest text-gray-400 mb-2">Votre
                        Email</label>
                    <input type="email" required name="email" placeholder="votre@email.com"
                        class="w-full px-6 py-4 bg-gray-50 border-none rounded-2xl focus:ring-2 focus:ring-indigo-500 font-bold text-[#112A46]">
                </div>
                <div>
                    <label
                        class="block text-[10px] font-black uppercase tracking-widest text-gray-400 mb-2">Message</label>
                    <textarea required name="message" rows="4" placeholder="Comment pouvons-nous vous aider ?"
                        class="w-full px-6 py-4 bg-gray-50 border-none rounded-2xl focus:ring-2 focus:ring-indigo-500 font-medium text-[#112A46]"></textarea>
                </div>
                <button type="submit"
                    class="w-full py-5 bg-[#112A46] text-white rounded-2xl font-black uppercase tracking-[0.2em] shadow-lg hover:bg-indigo-600 transition-all">Envoyer
                    le message</button>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            document.body.style.opacity = 1;
            window.addEventListener('scroll', () => {
                const nav = document.querySelector('.navbar-floating');
                if (window.scrollY > 20) {
                    nav.style.transform = 'translateY(-5px) scale(0.98)';
                    nav.style.background = 'rgba(255, 255, 255, 0.95)';
                } else {
                    nav.style.transform = 'translateY(0) scale(1)';
                    nav.style.background = 'rgba(255, 255, 255, 0.85)';
                }
            });
        });

        function toggleContactModal() {
            const modal = document.getElementById('contactModal');
            const content = document.getElementById('modalContent');
            if (modal.classList.contains('hidden')) {
                modal.classList.replace('hidden', 'flex');
                setTimeout(() => {
                    content.classList.replace('opacity-0', 'opacity-100');
                    content.classList.replace('scale-95', 'scale-100');
                }, 10);
            } else {
                content.classList.replace('opacity-100', 'opacity-0');
                content.classList.replace('scale-100', 'scale-95');
                setTimeout(() => modal.classList.replace('flex', 'hidden'), 300);
            }
        }

        window.onclick = (e) => {
            const modal = document.getElementById('contactModal');
            if (e.target == modal) toggleContactModal();
        }
    </script>
</body>

</html>
