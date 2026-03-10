@include('partials.user-header')

<!-- Main Dashboard Container with Alpine.js State -->
<div class="p-4 lg:p-10" x-data="{ 
    tab: 'trips', 
    showCancelModal: false, 
    cancelUrl: '', 
    showDisputeModal: false, 
    disputeBookingId: '' 
}">
    
    <div class="mb-10">
        <h1 class="text-4xl font-black text-[#1A2B3C] tracking-tighter">My Account</h1>
        <p class="text-slate-500 font-medium text-sm">ShortletPro Guest Portal</p>
    </div>

    <!-- Global Success & Error Alerts -->
    @if(session('success'))
        <div class="mb-8 p-4 bg-emerald-50 border border-emerald-100 text-emerald-700 rounded-2xl font-bold text-sm flex items-center gap-2 animate-fade-in">
            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"></path></svg>
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="mb-8 p-4 bg-rose-50 border border-rose-100 text-rose-700 rounded-2xl font-bold text-sm flex items-center gap-2 animate-fade-in">
            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"></path></svg>
            {{ session('error') }}
        </div>
    @endif

    <!-- MAIN TAB NAVIGATION -->
    <div class="flex gap-8 border-b border-slate-100 mb-10">
        <button @click="tab = 'trips'" 
                :class="tab === 'trips' ? 'border-[#2ECC71] text-[#1A2B3C]' : 'border-transparent text-slate-400 hover:text-slate-600'" 
                class="pb-4 border-b-4 font-black uppercase text-[11px] tracking-widest transition">
            Active Trips ({{ $upcoming->count() }})
        </button>
        <button @click="tab = 'history'" 
                :class="tab === 'history' ? 'border-[#2ECC71] text-[#1A2B3C]' : 'border-transparent text-slate-400 hover:text-slate-600'" 
                class="pb-4 border-b-4 font-black uppercase text-[11px] tracking-widest transition">
            Stay History ({{ $past->count() }})
        </button>
        <button @click="tab = 'profile'" 
                :class="tab === 'profile' ? 'border-[#2ECC71] text-[#1A2B3C]' : 'border-transparent text-slate-400 hover:text-slate-600'" 
                class="pb-4 border-b-4 font-black uppercase text-[11px] tracking-widest transition">
            Profile Settings
        </button>
    </div>

    <!-- TAB 1: ACTIVE TRIPS -->
    <div x-show="tab === 'trips'" class="space-y-12">
        <section>
            <h3 class="text-xl font-bold text-[#1A2B3C] mb-6 flex items-center gap-2">
                <span class="w-2 h-2 bg-[#2ECC71] rounded-full animate-pulse"></span>
                Upcoming Stays
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                @forelse($upcoming as $booking)
                    <div class="bg-white rounded-[40px] p-6 shadow-sm border border-slate-100 flex flex-col gap-6 relative group hover:shadow-xl transition-all duration-500">
                        <div class="flex gap-6">
                            <!-- Image -->
                            <div class="w-24 h-24 rounded-3xl overflow-hidden flex-shrink-0 bg-slate-50 shadow-inner">
                                <img src="{{ asset('storage/' . ($booking->apartment->images[0] ?? 'default.jpg')) }}" class="w-full h-full object-cover group-hover:scale-110 transition duration-700">
                            </div>
                            <!-- Details -->
                            <div class="flex-1 min-w-0 py-1">
                                <div class="flex justify-between items-start">
                                    <h4 class="font-bold text-lg text-[#1A2B3C] truncate">{{ $booking->apartment->name }}</h4>
                                    <!-- Cleaning Status Badge -->
                                    <span class="px-2 py-1 rounded-lg text-[8px] font-black uppercase {{ $booking->apartment->cleaning_status == 'clean' ? 'bg-emerald-50 text-emerald-600' : 'bg-slate-100 text-slate-400' }}">
                                        {{ $booking->apartment->cleaning_status == 'clean' ? '✨ Ready' : '⏳ Preparing' }}
                                    </span>
                                </div>
                                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mt-1">
                                    {{ \Carbon\Carbon::parse($booking->check_in)->format('M d') }} - {{ \Carbon\Carbon::parse($booking->check_out)->format('d, Y') }}
                                </p>
                                <p class="text-[9px] text-slate-300 font-bold uppercase mt-1 italic">Check-in/out: 12:00 PM</p>
                                
                                <div class="mt-4 flex items-center justify-between">
                                    <span class="px-2 py-1 bg-amber-50 text-amber-600 text-[9px] font-black uppercase rounded-lg">{{ $booking->status }}</span>
                                    <span class="font-black text-sm text-[#1A2B3C]">₦{{ number_format($booking->total_price) }}</span>
                                </div>
                            </div>
                        </div>

                        <!-- ACTIONS FOOTER (Fixed Dispute Logic) -->
                        <div class="border-t border-slate-50 pt-4 flex flex-wrap gap-3 items-center">
                            @foreach($booking->disputes as $dispute)
                                <a href="{{ route('user.disputes.show', $dispute->id) }}" class="px-3 py-1.5 rounded-xl text-[9px] font-black uppercase tracking-tight border {{ $dispute->status == 'open' ? 'border-rose-200 text-rose-500 bg-rose-50' : 'border-emerald-200 text-emerald-500 bg-emerald-50' }}">
                                    Ticket: {{ $dispute->status }}
                                </a>
                            @endforeach

                            @if(!$booking->disputes->where('status', 'open')->count())
                                <button @click="showDisputeModal = true; disputeBookingId = '{{ $booking->id }}'" 
                                        class="text-[10px] font-bold text-slate-400 hover:text-rose-500 uppercase underline transition">
                                    Report New Issue
                                </button>
                            @endif

                            @if($booking->created_at->diffInHours(now()) < 24)
                                <button @click="showCancelModal = true; cancelUrl = '{{ route('user.bookings.cancel', $booking->id) }}'" 
                                        class="ml-auto text-[9px] font-black text-rose-500 uppercase underline transition">
                                    Cancel Stay
                                </button>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="col-span-full py-20 text-center bg-white rounded-[45px] border-2 border-dashed border-slate-200">
                        <p class="text-slate-400 font-bold text-lg">No active trips found.</p>
                        <a href="{{ route('properties') }}" class="mt-4 inline-block bg-[#1A2B3C] text-white px-8 py-4 rounded-[20px] font-bold shadow-lg">Explore Properties</a>
                    </div>
                @endforelse
            </div>
        </section>
    </div>

    <!-- TAB 2: STAY HISTORY -->
    <div x-show="tab === 'history'" x-cloak class="space-y-16">
        <section>
            <h3 class="font-black text-[#1A2B3C] uppercase text-xs tracking-widest mb-8 ml-2">Completed Stays</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 opacity-90">
                @forelse($past as $b)
                    <div class="p-6 bg-white rounded-[32px] border border-slate-100 flex justify-between items-center hover:shadow-md transition">
                        <div class="flex flex-col">
                            <span class="text-sm font-bold text-slate-700 block">{{ $b->apartment->name }}</span>
                            <span class="text-[9px] font-bold text-slate-400 uppercase tracking-tight">Ended {{ \Carbon\Carbon::parse($b->check_out)->format('M d, Y') }}</span>
                        </div>
                        <div class="flex items-center gap-4">
                            <span class="font-black text-sm text-[#1A2B3C] mr-2">₦{{ number_format($b->total_price) }}</span>
                            @foreach($b->disputes as $d)
                                <a href="{{ route('user.disputes.show', $d->id) }}" class="text-[9px] font-black text-indigo-500 uppercase underline">View Ticket</a>
                            @endforeach
                            <span class="text-[9px] font-black text-emerald-600 bg-emerald-50 px-3 py-1 rounded-lg uppercase">Completed</span>
                        </div>
                    </div>
                @empty
                    <p class="col-span-full text-center py-10 text-slate-300 font-bold uppercase text-xs italic">No past trips recorded.</p>
                @endforelse
            </div>
        </section>

        <section class="opacity-60 pt-10 border-t border-slate-100">
            <h3 class="font-black text-slate-400 uppercase text-xs tracking-widest mb-6 ml-2">Cancelled Bookings</h3>
            <div class="space-y-4">
                @foreach($cancelled as $c)
                    <div class="p-6 bg-white rounded-[25px] flex justify-between items-center border border-slate-50 border-dashed">
                        <span class="text-sm font-bold text-slate-400 line-through">{{ $c->apartment->name }}</span>
                        <span class="text-[9px] font-black text-rose-400 uppercase border border-rose-100 px-2 py-0.5 rounded-md">Cancelled</span>
                    </div>
                @endforeach
            </div>
        </section>
    </div>

    <!-- TAB 3: PROFILE SETTINGS -->
    <div x-show="tab === 'profile'" x-cloak>
        <div class="max-w-2xl bg-white rounded-[45px] p-8 lg:p-14 shadow-sm border border-slate-100">
            <h3 class="text-3xl font-black text-[#1A2B3C] mb-8 tracking-tighter">Update Personal Details</h3>
            <form action="{{ route('user.profile.update') }}" method="POST" class="space-y-8">
                @csrf @method('PATCH')
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div>
                        <label class="block text-[10px] font-black uppercase text-slate-400 mb-2 ml-2 tracking-widest">Full Name</label>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}" class="w-full bg-slate-50 border-none rounded-2xl px-6 py-4 focus:ring-2 focus:ring-[#2ECC71] font-bold text-[#1A2B3C]" required>
                    </div>
                    <div>
                        <label class="block text-[10px] font-black uppercase text-slate-400 mb-2 ml-2 tracking-widest">Phone Number</label>
                        <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" placeholder="+234..." class="w-full bg-slate-50 border-none rounded-2xl px-6 py-4 focus:ring-2 focus:ring-[#2ECC71] font-bold text-[#1A2B3C]">
                    </div>
                </div>
                <div>
                    <label class="block text-[10px] font-black uppercase text-slate-400 mb-2 ml-2 tracking-widest">Email Address</label>
                    <input type="email" value="{{ $user->email }}" disabled class="w-full bg-slate-100 border-none rounded-2xl px-6 py-4 text-slate-400 cursor-not-allowed font-bold text-sm">
                </div>
                <div class="pt-4">
                    <button type="submit" class="w-full md:w-auto bg-[#1A2B3C] text-white px-12 py-5 rounded-[25px] font-black hover:bg-black transition shadow-xl uppercase text-xs tracking-widest">Update Information</button>
                </div>
            </form>
        </div>
    </div>

    <!-- IMPROVED WIDE DISPUTE MODAL -->
    <div x-show="showDisputeModal" class="fixed inset-0 z-[150] overflow-y-auto" x-cloak>
        <div x-show="showDisputeModal" x-transition.opacity class="fixed inset-0 bg-slate-900/70 backdrop-blur-md" @click="showDisputeModal = false"></div>
        <div class="relative min-h-screen flex items-center justify-center p-4">
            <div x-show="showDisputeModal" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-8 scale-95" x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                 class="bg-white w-full max-w-2xl rounded-[50px] p-8 md:p-14 shadow-2xl relative overflow-hidden border border-slate-100">
                
                <div class="relative z-10">
                    <div class="flex items-center gap-4 mb-10">
                        <div class="w-16 h-16 bg-rose-50 text-rose-500 rounded-3xl flex items-center justify-center shadow-inner">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                        </div>
                        <div>
                            <h3 class="text-3xl font-black text-[#1A2B3C] tracking-tighter leading-none mb-2">Support Ticket</h3>
                            <p class="text-slate-400 font-medium text-sm">Describe the issue for platform mediation.</p>
                        </div>
                    </div>
                    
                    <form :action="'/customer/bookings/' + disputeBookingId + '/dispute'" method="POST" class="space-y-6">
                        @csrf
                        <div>
                            <label class="block text-[10px] font-black uppercase text-slate-400 mb-2 ml-2 tracking-widest">Issue Subject</label>
                            <input type="text" name="subject" placeholder="e.g. Utility issues, Check-in difficulty..." class="w-full bg-slate-50 border-none rounded-2xl px-6 py-4 focus:ring-2 focus:ring-rose-500 font-bold text-[#1A2B3C]" required>
                        </div>
                        <div>
                            <label class="block text-[10px] font-black uppercase text-slate-400 mb-2 ml-2 tracking-widest">Detailed Description</label>
                            <textarea name="message" rows="5" placeholder="Explain what happened in detail..." class="w-full bg-slate-50 border-none rounded-2xl px-6 py-4 focus:ring-2 focus:ring-rose-500 text-[#1A2B3C]" required></textarea>
                        </div>
                        <div class="flex flex-col sm:flex-row gap-4 pt-4">
                            <button type="button" @click="showDisputeModal = false" class="flex-1 py-5 rounded-2xl bg-slate-100 text-slate-600 font-black uppercase text-xs tracking-widest transition">Cancel</button>
                            <button type="submit" class="flex-[2] py-5 rounded-2xl bg-rose-500 text-white font-black uppercase text-xs tracking-widest shadow-xl shadow-rose-200 hover:bg-rose-600 transition transform hover:-translate-y-1">Submit Dispute</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- CANCELLATION MODAL -->
    <div x-show="showCancelModal" class="fixed inset-0 z-[150] flex items-center justify-center p-4" x-cloak>
        <div class="fixed inset-0 bg-slate-900/70 backdrop-blur-md" @click="showCancelModal = false"></div>
        <div class="bg-white w-full max-w-md rounded-[50px] p-12 shadow-2xl relative text-center border border-slate-100">
            <div class="mx-auto flex items-center justify-center h-20 w-20 rounded-3xl bg-rose-50 text-rose-500 mb-8"><svg class="h-10 w-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"></path></svg></div>
            <h3 class="text-3xl font-black text-[#1A2B3C] mb-3 tracking-tighter">Cancel Stay?</h3>
            <p class="text-slate-500 mb-10 text-sm leading-relaxed font-medium">This will release your dates and notify the host. Check-out time policy applies.</p>
            <div class="flex flex-col sm:flex-row gap-4">
                <button @click="showCancelModal = false" class="flex-1 py-4 rounded-2xl bg-slate-100 text-slate-600 font-bold hover:bg-slate-200 transition">Back</button>
                <form :action="cancelUrl" method="POST" class="flex-1">@csrf @method('PATCH')<button type="submit" class="w-full py-4 rounded-2xl bg-red-500 text-white font-bold shadow-lg shadow-red-200 hover:bg-red-600 transition">Confirm</button></form>
            </div>
        </div>
    </div>

</div>

@include('partials.user-footer')