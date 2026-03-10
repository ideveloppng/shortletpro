@include('partials.host-header')

<div class="p-4 lg:p-10" x-data="{ tab: 'active' }">
    <div class="mb-10">
        <h1 class="text-3xl font-black text-[#1A2B3C] tracking-tighter">Guest Management</h1>
        <p class="text-slate-500 font-medium">Categorized views of your property reservations.</p>
    </div>

    @if(session('success'))
        <div class="mb-8 p-4 bg-emerald-50 border border-emerald-100 text-emerald-700 rounded-2xl font-bold text-sm flex items-center gap-2">
            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"></path></svg>
            {{ session('success') }}
        </div>
    @endif

    <!-- Tab Navigation -->
    <div class="flex gap-8 border-b border-slate-100 mb-8">
        <button @click="tab = 'active'" :class="tab === 'active' ? 'border-[#2ECC71] text-[#1A2B3C]' : 'border-transparent text-slate-400'" class="pb-4 border-b-4 font-black uppercase text-[10px] tracking-widest transition">
            Upcoming ({{ $activeBookings->count() }})
        </button>
        <button @click="tab = 'history'" :class="tab === 'history' ? 'border-[#1A2B3C] text-[#1A2B3C]' : 'border-transparent text-slate-400'" class="pb-4 border-b-4 font-black uppercase text-[10px] tracking-widest transition">
            History ({{ $historyBookings->count() }})
        </button>
        <button @click="tab = 'cancelled'" :class="tab === 'cancelled' ? 'border-rose-500 text-[#1A2B3C]' : 'border-transparent text-slate-400'" class="pb-4 border-b-4 font-black uppercase text-[10px] tracking-widest transition">
            Cancelled ({{ $cancelledBookings->count() }})
        </button>
    </div>

    <!-- TAB 1: ACTIVE (Pending / Confirmed) -->
    <div x-show="tab === 'active'">
        <div class="bg-white rounded-[40px] shadow-sm border border-slate-100 overflow-hidden">
            <table class="w-full text-left border-collapse">
                <thead class="bg-slate-50/50">
                    <tr>
                        <th class="p-6 text-[10px] font-black text-slate-400 uppercase">Guest</th>
                        <th class="p-6 text-[10px] font-black text-slate-400 uppercase">Checkout</th>
                        <th class="p-6 text-[10px] font-black text-slate-400 uppercase text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($activeBookings as $booking)
                        <tr class="hover:bg-slate-50/30 transition">
                            <td class="p-6">
                                <a href="{{ route('host.bookings.show', $booking->id) }}" class="font-bold text-[#1A2B3C] hover:text-[#2ECC71] transition">{{ $booking->guest_name }}</a>
                                <p class="text-[10px] text-slate-400 font-bold uppercase">{{ $booking->apartment->name }}</p>
                            </td>
                            <td class="p-6 text-sm font-bold text-slate-600">{{ $booking->check_out }}</td>
                            <td class="p-6 text-right">
                                <a href="{{ route('host.bookings.show', $booking->id) }}" class="text-[10px] font-black text-[#1A2B3C] uppercase underline decoration-slate-200">Manage</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="p-20 text-center text-slate-300 font-bold uppercase text-xs">No active stays.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- TAB 2: HISTORY (Completed) -->
    <div x-show="tab === 'history'" x-cloak>
        <div class="bg-white rounded-[40px] shadow-sm border border-slate-100 overflow-hidden">
            <table class="w-full text-left border-collapse">
                <thead class="bg-slate-50/50"><tr><th class="p-6 text-[10px] font-black uppercase text-slate-400">Past Guest</th><th class="p-6 text-[10px] font-black uppercase text-slate-400 text-right">Revenue</th></tr></thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($historyBookings as $booking)
                        <tr class="opacity-80">
                            <td class="p-6">
                                <p class="font-bold text-slate-700">{{ $booking->guest_name }} ({{ $booking->apartment->name }})</p>
                                <p class="text-[10px] text-slate-400 font-bold uppercase">Stay Ended {{ $booking->check_out }}</p>
                            </td>
                            <td class="p-6 text-right font-black text-[#2ECC71]">${{ number_format($booking->total_price) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="2" class="p-20 text-center text-slate-300 font-bold uppercase text-xs">No completed trips yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- TAB 3: CANCELLED -->
    <div x-show="tab === 'cancelled'" x-cloak>
        <div class="bg-white rounded-[40px] shadow-sm border border-slate-100 overflow-hidden">
            <table class="w-full text-left border-collapse opacity-60">
                <tbody class="divide-y divide-slate-50">
                    @forelse($cancelledBookings as $booking)
                        <tr>
                            <td class="p-6 font-bold text-slate-600">{{ $booking->guest_name }} - {{ $booking->apartment->name }}</td>
                            <td class="p-6 text-right text-[9px] font-black text-rose-500 uppercase tracking-widest">Cancelled or Expired</td>
                        </tr>
                    @empty
                        <tr><td class="p-20 text-center text-slate-300 font-bold uppercase text-xs">No cancelled bookings.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@include('partials.host-footer')