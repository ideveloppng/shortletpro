@include('partials.header')

<!-- Flatpickr CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<style>
    /* Premium Calendar Styling */
    .flatpickr-calendar { border-radius: 20px !important; border: none !important; box-shadow: 0 20px 25px -5px rgb(0 0 0 / 0.1) !important; padding: 10px; }
    .flatpickr-day.disabled { color: #cbd5e1 !important; background: #f8fafc !important; text-decoration: line-through; }
    .flatpickr-day.selected, .flatpickr-day.startRange, .flatpickr-day.endRange { background: #1A2B3C !important; border-color: #1A2B3C !important; color: white !important; }
    .flatpickr-day.inRange { background: rgba(46, 204, 113, 0.1) !important; box-shadow: none !important; }
    [x-cloak] { display: none !important; }
</style>

<main class="bg-white min-h-screen pb-20" x-data="{ 
    activeImage: '{{ asset('storage/' . ($apartment->images[0] ?? 'default.jpg')) }}'
}">
    <!-- Breadcrumb -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
        <nav class="flex text-sm font-medium text-slate-400">
            <a href="{{ route('home') }}" class="hover:text-stay-green transition">Home</a>
            <span class="mx-3 text-slate-300">/</span>
            <a href="{{ route('properties') }}" class="hover:text-stay-green transition">Properties</a>
            <span class="mx-3 text-slate-300">/</span>
            <span class="text-slate-900 font-bold uppercase tracking-tighter">{{ $apartment->name }}</span>
        </nav>
    </div>

    <!-- Cinematic Gallery -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 h-auto lg:h-[550px]">
            <div class="lg:col-span-8 relative group rounded-[40px] overflow-hidden shadow-2xl bg-slate-100">
                <img :src="activeImage" class="w-full h-full object-cover transition-all duration-700 ease-out" alt="{{ $apartment->name }}">
                <div class="absolute top-6 left-6">
                    <span class="px-4 py-2 bg-white/90 backdrop-blur-md rounded-2xl text-[10px] font-black uppercase tracking-widest text-[#1A2B3C] shadow-sm">
                        {{ strtoupper($apartment->status) }}
                    </span>
                </div>
            </div>

            <div class="lg:col-span-4 grid grid-cols-2 lg:grid-cols-1 gap-4 lg:gap-6 overflow-hidden">
                @foreach(array_slice($apartment->images ?? [], 0, 3) as $image)
                <div class="relative h-full min-h-[120px] rounded-[30px] overflow-hidden border-2 transition cursor-pointer"
                     :class="activeImage === '{{ asset('storage/' . $image) }}' ? 'border-[#2ECC71] ring-4 ring-green-50' : 'border-transparent'"
                     @click="activeImage = '{{ asset('storage/' . $image) }}'">
                    <img src="{{ asset('storage/' . $image) }}" class="w-full h-full object-cover">
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Content & Booking Form -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-12">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-16 items-start">
            
            <!-- Left Info -->
            <div class="lg:col-span-2">
                <h1 class="text-4xl md:text-5xl font-black text-[#1A2B3C] tracking-tighter mb-4">{{ $apartment->name }}</h1>
                <p class="text-slate-500 font-medium flex items-center gap-2 mb-10 text-lg italic">
                    <span class="p-2 bg-slate-50 rounded-xl text-[#2ECC71]">📍</span> {{ $apartment->address }}
                </p>

                <div class="bg-slate-50/50 rounded-[40px] p-8 md:p-12 border border-slate-100">
                    <h3 class="text-2xl font-bold text-[#1A2B3C] mb-6">Description</h3>
                    <div class="prose prose-slate max-w-none text-slate-600 leading-relaxed text-lg whitespace-pre-wrap">
                        {!! nl2br(e($apartment->description)) !!}
                    </div>
                </div>
            </div>

            <!-- RIGHT COLUMN: STYLED BOOKING WIDGET -->
            <div class="lg:col-span-1">
                <div class="sticky top-10 bg-white border border-slate-100 rounded-[45px] p-10 shadow-2xl shadow-slate-200/60 ring-1 ring-slate-100">
                    
                    <div class="flex justify-between items-start mb-10">
                        <div>
                            <span class="text-5xl font-black text-[#1A2B3C] tracking-tighter">₦{{ number_format($apartment->price_per_night) }}</span>
                            <span class="text-slate-400 font-bold uppercase text-[10px] tracking-widest block mt-1">Total / Night</span>
                        </div>
                    </div>

                    @if(session('error'))
                        <div class="mb-6 p-4 bg-rose-50 border-l-4 border-rose-500 text-rose-700 text-xs font-bold rounded-xl animate-bounce">
                            {{ session('error') }}
                        </div>
                    @endif

                    <form action="{{ route('bookings.store', $apartment->id) }}" method="POST" class="space-y-6">
                        @csrf
                        
                        <!-- NEW STYLED DATE BUTTON -->
                        <div class="space-y-2">
                            <label class="block text-[10px] font-black uppercase text-slate-400 mb-1 ml-2 tracking-widest">Your Stay Dates</label>
                            
                            <div id="date_trigger" class="relative group cursor-pointer bg-slate-50 border-2 border-slate-100 rounded-[25px] p-5 transition-all duration-300 hover:bg-white hover:border-[#2ECC71] hover:shadow-lg active:scale-95">
                                <div class="flex items-center gap-4">
                                    <!-- Calendar Icon -->
                                    <div class="bg-white p-3 rounded-2xl shadow-sm text-[#1A2B3C] group-hover:bg-[#2ECC71] group-hover:text-white transition-colors duration-300">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                        </svg>
                                    </div>
                                    <!-- Text Area -->
                                    <div class="flex-1">
                                        <input type="text" id="date_range" name="date_range" placeholder="Select Arrive & Depart" 
                                               class="w-full bg-transparent border-none p-0 text-sm font-black text-[#1A2B3C] placeholder-slate-400 focus:ring-0 cursor-pointer pointer-events-none" required readonly>
                                    </div>
                                    <!-- Arrow Icon -->
                                    <svg class="w-4 h-4 text-slate-300 group-hover:text-[#1A2B3C] transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M19 9l-7 7-7-7"></path></svg>
                                </div>

                                <!-- Hidden Inputs for Backend -->
                                <input type="hidden" name="check_in" id="check_in">
                                <input type="hidden" name="check_out" id="check_out">
                            </div>
                        </div>

                        <div class="px-2">
                            <p class="text-[10px] text-slate-400 font-bold uppercase italic flex items-center gap-2">
                                <span class="w-1 h-1 bg-[#2ECC71] rounded-full"></span> 12:00 PM Policy Applies
                            </p>
                        </div>

                        @auth
                            <button type="submit" class="w-full bg-[#1A2B3C] text-white py-6 rounded-[30px] font-black text-lg hover:bg-black transition-all shadow-xl shadow-slate-200 hover:-translate-y-1">
                                Reserve this Stay
                            </button>
                        @else
                            <a href="{{ route('login') }}" class="block w-full text-center bg-[#2ECC71] text-white py-6 rounded-[30px] font-black text-lg shadow-lg shadow-green-100">
                                Login to Reserve
                            </a>
                        @endauth
                    </form>

                    <div class="mt-10 pt-8 border-t border-slate-100 flex justify-between items-center">
                        <span class="text-sm font-bold text-slate-400 uppercase tracking-widest">Base Rate</span>
                        <span class="text-2xl font-black text-[#1A2B3C] tracking-tighter">₦{{ number_format($apartment->price_per_night) }}</span>
                    </div>
                </div>
            </div>

        </div>
    </section>
</main>

<!-- Flatpickr JS -->
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const bookedDates = {!! json_encode($bookedDates) !!};
        
        const fp = flatpickr("#date_range", {
            mode: "range",
            minDate: "today",
            dateFormat: "Y-m-d",
            disable: bookedDates,
            // Clicking the parent div triggers the calendar
            clickOpens: true, 
            static: true, 
            onClose: function(selectedDates, dateStr, instance) {
                if (selectedDates.length === 2) {
                    document.getElementById('check_in').value = instance.formatDate(selectedDates[0], "Y-m-d");
                    document.getElementById('check_out').value = instance.formatDate(selectedDates[1], "Y-m-d");
                }
            },
            locale: { rangeSeparator: ' — ' }
        });

        // Ensure the whole styled container triggers the calendar
        document.getElementById('date_trigger').addEventListener('click', () => {
            fp.open();
        });
    });
</script>

@include('partials.footer')