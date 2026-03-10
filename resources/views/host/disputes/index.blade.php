@include('partials.host-header')

<div class="p-4 lg:p-10">
    <div class="mb-10">
        <h1 class="text-3xl font-black text-[#1A2B3C] tracking-tighter">Support Disputes</h1>
        <p class="text-slate-500 font-medium">Monitor issues raised by your guests and their current status.</p>
    </div>

    @if(session('success'))
        <div class="mb-8 p-4 bg-emerald-50 border border-emerald-100 text-emerald-700 rounded-2xl font-bold text-sm">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white rounded-[40px] shadow-sm border border-slate-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-slate-50/50">
                    <tr>
                        <th class="p-6 text-[10px] font-black uppercase text-slate-400 tracking-widest">Property / Guest</th>
                        <th class="p-6 text-[10px] font-black uppercase text-slate-400 tracking-widest">Subject</th>
                        <th class="p-6 text-[10px] font-black uppercase text-slate-400 tracking-widest text-center">Status</th>
                        <th class="p-6 text-[10px] font-black uppercase text-slate-400 tracking-widest text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($disputes as $dispute)
                        <tr class="hover:bg-slate-50/30 transition group">
                            <td class="p-6">
                                <p class="font-bold text-[#1A2B3C]">{{ $dispute->booking->apartment->name }}</p>
                                <p class="text-xs text-slate-400 font-medium">{{ $dispute->user->name }}</p>
                            </td>
                            <td class="p-6">
                                <p class="text-sm font-medium text-slate-600">{{ $dispute->subject }}</p>
                                <p class="text-[9px] text-slate-400 uppercase font-bold">{{ $dispute->created_at->format('M d, Y') }}</p>
                            </td>
                            <td class="p-6 text-center">
                                @if($dispute->status === 'resolved')
                                    <span class="px-3 py-1.5 bg-emerald-50 text-emerald-600 rounded-lg text-[9px] font-black uppercase tracking-widest flex items-center justify-center gap-1 w-fit mx-auto">
                                        <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                                        Resolved
                                    </span>
                                @else
                                    <span class="px-3 py-1.5 bg-rose-50 text-rose-600 rounded-lg text-[9px] font-black uppercase tracking-widest flex items-center justify-center gap-1 w-fit mx-auto">
                                        <span class="w-1.5 h-1.5 bg-rose-600 rounded-full animate-pulse"></span>
                                        Action Required
                                    </span>
                                @endif
                            </td>
                            <td class="p-6 text-right">
                                <a href="{{ route('host.disputes.show', $dispute->id) }}" class="inline-block px-5 py-2 rounded-xl bg-slate-50 text-[#1A2B3C] text-[10px] font-black uppercase tracking-widest hover:bg-[#1A2B3C] hover:text-white transition shadow-sm">
                                    Open Chat
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="p-20 text-center text-slate-300 font-bold uppercase tracking-widest text-xs italic">
                                No disputes have been filed against your properties.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@include('partials.host-footer')