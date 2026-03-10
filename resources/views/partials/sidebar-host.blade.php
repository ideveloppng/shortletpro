<div x-show="sidebarOpen" x-transition.opacity @click="sidebarOpen = false" class="fixed inset-0 bg-slate-900/60 z-40 lg:hidden" x-cloak></div>

<aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'" 
       class="fixed inset-y-0 left-0 w-72 bg-white border-r border-slate-100 flex flex-col z-50 transition-transform duration-300 ease-in-out lg:translate-x-0 lg:fixed h-screen">
    
    <div class="p-8 flex items-center justify-between shrink-0">
        <div class="flex items-center gap-3">
            <div class="bg-[#1A2B3C] p-2 rounded-lg text-white">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-10V4m-5 4h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M15 14h.01M12 17h.01M15 17h.01"></path></svg>
            </div>
            <span class="text-xl font-extrabold tracking-tighter uppercase text-[#1A2B3C]">ShortletPro</span>
        </div>
        <button @click="sidebarOpen = false" class="lg:hidden text-slate-400"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M6 18L18 6M6 6l12 12"></path></svg></button>
    </div>

    <nav class="flex-1 px-4 space-y-2 overflow-y-auto pt-4">
        <a href="{{ route('host.dashboard') }}" class="flex items-center gap-3 px-4 py-3 {{ request()->routeIs('host.dashboard') ? 'bg-[#F0F3F6] text-[#1A1D1F]' : 'text-slate-500 hover:bg-slate-50' }} rounded-xl font-bold transition">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
            Dashboard
        </a>
        <a href="{{ route('host.apartments.index') }}" class="flex items-center gap-3 px-4 py-3 {{ request()->routeIs('host.apartments.*') ? 'bg-[#F0F3F6] text-[#1A1D1F]' : 'text-slate-500 hover:bg-slate-50' }} rounded-xl font-semibold transition">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
            My Properties
        </a>
        <a href="{{ route('host.bookings.index') }}" class="flex items-center gap-3 px-4 py-3 {{ request()->routeIs('host.bookings.*') ? 'bg-[#F0F3F6] text-[#1A1D1F]' : 'text-slate-500 hover:bg-slate-50' }} rounded-xl font-semibold transition">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"></path></svg>
            Guests List
        </a>
        <a href="{{ route('host.disputes.index') }}" class="flex items-center gap-3 px-4 py-3 {{ request()->routeIs('host.disputes.*') ? 'bg-[#F0F3F6] text-[#1A1D1F]' : 'text-slate-500 hover:bg-slate-50' }} rounded-xl font-semibold transition">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
            Disputes
        </a>
    </nav>

    <div class="p-4 mt-auto border-t border-slate-100 bg-white">
        <div class="flex items-center gap-3 bg-[#F8F9FB] p-3 rounded-2xl mb-3 shadow-inner">
            <img src="https://ui-avatars.com/api/?name={{ Auth::user()->name }}&background=1A2B3C&color=fff" class="w-10 h-10 rounded-full border-2 border-white shadow-sm">
            <div class="overflow-hidden">
                <p class="text-xs font-bold truncate">{{ Auth::user()->name }}</p>
                <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest">Host Partner</p>
            </div>
        </div>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="w-full flex items-center gap-3 px-4 py-3 text-red-500 hover:bg-red-50 rounded-xl font-bold transition group">
                <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                Sign Out
            </button>
        </form>
    </div>
</aside>