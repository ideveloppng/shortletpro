@include('partials.header')

<!-- HERO SECTION -->
<div class="relative py-24 px-4 bg-[#1A2B3C] overflow-hidden">
    <img src="https://images.unsplash.com/photo-1723392979563-8ac752dba0c2?q=80&w=1470&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D" class="absolute inset-0 w-full h-full object-cover opacity-20">
    <div class="relative max-w-7xl mx-auto text-center">
        <h1 class="text-4xl md:text-6xl font-black text-white tracking-tighter mb-4">Transparent Pricing</h1>
        <p class="text-slate-400 text-lg max-w-xl mx-auto font-medium">Everything you need to know about our marketplace fees and subscription plans.</p>
    </div>
</div>

<!-- COMING SOON ALERT -->
<section class="max-w-4xl mx-auto px-4 py-24">
    <div class="bg-white rounded-[50px] p-16 text-center border border-slate-100 shadow-2xl shadow-slate-200/50 relative overflow-hidden">
        <div class="w-20 h-20 bg-emerald-50 text-[#2ECC71] rounded-3xl flex items-center justify-center mx-auto mb-8 animate-bounce-slow">
            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
        </div>
        <span class="inline-block px-4 py-1.5 bg-emerald-50 text-[#2ECC71] rounded-full text-xs font-black uppercase tracking-widest mb-6">Marketplace Update</span>
        <h2 class="text-4xl font-black text-[#1A2B3C] mb-6">Plans are Coming Soon</h2>
        <p class="text-slate-500 text-lg leading-relaxed max-w-md mx-auto mb-10">We are currently in a limited-access beta. For early-bird property managers, we are offering 0% commission for the first 3 months.</p>
        <button class="bg-[#1A2B3C] text-white px-12 py-5 rounded-[25px] font-black uppercase text-xs tracking-widest hover:bg-black transition shadow-xl">Join the Waitlist</button>
    </div>
</section>

@include('partials.footer')