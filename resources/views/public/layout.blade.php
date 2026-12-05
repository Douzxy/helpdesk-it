<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-50">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Helpdesk IT')</title>
    <link rel="icon" href="{{ asset('assets/img/profile/logo-humas-it.png') }}">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Plus Jakarta Sans', 'Inter', -apple-system, 'BlinkMacSystemFont', 'Segoe UI', 'Roboto', 'sans-serif'],
                        viga: ['Viga', 'sans-serif'],
                        mono: ['JetBrains Mono', 'Fira Code', 'monospace'],
                    },
                    colors: {
                        brand: {
                            50: '#f0fdfa',
                            100: '#ccfbf1',
                            200: '#99f6e4',
                            300: '#5eead4',
                            400: '#2dd4bf',
                            500: '#14b8a6',
                            600: '#0d9488',
                            700: '#0f766e',
                            800: '#115e59',
                            900: '#134e4a',
                            950: '#042f2e',
                        }
                    }
                }
            }
        }
    </script>

    <!-- Google Fonts: Plus Jakarta Sans, Viga & JetBrains Mono -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Viga&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>
        body {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
            background-color: #f8fafc;
            color: #0f172a;
        }

        .font-viga, .heading-font {
            font-family: 'Viga', sans-serif !important;
            letter-spacing: -0.01em;
        }

        /* Enforce Brand Primary Teal Palette across all browsers */
        :root {
            --brand-50: #f0fdfa;
            --brand-100: #ccfbf1;
            --brand-200: #99f6e4;
            --brand-500: #14b8a6;
            --brand-600: #0d9488;
            --brand-700: #0f766e;
        }

        .bg-brand-50 { background-color: #f0fdfa !important; }
        .bg-brand-100 { background-color: #ccfbf1 !important; }
        .bg-brand-200 { background-color: #99f6e4 !important; }
        .bg-brand-500 { background-color: #14b8a6 !important; }
        .bg-brand-600, .btn-brand-primary {
            background-color: #0d9488 !important;
            color: #ffffff !important;
        }
        .bg-brand-700 { background-color: #0f766e !important; color: #ffffff !important; }

        .hover\:bg-brand-700:hover, .btn-brand-primary:hover {
            background-color: #0f766e !important;
            color: #ffffff !important;
        }
        .hover\:bg-brand-600:hover { background-color: #0d9488 !important; }
        .hover\:bg-brand-50:hover { background-color: #f0fdfa !important; }

        .text-brand-500 { color: #14b8a6 !important; }
        .text-brand-600 { color: #0d9488 !important; }
        .text-brand-700 { color: #0f766e !important; }
        .text-brand-800 { color: #115e59 !important; }
        .hover\:text-brand-600:hover { color: #0d9488 !important; }
        .hover\:text-brand-700:hover { color: #0f766e !important; }

        .border-brand-200 { border-color: #99f6e4 !important; }
        .border-brand-300 { border-color: #5eead4 !important; }
        .border-brand-600 { border-color: #0d9488 !important; }

        /* Smooth Interactive Selection Cards */
        .petugas-card {
            transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .petugas-card.active-selected {
            border-color: #0d9488 !important;
            background-color: #f0fdfa !important;
            box-shadow: 0 0 0 1.5px #0d9488, 0 4px 14px -2px rgba(13, 148, 136, 0.15) !important;
        }
        .petugas-card.is-recommended {
            border-color: #f59e0b !important;
            background-color: #fffbeb !important;
            box-shadow: 0 0 0 1px #f59e0b, 0 4px 12px -2px rgba(245, 158, 11, 0.15) !important;
        }
        .petugas-card.is-recommended.active-selected {
            border-color: #0d9488 !important;
            background-color: #f0fdfa !important;
            box-shadow: 0 0 0 2px #0d9488, 0 4px 16px -2px rgba(13, 148, 136, 0.2) !important;
        }

        /* Ensure all form inputs and textareas always have dark readable text */
        input:not([type="checkbox"]):not([type="radio"]):not([type="hidden"]), textarea, select {
            color: #0f172a !important;
        }

        /* High-contrast, brand-aligned selection styling across all elements & form inputs */
        ::selection {
            background-color: #99f6e4 !important;
            color: #134e4a !important;
        }
        ::-moz-selection {
            background-color: #99f6e4 !important;
            color: #134e4a !important;
        }
        *::selection {
            background-color: #99f6e4 !important;
            color: #134e4a !important;
        }
        *::-moz-selection {
            background-color: #99f6e4 !important;
            color: #134e4a !important;
        }
        input::selection, textarea::selection {
            background-color: #99f6e4 !important;
            color: #134e4a !important;
        }

        /* Subtle scrollbars */
        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }
        ::-webkit-scrollbar-track {
            background: #f1f5f9;
        }
        ::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 9999px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }
    </style>
    @stack('styles')
</head>

<body class="min-h-full flex flex-col bg-slate-50 text-slate-800 antialiased">

    <!-- Top Navigation Bar (Filament Minimalist Style) -->
    <header class="bg-white/95 backdrop-blur-md sticky top-0 z-40 border-b border-slate-200/80">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">

                <!-- Brand Logo & Title with Font Viga -->
                <div class="flex items-center gap-3">
                    <a href="{{ route('public.home') }}" class="flex items-center gap-2.5 group">
                        <img class="h-9 w-auto object-contain transition group-hover:opacity-90" src="{{ asset('assets/img/profile/logo-humas-it.png') }}" alt="Helpdesk IT">
                        <div class="flex flex-col">
                            <div class="flex items-center gap-1.5">
                                <span class="font-viga text-slate-900 text-base sm:text-lg tracking-tight leading-tight">Helpdesk IT</span>
                            </div>
                            <span class="text-[11px] text-slate-500 font-medium leading-tight hidden sm:block">IT Support Portal</span>
                        </div>
                    </a>
                </div>

                <!-- Desktop Navigation (Separate Dedicated Pages) -->
                <nav class="hidden md:flex items-center gap-1">
                    <a href="{{ route('public.home') }}" class="px-3 py-1.5 rounded-xl text-xs font-semibold transition {{ request()->routeIs('public.home') ? 'bg-brand-50 text-brand-700 font-bold border border-brand-200' : 'text-slate-600 hover:text-brand-600 hover:bg-slate-50' }}">
                        Beranda
                    </a>
                    <a href="{{ route('public.track') }}" class="px-3 py-1.5 rounded-xl text-xs font-semibold transition {{ request()->routeIs('public.track') ? 'bg-brand-50 text-brand-700 font-bold border border-brand-200' : 'text-slate-600 hover:text-brand-600 hover:bg-slate-50' }}">
                        Lacak Tiket
                    </a>
                    <a href="{{ route('public.activity') }}" class="px-3 py-1.5 rounded-xl text-xs font-semibold transition {{ request()->routeIs('public.activity') ? 'bg-brand-50 text-brand-700 font-bold border border-brand-200' : 'text-slate-600 hover:text-brand-600 hover:bg-slate-50' }}">
                        Aktivitas Petugas
                    </a>
                    <a href="{{ route('public.team') }}" class="px-3 py-1.5 rounded-xl text-xs font-semibold transition {{ request()->routeIs('public.team') ? 'bg-brand-50 text-brand-700 font-bold border border-brand-200' : 'text-slate-600 hover:text-brand-600 hover:bg-slate-50' }}">
                        Tim IT
                    </a>

                    <div class="h-4 w-px bg-slate-200 mx-2"></div>

                    <!-- Create Ticket Action Button (Brand Primary Teal) -->
                    <a href="{{ route('public.form') }}" style="background-color: #0d9488 !important; color: #ffffff !important;" class="btn-brand-primary inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-bold text-white shadow-sm transition font-viga">
                        <i class="fas fa-plus text-[10px]"></i>
                        <span>Buat Pengaduan</span>
                    </a>

                    <!-- Admin Link -->
                    <a href="{{ url('/admin/login') }}" class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg text-xs font-medium text-slate-400 hover:text-slate-700 hover:bg-slate-50 transition ml-1" title="Login Petugas IT">
                        <i class="fas fa-lock text-[10px]"></i>
                        <span>Admin</span>
                    </a>
                </nav>

                <!-- Mobile Action & Menu Toggle -->
                <div class="flex items-center gap-2 md:hidden">
                    <a href="{{ route('public.form') }}" style="background-color: #0d9488 !important; color: #ffffff !important;" class="btn-brand-primary inline-flex items-center gap-1 px-3 py-1.5 rounded-xl text-xs font-bold text-white shadow-sm transition font-viga">
                        <i class="fas fa-plus text-[10px]"></i>
                        <span>Lapor</span>
                    </a>

                    <button
                        type="button"
                        id="mobileMenuBtn"
                        aria-label="Toggle menu navigasi"
                        class="p-2 rounded-lg text-slate-500 hover:text-slate-900 hover:bg-slate-100 transition border border-slate-200">
                        <i id="menuIcon" class="fas fa-bars text-sm"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Dropdown Menu -->
        <div id="mobileMenu" class="hidden md:hidden border-t border-slate-200 bg-white px-4 py-3 space-y-1 shadow-md">
            <a href="{{ route('public.home') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-xs font-semibold {{ request()->routeIs('public.home') ? 'bg-brand-50 text-brand-700' : 'text-slate-700 hover:bg-slate-50' }}">
                <i class="fas fa-home w-4 text-brand-500"></i>
                <span>Beranda</span>
            </a>
            <a href="{{ route('public.track') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-xs font-semibold {{ request()->routeIs('public.track') ? 'bg-brand-50 text-brand-700' : 'text-slate-700 hover:bg-slate-50' }}">
                <i class="fas fa-search w-4 text-brand-500"></i>
                <span>Lacak Status Tiket</span>
            </a>
            <a href="{{ route('public.activity') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-xs font-semibold {{ request()->routeIs('public.activity') ? 'bg-brand-50 text-brand-700' : 'text-slate-700 hover:bg-slate-50' }}">
                <i class="fas fa-tasks w-4 text-brand-500"></i>
                <span>Aktivitas Petugas</span>
            </a>
            <a href="{{ route('public.team') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-xs font-semibold {{ request()->routeIs('public.team') ? 'bg-brand-50 text-brand-700' : 'text-slate-700 hover:bg-slate-50' }}">
                <i class="fas fa-users w-4 text-brand-500"></i>
                <span>Direktori Tim IT</span>
            </a>
            <div class="pt-2 border-t border-slate-100">
                <a href="{{ route('public.form') }}" class="flex items-center justify-center gap-1.5 w-full py-2.5 rounded-lg text-xs font-bold text-white bg-brand-600 hover:bg-brand-700 shadow-sm">
                    <i class="fas fa-plus text-[10px]"></i>
                    <span>Buat Pengaduan Baru</span>
                </a>
            </div>
            <div class="pt-1 text-center">
                <a href="{{ url('/admin/login') }}" class="text-[11px] font-medium text-slate-400 hover:text-slate-600 inline-flex items-center gap-1 py-1">
                    <i class="fas fa-lock text-[9px]"></i>
                    <span>Login Petugas IT (Panel Admin)</span>
                </a>
            </div>
        </div>
    </header>

    <!-- Main Page Content -->
    <div class="flex-1">
        @yield('content')
    </div>

    <!-- Minimalist Footer -->
    <footer class="bg-white border-t border-slate-200 py-6 text-xs text-slate-500 mt-auto">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-3 text-center sm:text-left">
            <div class="flex items-center gap-2">
                <span>&copy; {{ date('Y') }} Helpdesk IT.</span>
                <span class="text-slate-300">|</span>
                <span class="text-slate-400">Helpdesk IT & Infrastruktur</span>
            </div>
            <div class="flex items-center gap-4 text-[11px] text-slate-400">
                <a href="{{ route('public.home') }}" class="hover:text-brand-600 transition">Beranda</a>
                <span>&bull;</span>
                <a href="{{ route('public.track') }}" class="hover:text-brand-600 transition">Lacak Tiket</a>
                <span>&bull;</span>
                <a href="{{ route('public.activity') }}" class="hover:text-brand-600 transition">Aktivitas Petugas</a>
                <span>&bull;</span>
                <a href="{{ route('public.team') }}" class="hover:text-brand-600 transition">Tim IT</a>
                <span>&bull;</span>
                <a href="{{ url('/admin/login') }}" class="hover:text-brand-600 transition">Login Admin</a>
            </div>
        </div>
    </footer>

    <!-- Mobile Menu Toggle Script -->
    <script>
        const mobileMenuBtn = document.getElementById('mobileMenuBtn');
        const mobileMenu = document.getElementById('mobileMenu');
        const menuIcon = document.getElementById('menuIcon');

        if (mobileMenuBtn && mobileMenu && menuIcon) {
            mobileMenuBtn.addEventListener('click', function() {
                const isHidden = mobileMenu.classList.toggle('hidden');
                if (!isHidden) {
                    menuIcon.classList.remove('fa-bars');
                    menuIcon.classList.add('fa-times');
                } else {
                    menuIcon.classList.remove('fa-times');
                    menuIcon.classList.add('fa-bars');
                }
            });
        }
    </script>
    @stack('scripts')
</body>
</html>
