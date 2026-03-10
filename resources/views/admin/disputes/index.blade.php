@include('partials.admin-header')

<header class="mb-10">
    <h1 class="text-2xl md:text-3xl font-black text-[#1A2B3C] tracking-tighter">Global Mediations</h1>
    <p class="text-slate-500 font-medium text-sm">Monitor and resolve conflicts across the ShortletPro network.</p>
</header>

@if(session('success'))
    <div class="mb-8 p-4 bg-emerald-50 border border-emerald-100 text-emerald-700 rounded-2xl font-bold text-sm">
        {{ session('success') }}
    </div>
@endif

<div class="bg-white rounded-[32px] md:rounded-[40px] shadow-sm border border-slate-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse min-w-[900px]">
            <thead class="bg-slate-50/50">
                <tr>
                    <th class="p-6 text-[10px] font-black uppercase text-slate-400">Case details</th>
                    <th class="p-6 text-[10px] font-black uppercase text-slate-400">Involved Parties</th>
                    <th class="p-6 text-[10px] font-black uppercase text-slate-400 text-center">Current Status</th>
                    <th class="p-6 text-[10px] font-black uppercase text-slate-400 text-right">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
                @forelse($disputes as $dispute)
                <tr class="hover:bg-slate-50/30 transition">
                    <td class="p-6">
                        <div class="flex items-center gap-3">
                            <div class="w-2 h-2 rounded-full {{ $dispute->status == 'open' ? 'bg-rose-500 animate-pulse' : 'bg-emerald-500' }}"></div>
                            <div>
                                <p class="font-bold text-[#1A2B3C] leading-tight">{{ $dispute->subject }}</p>
                                <p class="text-[10px] text-slate-400 font-bold uppercase tracking-tighter mt-1">{{ $dispute->booking->apartment->name }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="p-6 text-[11px] text-slate-600 leading-relaxed">
                        <p><span class="font-black text-slate-400 uppercase mr-1">Guest:</span> {{ $dispute->user->name }}</p>
                        <p><span class="font-black text-slate-400 uppercase mr-1">Host:</span> {{ $dispute->booking->apartment->user->name }}</p>
                    </td>
                    <td class="p-6 text-center">
                        <span class="px-3 py-1.5 rounded-lg text-[9px] font-black uppercase tracking-widest
                            {{ $dispute->status == 'open' ? 'bg-rose-50 text-rose-500' : 'bg-emerald-50 text-emerald-600' }}">
                            {{ $dispute->status }}
                        </span>
                    </td>
                    <td class="p-6 text-right">
                        @if($dispute->status !== 'resolved')
                            <form action="{{ route('admin.disputes.resolve', $dispute->id) }}" method="POST">
                                @csrf @method('PATCH')
                                <button class="px-4 py-2 bg-[#1A2B3C] text-white rounded-xl text-[10px] font-black uppercase tracking-widest hover:bg-black transition shadow-lg shadow-blue-900/10">
                                    Force Resolve
                                </button>
                            </form>
                        @else
                            <span class="text-[9px] font-black text-slate-300 uppercase italic">Closed Case</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="4" class="p-20 text-center text-slate-400 font-bold uppercase tracking-widest text-xs">No active platform disputes.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@include('partials.admin-footer')