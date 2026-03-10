@include('partials.admin-header')

<header class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-10">
    <div>
        <h1 class="text-3xl font-black text-[#1A2B3C] tracking-tighter">Global Properties</h1>
        <p class="text-slate-500 font-medium">Verify and manage all listings on the platform.</p>
    </div>
</header>

@if(session('success'))
    <div class="mb-8 p-4 bg-emerald-50 border border-emerald-100 text-emerald-700 rounded-2xl font-bold text-sm">
        {{ session('success') }}
    </div>
@endif

<!-- Properties Table -->
<div class="bg-white rounded-[40px] shadow-sm border border-slate-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead class="bg-slate-50/50">
                <tr>
                    <th class="p-6 text-[10px] font-black uppercase text-slate-400">Property</th>
                    <th class="p-6 text-[10px] font-black uppercase text-slate-400">Owner</th>
                    <th class="p-6 text-[10px] font-black uppercase text-slate-400 text-center">Approval Status</th>
                    <th class="p-6 text-[10px] font-black uppercase text-slate-400 text-right">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
                @forelse($apartments as $apartment)
                <tr class="hover:bg-slate-50/30 transition group">
                    <td class="p-6">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 rounded-xl bg-slate-100 overflow-hidden flex-shrink-0">
                                <img src="{{ asset('storage/' . ($apartment->images[0] ?? 'default.jpg')) }}" class="w-full h-full object-cover">
                            </div>
                            <div>
                                <p class="font-bold text-[#1A2B3C]">{{ $apartment->name }}</p>
                                <p class="text-[10px] text-slate-400 font-bold uppercase tracking-tight">{{ Str::limit($apartment->address, 30) }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="p-6">
                        <p class="text-sm font-bold text-slate-700">{{ $apartment->user->name ?? 'System' }}</p>
                        <p class="text-[10px] text-slate-400 font-bold uppercase">Rate: ${{ number_format($apartment->price_per_night) }}</p>
                    </td>
                    <td class="p-6 text-center">
                        @if($apartment->is_approved)
                            <span class="px-3 py-1.5 bg-emerald-50 text-emerald-600 rounded-lg text-[9px] font-black uppercase tracking-widest">Live / Approved</span>
                        @else
                            <span class="px-3 py-1.5 bg-amber-50 text-amber-600 rounded-lg text-[9px] font-black uppercase tracking-widest italic">Pending Review</span>
                        @endif
                    </td>
                    <td class="p-6 text-right">
                        <form action="{{ route('admin.apartments.approve', $apartment->id) }}" method="POST">
                            @csrf @method('PATCH')
                            <button type="submit" 
                                    class="px-4 py-2 rounded-xl text-[10px] font-black uppercase tracking-widest transition
                                    {{ $apartment->is_approved ? 'bg-rose-50 text-rose-500 hover:bg-rose-500 hover:text-white' : 'bg-emerald-50 text-emerald-600 hover:bg-emerald-600 hover:text-white' }}">
                                {{ $apartment->is_approved ? 'Revoke' : 'Approve' }}
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="4" class="p-20 text-center text-slate-400 font-bold">No properties found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@include('partials.admin-footer')