@include('partials.header')

<!-- HERO SECTION -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-12 pb-24">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
        <div class="order-2 lg:order-1 text-center lg:text-left">
            <span class="inline-block px-3 py-1 bg-green-50 text-stay-green text-[10px] font-bold tracking-widest uppercase rounded-full mb-6">
                Next-Gen Shortlet Management
            </span>
            <h1 class="text-5xl md:text-6xl lg:text-7xl font-extrabold text-slate-900 leading-[1.1] mb-6 tracking-tighter">
                Manage your shortlets <span class="text-stay-green">with ease.</span>
            </h1>
            <p class="text-lg text-slate-500 mb-10 max-w-xl mx-auto lg:mx-0 leading-relaxed">
                The all-in-one marketplace for hosts to list and guests to book premium shortlet apartments with verified security.
            </p>
            
            <div class="flex flex-col sm:flex-row items-center gap-4 justify-center lg:justify-start">
                @auth
                    <a href="{{ route('dashboard') }}" class="w-full sm:w-auto bg-stay-navy text-white px-8 py-4 rounded-xl font-bold shadow-xl hover:translate-y-[-2px] transition">Go to Dashboard</a>
                @else
                    <a href="{{ route('register') }}" class="w-full sm:w-auto bg-stay-navy text-white px-8 py-4 rounded-xl font-bold shadow-xl hover:translate-y-[-2px] transition">Start Free Trial</a>
                    <a href="{{ route('features') }}" class="w-full sm:w-auto bg-white border border-slate-200 text-slate-700 px-8 py-4 rounded-xl font-bold hover:bg-slate-50 transition">View Features</a>
                @endauth
            </div>
        </div>

        <div class="order-1 lg:order-2 relative">
            <div class="rounded-[40px] overflow-hidden shadow-2xl">
                <img src="https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=800&q=80" alt="Luxury Interior" class="w-full h-auto">
            </div>
        </div>
    </div>
</section>

<!-- SUGGESTED APARTMENTS SECTION -->
<section class="bg-white py-6 border-t border-slate-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-end mb-12">
            <div>
                <h2 class="text-3xl font-black text-slate-900 tracking-tighter">Suggested Stays</h2>
                <p class="text-slate-500 font-medium">Hand-picked premium listings for your next trip.</p>
            </div>
            <a href="{{ route('properties') }}" class="text-stay-green font-bold text-sm underline uppercase tracking-widest">Browse All</a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
            @forelse($suggestedApartments as $apartment)
                <div class="group cursor-pointer" onclick="window.location='{{ route('apartments.show', $apartment->id) }}'">
                    <div class="relative h-72 rounded-[32px] overflow-hidden shadow-sm mb-6">
                        <img src="{{ asset('storage/' . ($apartment->images[0] ?? 'default.jpg')) }}" class="w-full h-full object-cover group-hover:scale-110 transition duration-700">
                        <div class="absolute top-4 left-4 bg-white/90 backdrop-blur px-3 py-1 rounded-full text-[10px] font-black uppercase text-slate-900 shadow-sm">
                            ₦{{ number_format($apartment->price_per_night) }} / Night
                        </div>
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 mb-1">{{ $apartment->name }}</h3>
                    <p class="text-slate-400 text-sm font-medium flex items-center gap-1">
                        <svg class="w-3 h-3 text-stay-green" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path></svg>
                        {{ Str::limit($apartment->address, 40) }}
                    </p>
                </div>
            @empty
                <p class="col-span-3 text-center py-10 text-slate-300 font-bold uppercase text-xs tracking-widest italic">New apartments coming soon...</p>
            @endforelse
        </div>
    </div>
</section>

@include('partials.footer')