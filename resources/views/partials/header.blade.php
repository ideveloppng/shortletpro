<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>ShortletPro - Manage your luxury assets with ease</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        body { font-family: 'Inter', sans-serif; }
        .text-stay-green { color: #2ECC71; }
        .bg-stay-green { background-color: #2ECC71; }
        .bg-stay-navy { background-color: #1A2B3C; }
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="antialiased bg-white" x-data="{ mobileMenuOpen: false }">
    <nav class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 relative z-50">
        <div class="flex items-center justify-between">
            <!-- Logo -->
            <div class="flex items-center gap-2">
                <a href="{{ route('home') }}" class="flex items-center gap-2">
                    <div class="bg-stay-navy p-1.5 rounded-lg">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-10V4m-5 4h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M15 14h.01M12 17h.01M15 17h.01"></path>
                        </svg>
                    </div>
                    <span class="text-xl font-extrabold text-slate-900 tracking-tighter">ShortletPro</span>
                </a>
            </div>
            
            <!-- Desktop Nav Links -->
            <div class="hidden md:flex items-center gap-8 text-sm font-medium">
                <a href="{{ route('features') }}" class="transition-all duration-200 pb-1 border-b-2 {{ request()->routeIs('features') ? 'text-stay-green border-stay-green' : 'text-slate-600 border-transparent hover:text-stay-green' }}">Features</a>
                <a href="{{ route('properties') }}" class="transition-all duration-200 pb-1 border-b-2 {{ (request()->routeIs('properties') || request()->is('apartments*')) ? 'text-stay-green border-stay-green' : 'text-slate-600 border-transparent hover:text-stay-green' }}">Properties</a>
                <a href="{{ route('pricing') }}" class="transition-all duration-200 pb-1 border-b-2 {{ request()->routeIs('pricing') ? 'text-stay-green border-stay-green' : 'text-slate-600 border-transparent hover:text-stay-green' }}">Pricing</a>
                <a href="{{ route('support') }}" class="transition-all duration-200 pb-1 border-b-2 {{ request()->routeIs('support') ? 'text-stay-green border-stay-green' : 'text-slate-600 border-transparent hover:text-stay-green' }}">Support</a>
            </div>

            <!-- Auth Actions -->
            <div class="hidden md:flex items-center gap-4">
                @auth
                    <a href="{{ route('dashboard') }}" class="text-sm font-bold text-slate-700 hover:text-stay-green transition">My Dashboard</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="bg-stay-navy text-white px-5 py-2.5 rounded-xl text-sm font-bold hover:opacity-90 transition">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="text-sm font-semibold text-slate-700">Login</a>
                    <a href="{{ route('register') }}" class="bg-stay-navy text-white px-5 py-2.5 rounded-xl text-sm font-bold hover:opacity-90 transition shadow-lg">Get Started</a>
                @endauth
            </div>

            <!-- Mobile Hamburger -->
            <div class="md:hidden flex items-center">
                <button @click="mobileMenuOpen = !mobileMenuOpen" class="text-slate-600 p-2 bg-slate-50 rounded-lg">
                    <svg x-show="!mobileMenuOpen" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"></path></svg>
                    <svg x-show="mobileMenuOpen" x-cloak class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
        </div>

        <!-- Mobile Menu Dropdown -->
        <div x-show="mobileMenuOpen" x-transition class="md:hidden absolute top-full left-0 w-full bg-white border-b shadow-2xl px-4 py-8 flex flex-col gap-5" x-cloak>
            <a href="{{ route('features') }}" class="text-lg font-bold text-slate-600">Features</a>
            <a href="{{ route('properties') }}" class="text-lg font-bold text-slate-600">Properties</a>
            <a href="{{ route('pricing') }}" class="text-lg font-bold text-slate-600">Pricing</a>
            <a href="{{ route('support') }}" class="text-lg font-bold text-slate-600">Support</a>
            <hr class="border-slate-50">
            @auth
                <a href="{{ route('dashboard') }}" class="text-lg font-bold text-slate-900">Dashboard</a>
            @else
                <a href="{{ route('register') }}" class="w-full text-center bg-stay-navy text-white py-4 rounded-2xl font-bold uppercase text-xs tracking-widest">Get Started</a>
            @endauth
        </div>
    </nav>