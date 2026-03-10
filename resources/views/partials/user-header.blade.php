<!DOCTYPE html>
<html lang="en" x-data="{ sidebarOpen: false }">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>My Account | ShortletPro</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        [x-cloak] { display: none !important; }
        /* Hide scrollbar for Chrome, Safari and Opera */
        .scrollbar-hide::-webkit-scrollbar { display: none; }
        /* Hide scrollbar for IE, Edge and Firefox */
        .scrollbar-hide { -ms-overflow-style: none;  scrollbar-width: none; }
    </style>
</head>
<body class="bg-[#F8F9FB] text-[#1A1D1F] antialiased">
    <div class="flex min-h-screen">
        
        <!-- SIDEBAR PARTIAL -->
        @include('partials.sidebar-user')

        <!-- MAIN CONTENT AREA (Offset by lg:ml-72 for desktop sidebar) -->
        <main class="flex-1 min-w-0 overflow-x-hidden lg:ml-72">
            
            <!-- TOP NAVBAR (Visible on all screens) -->
            <header class="flex items-center justify-between p-4 lg:p-10 pb-0">
                <div class="flex items-center gap-4">
                    <!-- Hamburger Toggle Button (Mobile Only) -->
                    <button @click="sidebarOpen = true" class="lg:hidden p-2.5 bg-white rounded-xl shadow-sm text-slate-600 focus:outline-none border border-slate-100 active:scale-95 transition">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"></path>
                        </svg>
                    </button>
                    
                    <h2 class="hidden md:block font-black text-slate-400 uppercase tracking-[0.2em] text-[10px]">ShortletPro Dashboard</h2>
                </div>

                <div class="flex items-center gap-4">
                    <div class="hidden sm:flex flex-col text-right">
                        <p class="text-xs font-black text-[#1A2B3C]">{{ Auth::user()->name }}</p>
                        <p class="text-[9px] font-bold text-slate-400 uppercase">Guest</p>
                    </div>
                    <img src="https://ui-avatars.com/api/?name={{ Auth::user()->name }}&background=F0F3F6&color=1A2B3C" class="w-10 h-10 rounded-full border-2 border-white shadow-sm">
                </div>
            </header>