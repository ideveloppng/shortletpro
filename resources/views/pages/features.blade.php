@include('partials.header')

<!-- HERO SECTION -->
<div class="relative py-24 px-4 bg-slate-900 overflow-hidden">
    <img src="https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&w=1600&q=80" class="absolute inset-0 w-full h-full object-cover opacity-40">
    <div class="relative max-w-7xl mx-auto text-center">
        <span class="inline-block px-4 py-1 bg-[#2ECC71] text-[#1A2B3C] rounded-full text-[10px] font-black uppercase tracking-widest mb-6">Built for Excellence</span>
        <h1 class="text-4xl md:text-6xl font-black text-white tracking-tighter mb-6">Revolutionizing <br>Shortlet Management.</h1>
        <p class="text-slate-300 text-lg max-w-2xl mx-auto font-medium">Experience the most advanced features designed specifically for the Nigerian luxury real estate market.</p>
    </div>
</div>

<!-- FEATURES GRID -->
<section class="max-w-7xl mx-auto px-4 py-24">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
        <!-- Feature Item -->
        <div class="p-10 bg-white rounded-[40px] border border-slate-100 shadow-sm hover:shadow-xl transition-all duration-500">
            <div class="w-14 h-14 bg-emerald-50 text-[#2ECC71] rounded-2xl flex items-center justify-center text-2xl mb-8">📅</div>
            <h3 class="text-xl font-bold text-[#1A2B3C] mb-4">iCal Master Sync</h3>
            <p class="text-slate-500 text-sm leading-relaxed">Automatically synchronize your bookings with Airbnb, Booking.com, and VRBO to prevent double bookings instantly.</p>
        </div>

        <div class="p-10 bg-white rounded-[40px] border border-slate-100 shadow-sm hover:shadow-xl transition-all duration-500">
            <div class="w-14 h-14 bg-indigo-50 text-indigo-500 rounded-2xl flex items-center justify-center text-2xl mb-8">🛡️</div>
            <h3 class="text-xl font-bold text-[#1A2B3C] mb-4">Two-Tier Verification</h3>
            <p class="text-slate-500 text-sm leading-relaxed">Every host and every listing is manually reviewed by our security team to ensure the highest quality for guests.</p>
        </div>

        <div class="p-10 bg-white rounded-[40px] border border-slate-100 shadow-sm hover:shadow-xl transition-all duration-500">
            <div class="w-14 h-14 bg-rose-50 text-rose-500 rounded-2xl flex items-center justify-center text-2xl mb-8">⚖️</div>
            <h3 class="text-xl font-bold text-[#1A2B3C] mb-4">Automated Disputes</h3>
            <p class="text-slate-500 text-sm leading-relaxed">Integrated mediation platform allows guests and hosts to resolve issues professionally with admin oversight.</p>
        </div>
    </div>
</section>

@include('partials.footer')