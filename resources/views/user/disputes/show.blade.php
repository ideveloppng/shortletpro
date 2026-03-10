@include('partials.user-header')

<!-- Updated Container with Modal State -->
<div class="p-4 lg:p-10 max-w-4xl mx-auto" x-data="{ showResolveModal: false }">
    
    <div class="flex flex-col md:flex-row md:items-center justify-between mb-8 gap-4">
        <div class="flex items-center gap-4">
            <a href="{{ route('user.dashboard') }}" class="p-2 bg-white rounded-xl shadow-sm text-slate-400 hover:text-slate-900 transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
            </a>
            <h1 class="text-2xl font-black text-[#1A2B3C] tracking-tighter">Ticket: {{ $dispute->subject }}</h1>
        </div>
        
        <div class="flex items-center gap-4">
            <span class="px-4 py-1.5 {{ $dispute->status == 'open' ? 'bg-rose-50 text-rose-600' : 'bg-emerald-50 text-emerald-600' }} rounded-full text-[10px] font-black uppercase tracking-widest">
                {{ $dispute->status }}
            </span>

            <!-- UPDATED RESOLVE BUTTON TRIGGER -->
            @if($dispute->status !== 'resolved')
                <button @click="showResolveModal = true" class="bg-[#2ECC71] text-white px-5 py-2 rounded-xl text-[10px] font-black uppercase hover:bg-emerald-600 transition shadow-lg shadow-green-100">
                    Mark as Resolved
                </button>
            @endif
        </div>
    </div>

    <!-- Chat Messages Container -->
    <div class="bg-white rounded-[40px] shadow-sm border border-slate-100 flex flex-col h-[600px] overflow-hidden">
        <div class="flex-1 overflow-y-auto p-8 space-y-6 bg-slate-50/10">
            @foreach($dispute->messages as $msg)
                <div class="flex {{ $msg->user_id === Auth::id() ? 'justify-end' : 'justify-start' }}">
                    <div class="max-w-[75%] {{ $msg->user_id === Auth::id() ? 'bg-[#1A2B3C] text-white rounded-t-2xl rounded-bl-2xl' : 'bg-white text-slate-700 rounded-t-2xl rounded-br-2xl border border-slate-100' }} p-5 shadow-sm">
                        <p class="text-sm leading-relaxed">{{ $msg->message }}</p>
                        <div class="flex items-center gap-2 mt-2 opacity-50">
                            <p class="text-[9px] font-bold uppercase tracking-widest">{{ $msg->user->name }}</p>
                            <span class="text-[9px]">•</span>
                            <p class="text-[9px] font-bold uppercase tracking-widest">{{ $msg->created_at->diffForHumans() }}</p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Reply Form -->
        <div class="p-6 border-t border-slate-50 bg-white">
            @if($dispute->status !== 'resolved')
                <form action="{{ route('user.disputes.reply', $dispute->id) }}" method="POST">
                    @csrf
                    <div class="flex gap-4">
                        <input type="text" name="message" placeholder="Type your message here..." class="flex-1 bg-slate-50 border-none rounded-2xl px-6 py-4 focus:ring-2 focus:ring-[#1A2B3C] font-medium text-sm" required>
                        <button type="submit" class="bg-[#1A2B3C] text-white px-8 py-4 rounded-2xl font-black uppercase text-xs hover:bg-black transition shadow-xl">Send</button>
                    </div>
                </form>
            @else
                <div class="py-4 text-center">
                    <p class="text-slate-400 font-bold text-sm flex items-center justify-center gap-2">
                        <svg class="w-5 h-5 text-[#2ECC71]" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                        This dispute has been resolved and closed.
                    </p>
                </div>
            @endif
        </div>
    </div>

    <!-- CUSTOM RESOLVE CONFIRMATION MODAL -->
    <div x-show="showResolveModal" class="fixed inset-0 z-[150] overflow-y-auto" x-cloak>
        <!-- Backdrop -->
        <div x-show="showResolveModal" x-transition.opacity @click="showResolveModal = false" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm"></div>

        <!-- Modal Content -->
        <div class="relative min-h-screen flex items-center justify-center p-4">
            <div x-show="showResolveModal" 
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 translate-y-8 scale-95"
                 x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                 class="bg-white w-full max-w-md rounded-[50px] p-12 shadow-2xl text-center border border-slate-100">
                
                <!-- Success Icon -->
                <div class="mx-auto flex items-center justify-center h-24 w-24 rounded-[35px] bg-emerald-50 text-[#2ECC71] mb-8 shadow-inner">
                    <svg class="h-12 w-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                
                <h3 class="text-3xl font-black text-[#1A2B3C] mb-3 tracking-tighter">Issue Resolved?</h3>
                <p class="text-slate-500 mb-10 leading-relaxed font-medium">By marking this as resolved, you confirm that the host has addressed your concerns. This ticket will be closed.</p>
                
                <div class="flex flex-col sm:flex-row gap-4">
                    <button @click="showResolveModal = false" 
                            class="flex-1 py-4 rounded-2xl bg-slate-100 text-slate-600 font-bold hover:bg-slate-200 transition">
                        Wait, not yet
                    </button>
                    
                    <form action="{{ route('user.disputes.resolve', $dispute->id) }}" method="POST" class="flex-1">
                        @csrf @method('PATCH')
                        <button type="submit" 
                                class="w-full py-4 rounded-2xl bg-[#2ECC71] text-white font-bold hover:bg-emerald-600 transition shadow-xl shadow-green-100">
                            Yes, it's fixed
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

</div>

@include('partials.user-footer')