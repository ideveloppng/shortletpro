@include('partials.host-header')

<div class="p-4 lg:p-10 max-w-4xl mx-auto">
    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-center justify-between mb-8 gap-4">
        <div class="flex items-center gap-4">
            <a href="{{ route('host.disputes.index') }}" class="p-2 bg-white rounded-xl shadow-sm text-slate-400 hover:text-slate-900 transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"></path></svg>
            </a>
            <div>
                <h1 class="text-2xl font-black text-[#1A2B3C] tracking-tighter">{{ $dispute->subject }}</h1>
                <p class="text-xs text-slate-400 font-bold uppercase">Guest: {{ $dispute->user->name }}</p>
            </div>
        </div>
        
        <span class="px-5 py-2 {{ $dispute->status == 'resolved' ? 'bg-emerald-50 text-emerald-600' : 'bg-rose-50 text-rose-600' }} rounded-2xl text-[10px] font-black uppercase tracking-widest shadow-sm">
            Status: {{ $dispute->status }}
        </span>
    </div>

    <!-- Chat Messages Interface -->
    <div class="bg-white rounded-[45px] shadow-sm border border-slate-100 flex flex-col h-[650px] overflow-hidden">
        
        <!-- Messages Area -->
        <div class="flex-1 overflow-y-auto p-8 space-y-8 bg-slate-50/20">
            @foreach($dispute->messages as $msg)
                <div class="flex {{ $msg->user_id === Auth::id() ? 'justify-end' : 'justify-start' }}">
                    <div class="flex flex-col {{ $msg->user_id === Auth::id() ? 'items-end' : 'items-start' }} max-w-[80%]">
                        <div class="p-5 shadow-sm {{ $msg->user_id === Auth::id() ? 'bg-[#1A2B3C] text-white rounded-t-[25px] rounded-bl-[25px]' : 'bg-white text-slate-700 rounded-t-[25px] rounded-br-[25px] border border-slate-100' }}">
                            <p class="text-sm leading-relaxed">{{ $msg->message }}</p>
                        </div>
                        <div class="flex items-center gap-2 mt-2 px-2 opacity-40">
                            <p class="text-[9px] font-bold uppercase tracking-widest">{{ $msg->user->name }}</p>
                            <span class="text-[9px]">•</span>
                            <p class="text-[9px] font-bold uppercase tracking-widest">{{ $msg->created_at->diffForHumans() }}</p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Footer Action Area -->
        <div class="p-8 border-t border-slate-50 bg-white">
            @if($dispute->status !== 'resolved')
                <!-- Active Chat Form -->
                <form action="{{ route('host.disputes.reply', $dispute->id) }}" method="POST">
                    @csrf
                    <div class="flex gap-4 p-2 bg-slate-50 rounded-[30px] border border-slate-100 focus-within:border-[#2ECC71] transition-all">
                        <input type="text" name="message" placeholder="Type your response to the guest..." 
                               class="flex-1 bg-transparent border-none px-6 py-3 focus:ring-0 font-medium text-sm text-[#1A2B3C]" required>
                        <button type="submit" class="bg-[#1A2B3C] text-white px-8 py-3 rounded-[22px] font-black uppercase text-xs hover:bg-black transition shadow-lg">
                            Send Reply
                        </button>
                    </div>
                </form>
            @else
                <!-- Resolved Banner for Host -->
                <div class="py-6 px-8 bg-emerald-50 rounded-[30px] border border-emerald-100 flex items-center justify-between">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 bg-white rounded-full flex items-center justify-center text-[#2ECC71] shadow-sm">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                        </div>
                        <div>
                            <p class="text-sm font-black text-emerald-800 uppercase tracking-tight">Issue Resolved</p>
                            <p class="text-xs text-emerald-600">The guest has marked this issue as fixed. This ticket is now closed.</p>
                        </div>
                    </div>
                    <span class="text-[10px] font-black text-emerald-400 uppercase tracking-widest">Locked</span>
                </div>
            @endif
        </div>
    </div>
</div>

@include('partials.host-footer')