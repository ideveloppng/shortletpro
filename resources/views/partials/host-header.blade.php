<!DOCTYPE html>
<html lang="en" x-data="{ sidebarOpen: false }">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Host Dashboard | ShortletPro</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="bg-[#F8F9FB] text-[#1A1D1F] antialiased">

    <div class="flex min-h-screen">
        
        <!-- SIDEBAR PARTIAL -->
        @include('partials.sidebar-host')

        <!-- MAIN CONTENT AREA (Offset by lg:ml-72 for desktop) -->
        <main class="flex-1 min-w-0 overflow-x-hidden lg:ml-72">
            
            <!-- REFINED TOP NAVBAR -->
            <header class="flex items-center justify-between p-4 lg:px-10 lg:py-8 bg-white/50 backdrop-blur-md sticky top-0 z-30 border-b border-slate-100 lg:border-none lg:bg-transparent">
                
                <!-- LEFT GROUP: Hamburger & Search -->
                <div class="flex items-center gap-4">
                    <!-- Hamburger (Far Left on Mobile) -->
                    <button @click="sidebarOpen = true" class="lg:hidden p-2.5 bg-white rounded-xl shadow-sm text-slate-600 border border-slate-100 active:scale-95 transition">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"></path>
                        </svg>
                    </button>
                    
                    <!-- Search Bar (Hidden on Mobile, Visible on Tablet+) -->
                    <div class="relative hidden sm:block w-64 lg:w-96">
                        <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-slate-400">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                        </span>
                        <input type="text" placeholder="Search..." class="w-full pl-12 pr-4 py-3 bg-white border-none rounded-2xl shadow-sm focus:ring-2 focus:ring-[#1A2B3C] transition text-sm">
                    </div>
                </div>
                
                <!-- RIGHT GROUP: User Profile (Far Right) -->
                <div class="flex items-center gap-3">
                    <div class="hidden md:flex flex-col text-right mr-1">
                        <span class="text-sm font-black text-[#1A2B3C] leading-tight">{{ Auth::user()->name }}</span>
                        <span class="text-[9px] text-slate-400 font-bold uppercase tracking-widest">Host Partner</span>
                    </div>
                    
                    <!-- User Initials / Avatar -->
                    <div class="w-10 h-10 rounded-full bg-[#1A2B3C] flex items-center justify-center text-white font-bold text-xs border-2 border-white shadow-sm ring-4 ring-slate-100">
                        {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
                    </div>
                </div>
            </header>

            <!-- Page Content Starts Here -->
            <div class="px-4 lg:px-10 pb-10 mt-6">