@include('partials.host-header')
<div class="p-4 lg:p-10 max-w-5xl mx-auto">
    <div class="flex items-center gap-4 mb-8">
        <a href="{{ route('host.bookings.index') }}" class="p-2 bg-white rounded-xl shadow-sm text-slate-400 hover:text-slate-900 transition"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg></a>
        <h1 class="text-3xl font-black text-[#1A2B3C]">Booking Details</h1>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <div class="lg:col-span-2 space-y-8">
            <div class="bg-white rounded-[40px] p-10 shadow-sm border border-slate-100">
                <h3 class="text-xs font-black uppercase text-slate-400 tracking-widest mb-6">Guest Information</h3>
                <div class="flex items-center gap-6 mb-8">
                    <img src="https://ui-avatars.com/api/?name={{ $booking->guest_name }}&background=F0F3F6&color=1A2B3C" class="w-20 h-20 rounded-3xl">
                    <div>
                        <h2 class="text-2xl font-bold text-[#1A2B3C]">{{ $booking->guest_name }}</h2>
                        <p class="text-slate-500">{{ $booking->guest_email }}</p>
                        <p class="text-[#2ECC71] font-bold">{{ $booking->user->phone ?? 'No phone provided' }}</p>
                    </div>
                </div>
            </div>

            @if($booking->receipt_path)
            <div class="bg-white rounded-[40px] p-10 shadow-sm border border-slate-100">
                <h3 class="font-bold text-[#1A2B3C] mb-6">Payment Receipt</h3>
                @if(Str::endsWith($booking->receipt_path, '.pdf'))
                    <a href="{{ asset('storage/' . $booking->receipt_path) }}" target="_blank" class="block p-10 text-center bg-slate-50 rounded-3xl border border-dashed border-slate-200 font-bold text-indigo-500">Open PDF Receipt</a>
                @else
                    <img src="{{ asset('storage/' . $booking->receipt_path) }}" class="w-full rounded-3xl">
                @endif
            </div>
            @endif
        </div>

        <div class="lg:col-span-1">
            <div class="sticky top-10 bg-[#1A2B3C] text-white rounded-[45px] p-10 shadow-2xl">
                <h3 class="text-xl font-bold mb-6">Stay Summary</h3>
                <div class="space-y-4 text-sm mb-10 pb-10 border-b border-white/10">
                    <div class="flex justify-between"><span>Check-in</span><span class="font-bold">{{ $booking->check_in }}</span></div>
                    <div class="flex justify-between"><span>Check-out</span><span class="font-bold">{{ $booking->check_out }}</span></div>
                    <div class="flex justify-between pt-4 text-lg font-bold border-t border-white/10"><span>Total</span><span class="text-[#2ECC71]">${{ number_format($booking->total_price) }}</span></div>
                </div>
                @if($booking->payment_status !== 'paid')
                    <form action="{{ route('host.bookings.confirm', $booking->id) }}" method="POST">
                        @csrf @method('PATCH')
                        <button class="w-full bg-[#2ECC71] text-[#1A2B3C] font-black py-4 rounded-2xl hover:bg-emerald-400 transition">Confirm Payment</button>
                    </form>
                @endif
            </div>
        </div>
    </div>
</div>
@include('partials.host-footer')