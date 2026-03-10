@include('partials.header')

<!-- HERO SECTION -->
<div class="relative py-24 px-4 bg-slate-900 overflow-hidden">
    <img src="https://images.unsplash.com/photo-1534536281715-e28d76689b4d?auto=format&fit=crop&w=1600&q=80" class="absolute inset-0 w-full h-full object-cover opacity-40">
    <div class="relative max-w-7xl mx-auto text-center lg:text-left">
        <h1 class="text-4xl md:text-6xl font-black text-white tracking-tighter mb-4">Support Center</h1>
        <p class="text-slate-300 text-lg max-w-xl font-medium">Having trouble? Our technical team is standing by to help you resolve any issues.</p>
    </div>
</div>

<!-- CONTACT SECTION -->
<section class="max-w-7xl mx-auto px-4 py-24">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-20 items-center">
        <div>
            <h2 class="text-4xl font-black text-[#1A2B3C] tracking-tighter mb-8 leading-tight">StaySync is here <br>to support your stay.</h2>
            
            <div class="space-y-10">
                <div class="flex items-start gap-6">
                    <div class="w-12 h-12 bg-slate-50 rounded-2xl flex items-center justify-center shrink-0">📍</div>
                    <div>
                        <p class="text-xs font-black text-slate-400 uppercase tracking-widest mb-1">Our Office</p>
                        <p class="font-bold text-slate-900">12 Luxe Heights, Victoria Island, Lagos, Nigeria.</p>
                    </div>
                </div>

                <div class="flex items-start gap-6">
                    <div class="w-12 h-12 bg-slate-50 rounded-2xl flex items-center justify-center shrink-0">📧</div>
                    <div>
                        <p class="text-xs font-black text-slate-400 uppercase tracking-widest mb-1">Email Support</p>
                        <p class="font-bold text-slate-900">staysync@codecraftprojects.com</p>
                    </div>
                </div>

                <div class="flex items-start gap-6">
                    <div class="w-12 h-12 bg-slate-50 rounded-2xl flex items-center justify-center shrink-0">📞</div>
                    <div>
                        <p class="text-xs font-black text-slate-400 uppercase tracking-widest mb-1">Call Center</p>
                        <p class="font-bold text-slate-900">+234 (0) 800-STAY-SYNC</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- CONTACT FORM (Visual only) -->
        <div class="bg-white rounded-[50px] p-10 border border-slate-100 shadow-2xl">
            <h3 class="text-xl font-bold mb-8">Send us a direct message</h3>
            <div class="space-y-4">
                <input type="text" placeholder="Your Full Name" class="w-full bg-slate-50 border-none rounded-2xl px-6 py-4 font-bold text-sm">
                <input type="email" placeholder="Your Email Address" class="w-full bg-slate-50 border-none rounded-2xl px-6 py-4 font-bold text-sm">
                <textarea rows="4" placeholder="How can we help?" class="w-full bg-slate-50 border-none rounded-2xl px-6 py-4 font-bold text-sm"></textarea>
                <button class="w-full bg-[#2ECC71] text-white py-5 rounded-2xl font-black uppercase text-xs tracking-widest hover:bg-emerald-600 transition">SendMessage</button>
            </div>
        </div>
    </div>
</section>

@include('partials.footer')