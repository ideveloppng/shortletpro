<div x-show="sidebarOpen" x-transition.opacity @click="sidebarOpen = false" class="fixed inset-0 bg-slate-900/50 z-40 lg:hidden" x-cloak></div>

<aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'" 
       class="fixed inset-y-0 left-0 w-64 bg-[#1A2B3C] text-white flex flex-col z-50 transition-transform duration-300 ease-in-out lg:translate-x-0 h-screen shadow-2xl">
    
    <div class="p-6 flex items-center justify-between border-b border-slate-700/50">
        <div class="flex items-center gap-3">
            <div class="bg-white p-1.5 rounded-lg text-[#1A2B3C]">
                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-10V4m-5 4h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M15 14h.01M12 17h.01M15 17h.01"></path></svg>
            </div>
            <span class="text-xl font-bold tracking-tight">ShortletPro</span>
        </div>
        <button @click="sidebarOpen = false" class="lg:hidden text-slate-400"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M6 18L18 6M6 6l12 12"></path></svg></button>
    </div>

    <nav class="flex-1 px-4 py-6 space-y-1 overflow-y-auto">
        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl font-medium transition {{ request()->routeIs('admin.dashboard') ? 'bg-[#2D3F50] text-white' : 'text-slate-400 hover:bg-[#2D3F50] hover:text-white' }}">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
            Dashboard
        </a>
        <a href="{{ route('admin.users.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl font-medium transition {{ request()->routeIs('admin.users.*') ? 'bg-[#2D3F50] text-white' : 'text-slate-400 hover:bg-[#2D3F50] hover:text-white' }}">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
            Users / Hosts
        </a>
        <a href="{{ route('admin.apartments.all') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl transition {{ request()->routeIs('admin.apartments.*') ? 'bg-[#2D3F50] text-white' : 'text-slate-400 hover:bg-[#2D3F50] hover:text-white' }}">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
            Properties
        </a>
        <a href="{{ route('admin.financials.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl transition {{ request()->routeIs('admin.financials.*') ? 'bg-[#2D3F50] text-white' : 'text-slate-400 hover:bg-[#2D3F50] hover:text-white' }}">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M15 14h.01M12 17h.01M15 17h.01"></path></svg>
            Financial Oversight
        </a>
        <a href="{{ route('admin.disputes.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl transition {{ request()->routeIs('admin.disputes.*') ? 'bg-[#2D3F50] text-white' : 'text-slate-400 hover:bg-[#2D3F50] hover:text-white' }}">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
            Mediations
        </a>
    </nav>

    <div class="p-4 border-t border-slate-700/50 bg-[#2D3F50]/20">
        <div class="p-4 bg-[#2D3F50] rounded-2xl">
            <p class="text-[10px] uppercase font-black text-slate-400 mb-1 tracking-widest">Platform Tier</p>
            <p class="text-sm font-bold mb-3 text-white">Enterprise PRO</p>
            <div class="w-full bg-slate-600 rounded-full h-1.5 mb-2 shadow-inner">
                <div class="bg-[#2ECC71] h-1.5 rounded-full shadow-[0_0_10px_rgba(46,204,113,0.4)]" style="width: 82%"></div>
            </div>
        </div>
    </div>
</aside>