@include('partials.header')

<!-- HERO SECTION -->
<div class="relative py-24 px-4 bg-slate-900 overflow-hidden">
    <img src="https://images.unsplash.com/photo-1512917774080-9991f1c4c750?auto=format&fit=crop&w=1600&q=80" class="absolute inset-0 w-full h-full object-cover opacity-40">
    <div class="relative max-w-7xl mx-auto text-center lg:text-left">
        <h1 class="text-4xl md:text-6xl font-black text-white tracking-tighter mb-4">Explore Verified Stays</h1>
        <p class="text-slate-300 text-lg max-w-xl font-medium">Discover luxury apartments across the city, vetted for comfort and security.</p>
    </div>
</div>

<!-- LISTINGS -->
<section class="max-w-7xl mx-auto px-4 py-20">
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-10">
        @forelse($apartments as $apartment)
            <div class="group cursor-pointer" onclick="window.location='{{ route('apartments.show', $apartment->id) }}'">
                <div class="relative h-80 rounded-[40px] overflow-hidden shadow-sm mb-6 bg-slate-100">
                    <img src="{{ asset('storage/' . ($apartment->images[0] ?? 'default.jpg')) }}" class="w-full h-full object-cover group-hover:scale-110 transition duration-700">
                    <div class="absolute bottom-6 left-6 bg-white/90 backdrop-blur-md px-4 py-2 rounded-2xl text-xs font-black text-[#1A2B3C] shadow-lg">
                        ₦{{ number_format($apartment->price_per_night) }} / Night
                    </div>
                </div>
                <h3 class="text-2xl font-bold text-[#1A2B3C] mb-2">{{ $apartment->name }}</h3>
                <p class="text-slate-400 text-sm font-medium flex items-center gap-2 italic">
                    📍 {{ Str::limit($apartment->address, 50) }}
                </p>
            </div>
        @empty
            <div class="col-span-3 py-20 text-center border-2 border-dashed border-slate-100 rounded-[50px]">
                <p class="text-slate-400 font-bold">New properties are being verified. Check back soon!</p>
            </div>
        @endforelse
    </div>
</section>

@include('partials.footer')