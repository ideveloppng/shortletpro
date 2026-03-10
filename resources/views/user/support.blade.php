@include('partials.user-header')

<div class="p-4 lg:p-10 max-w-5xl mx-auto" x-data="{ activeFaq: null }">
    
    <!-- Hero Section -->
    <div class="mb-12">
        <h1 class="text-4xl font-black text-[#1A2B3C] tracking-tighter mb-2">How can we help?</h1>
        <p class="text-slate-500 font-medium">Search our help center or contact our support team directly.</p>
        
        <!-- Search Bar UI -->
        <div class="mt-8 relative max-w-2xl">
            <span class="absolute inset-y-0 left-0 pl-5 flex items-center text-slate-400">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
            </span>
            <input type="text" placeholder="Search for help (e.g. refunds, check-in)..." 
                   class="w-full pl-12 pr-6 py-5 bg-white border-none rounded-[25px] shadow-sm focus:ring-2 focus:ring-[#2ECC71] transition font-medium text-[#1A2B3C]">
        </div>
    </div>

    <!-- Quick Action Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-16">
        <div class="bg-white p-8 rounded-[40px] border border-slate-100 shadow-sm hover:shadow-md transition group text-center">
            <div class="w-14 h-14 bg-emerald-50 text-[#2ECC71] rounded-3xl flex items-center justify-center mx-auto mb-6 group-hover:scale-110 transition">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path></svg>
            </div>
            <h3 class="font-bold text-[#1A2B3C] mb-2">Live Chat</h3>
            <p class="text-xs text-slate-400 leading-relaxed mb-6">Chat with our team in real-time for urgent help.</p>
            <button class="text-xs font-black text-[#2ECC71] uppercase tracking-widest border-b-2 border-[#2ECC71]">Start Chat</button>
        </div>

        <div class="bg-white p-8 rounded-[40px] border border-slate-100 shadow-sm hover:shadow-md transition group text-center">
            <div class="w-14 h-14 bg-indigo-50 text-indigo-500 rounded-3xl flex items-center justify-center mx-auto mb-6 group-hover:scale-110 transition">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
            </div>
            <h3 class="font-bold text-[#1A2B3C] mb-2">Email Support</h3>
            <p class="text-xs text-slate-400 leading-relaxed mb-6">Typical response time is within 12 hours.</p>
            <a href="mailto:support@staysync.com" class="text-xs font-black text-indigo-500 uppercase tracking-widest border-b-2 border-indigo-500">Send Email</a>
        </div>

        <div class="bg-white p-8 rounded-[40px] border border-slate-100 shadow-sm hover:shadow-md transition group text-center">
            <div class="w-14 h-14 bg-rose-50 text-rose-500 rounded-3xl flex items-center justify-center mx-auto mb-6 group-hover:scale-110 transition">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
            </div>
            <h3 class="font-bold text-[#1A2B3C] mb-2">Safety Center</h3>
            <p class="text-xs text-slate-400 leading-relaxed mb-6">Report suspicious activity or safety concerns.</p>
            <a href="{{ route('user.dashboard') }}" class="text-xs font-black text-rose-500 uppercase tracking-widest border-b-2 border-rose-500">Report Issue</a>
        </div>
    </div>

    <!-- FAQ Section -->
    <div class="max-w-3xl">
        <h2 class="text-2xl font-black text-[#1A2B3C] mb-8 tracking-tighter">Frequently Asked Questions</h2>
        
        <div class="space-y-4">
            <!-- FAQ 1 -->
            <div class="bg-white rounded-3xl border border-slate-100 overflow-hidden">
                <button @click="activeFaq = (activeFaq === 1 ? null : 1)" class="w-full flex items-center justify-between p-6 text-left focus:outline-none transition">
                    <span class="font-bold text-[#1A2B3C]">How do I cancel my booking?</span>
                    <svg class="w-5 h-5 text-slate-400 transition-transform duration-300" :class="activeFaq === 1 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                </button>
                <div x-show="activeFaq === 1" x-collapse class="px-6 pb-6 text-slate-500 text-sm leading-relaxed">
                    You can cancel your booking directly from your dashboard under "My Trips". Note that full refunds are only available within the first 24 hours of making the reservation.
                </div>
            </div>

            <!-- FAQ 2 -->
            <div class="bg-white rounded-3xl border border-slate-100 overflow-hidden">
                <button @click="activeFaq = (activeFaq === 2 ? null : 2)" class="w-full flex items-center justify-between p-6 text-left focus:outline-none transition">
                    <span class="font-bold text-[#1A2B3C]">Where do I find my check-in instructions?</span>
                    <svg class="w-5 h-5 text-slate-400 transition-transform duration-300" :class="activeFaq === 2 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                </button>
                <div x-show="activeFaq === 2" x-collapse class="px-6 pb-6 text-slate-500 text-sm leading-relaxed">
                    Check-in instructions are provided by the host once your payment has been verified. You will see a "Ready" badge on your trip card when the room is prepared.
                </div>
            </div>

            <!-- FAQ 3 -->
            <div class="bg-white rounded-3xl border border-slate-100 overflow-hidden">
                <button @click="activeFaq = (activeFaq === 3 ? null : 3)" class="w-full flex items-center justify-between p-6 text-left focus:outline-none transition">
                    <span class="font-bold text-[#1A2B3C]">What if the apartment doesn't match the photos?</span>
                    <svg class="w-5 h-5 text-slate-400 transition-transform duration-300" :class="activeFaq === 3 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                </button>
                <div x-show="activeFaq === 3" x-collapse class="px-6 pb-6 text-slate-500 text-sm leading-relaxed">
                    If there is a significant discrepancy, click "Report Issue" on your booking card immediately. Our support team will mediate between you and the host to find a resolution or issue a refund.
                </div>
            </div>
        </div>
    </div>

    <!-- Final CTA -->
    <div class="mt-20 bg-[#1A2B3C] rounded-[45px] p-12 text-center text-white relative overflow-hidden">
        <h3 class="text-2xl font-black mb-4 relative z-10">Still need help?</h3>
        <p class="text-slate-400 mb-8 max-w-md mx-auto relative z-10">Our enterprise support team is available 24/7 to ensure your stay is perfect.</p>
        <button class="bg-[#2ECC71] text-[#1A2B3C] font-black px-12 py-4 rounded-2xl relative z-10 hover:bg-green-400 transition">Contact Representative</button>
        
        <!-- Decorative bg -->
        <div class="absolute -right-10 -bottom-10 opacity-10">
            <svg class="w-64 h-64 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-6h2v6zm0-8h-2V7h2v2z"></path></svg>
        </div>
    </div>

</div>

@include('partials.user-footer')