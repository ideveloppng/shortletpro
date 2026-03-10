<footer class="border-t border-slate-100 py-16 bg-white mt-24">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row justify-between items-center gap-8">
            <div class="flex items-center gap-3">
                <div class="bg-stay-navy p-1.5 rounded-lg shadow-sm">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-10V4m-5 4h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M15 14h.01M12 17h.01M15 17h.01"></path>
                    </svg>
                </div>
                <span class="font-black text-xl text-slate-900 tracking-tighter">ShortletPro</span>
            </div>
            
            <div class="flex flex-wrap justify-center gap-x-10 gap-y-4 text-sm text-slate-400 font-bold uppercase tracking-widest">
                <a href="{{ route('features') }}" class="hover:text-stay-green transition">Features</a>
                <a href="{{ route('properties') }}" class="hover:text-stay-green transition">Listings</a>
                <a href="{{ route('pricing') }}" class="hover:text-stay-green transition">Pricing</a>
                <a href="{{ route('support') }}" class="hover:text-stay-green transition">Support</a>
            </div>
            
            <p class="text-xs text-slate-300 font-bold uppercase tracking-widest">
                &copy; {{ date('Y') }} ShortletPro. Luxury Asset Management.
            </p>
        </div>
    </footer>
</body>
</html>