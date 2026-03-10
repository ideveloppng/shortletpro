<!-- MOBILE SIDEBAR OVERLAY (Darkens the screen when sidebar is open) -->
<div x-show="sidebarOpen" 
     x-transition:enter="transition-opacity ease-linear duration-300"
     x-transition:enter-start="opacity-0"
     x-transition:enter-end="opacity-100"
     x-transition:leave="transition-opacity ease-linear duration-300"
     x-transition:leave-start="opacity-100"
     x-transition:leave-end="opacity-0"
     class="fixed inset-0 bg-slate-900/60 z-40 lg:hidden" 
     @click="sidebarOpen = false" x-cloak></div>

<!-- SIDEBAR CONTAINER -->
<aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'" 
       class="fixed inset-y-0 left-0 w-72 bg-white border-r border-slate-100 flex flex-col z-50 transition-transform duration-300 ease-in-out lg:translate-x-0 h-screen shadow-2xl lg:shadow-none">
    
    <!-- Branding Section -->
    <div class="p-8 flex items-center justify-between shrink-0">
        <div class="flex items-center gap-3">
            <div class="bg-[#1A2B3C] p-2 rounded-lg text-white shadow-lg shadow-blue-900/20">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-10V4m-5 4h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M15 14h.01M12 17h.01M15 17h.01"></path>
                </svg>
            </div>
            <span class="text-xl font-extrabold tracking-tighter uppercase text-[#1A2B3C]">ShortletPro</span>
        </div>
        <!-- Close Button (Visible only on Mobile) -->
        <button @click="sidebarOpen = false" class="lg:hidden p-2 text-slate-400 hover:text-rose-500 transition-colors">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
            </svg>
        </button>
    </div>

    <!-- Navigation Links -->
    <nav class="flex-1 px-4 space-y-2 overflow-y-auto pt-4">
        <a href="{{ route('user.dashboard') }}" 
           class="flex items-center gap-3 px-4 py-3 rounded-xl font-bold transition {{ request()->routeIs('user.dashboard') ? 'bg-slate-100 text-[#1A2B3C]' : 'text-slate-500 hover:bg-slate-50' }}">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
            My Trips
        </a>

        <a href="{{ route('properties') }}" 
           class="flex items-center gap-3 px-4 py-3 text-slate-500 hover:bg-slate-50 rounded-xl font-semibold transition">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
            Find a Stay
        </a>

        <a href="{{ route('user.support') }}" 
           class="flex items-center gap-3 px-4 py-3 rounded-xl font-semibold transition {{ request()->routeIs('user.support') ? 'bg-slate-100 text-[#1A2B3C]' : 'text-slate-500 hover:bg-slate-50' }}">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
            Help & Support
        </a>
    </nav>

    <!-- Bottom Profile & Logout Section -->
    <div class="p-4 mt-auto border-t border-slate-100 bg-white">
        <div class="flex items-center gap-3 bg-slate-50 p-3 rounded-2xl mb-3 shadow-inner">
            <img src="https://ui-avatars.com/api/?name={{ Auth::user()->name }}&background=1A2B3C&color=fff" class="w-10 h-10 rounded-full border-2 border-white shadow-sm">
            <div class="overflow-hidden">
                <p class="text-xs font-bold truncate text-[#1A2B3C]">{{ Auth::user()->name }}</p>
                <p class="text-[9px] text-slate-400 font-bold uppercase tracking-widest leading-none mt-1">Guest Account</p>
            </div>
        </div>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="w-full flex items-center gap-3 px-4 py-3 text-rose-500 hover:bg-rose-50 rounded-xl font-bold transition group">
                <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                </svg>
                Sign Out
            </button>
        </form>
    </div>
</aside>