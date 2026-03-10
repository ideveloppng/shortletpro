<!DOCTYPE html>
<html lang="en" x-data="{ sidebarOpen: false }">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>StayManager | Super Admin</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        body { font-family: 'Inter', sans-serif; }
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="bg-[#F9FAFB] text-[#111827] antialiased">

    <div class="flex min-h-screen">
        
        <!-- SIDEBAR PARTIAL -->
        @include('partials.sidebar-admin')

        <!-- MAIN AREA (Offset by lg:ml-64 for fixed sidebar) -->
        <main class="flex-1 lg:ml-64 w-full min-h-screen flex flex-col">
            
            <!-- TOP NAVBAR -->
            <nav class="h-20 bg-white border-b border-slate-200 sticky top-0 z-30 px-4 md:px-8 flex items-center justify-between">
                <div class="flex items-center gap-4">
                    <button @click="sidebarOpen = true" class="lg:hidden p-2 text-slate-600 bg-slate-100 rounded-lg">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"></path></svg>
                    </button>
                    <h2 class="font-bold text-slate-400 uppercase tracking-widest text-[10px] hidden sm:block">StayManager / Platform Control</h2>
                </div>

                <div class="flex items-center gap-3">
                    <div class="text-right hidden sm:block">
                        <p class="text-sm font-bold text-slate-900 leading-none mb-1">{{ Auth::user()->name }}</p>
                        <p class="text-[10px] text-slate-400 font-bold uppercase tracking-tight">Super Admin</p>
                    </div>
                    <div class="w-10 h-10 rounded-full bg-[#2ECC71] flex items-center justify-center text-white font-bold text-sm border-2 border-white shadow-sm">
                        {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
                    </div>
                </div>
            </nav>

            <!-- Content Wrapper -->
            <div class="p-6 md:p-10 max-w-[1600px] w-full mx-auto">