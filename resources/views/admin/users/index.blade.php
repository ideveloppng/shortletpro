@include('partials.admin-header')

<div x-data="{ tab: 'hosts' }">
    <header class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-10">
        <div>
            <h1 class="text-2xl md:text-3xl font-black text-[#1A2B3C] tracking-tighter">User Management</h1>
            <p class="text-slate-500 font-medium text-sm">Control platform access for Hosts and Guests.</p>
        </div>
    </header>

    <!-- Success Message -->
    @if(session('success'))
        <div class="mb-8 p-4 bg-emerald-50 border border-emerald-100 text-emerald-700 rounded-2xl font-bold text-sm">
            {{ session('success') }}
        </div>
    @endif

    <!-- RESPONSIVE TABS -->
    <div class="flex gap-4 md:gap-8 border-b border-slate-100 mb-8 overflow-x-auto scrollbar-hide">
        <button @click="tab = 'hosts'" 
                :class="tab === 'hosts' ? 'border-[#2ECC71] text-[#1A2B3C]' : 'border-transparent text-slate-400'" 
                class="pb-4 border-b-4 font-black uppercase text-[10px] tracking-widest transition whitespace-nowrap">
            Hosts ({{ $hosts->count() }})
        </button>
        <button @click="tab = 'customers'" 
                :class="tab === 'customers' ? 'border-[#2ECC71] text-[#1A2B3C]' : 'border-transparent text-slate-400'" 
                class="pb-4 border-b-4 font-black uppercase text-[10px] tracking-widest transition whitespace-nowrap">
            Customers ({{ $customers->count() }})
        </button>
    </div>

    <!-- TAB 1: HOSTS -->
    <div x-show="tab === 'hosts'" class="space-y-6">
        <div class="bg-white rounded-[32px] md:rounded-[40px] shadow-sm border border-slate-100 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse min-w-[600px]">
                    <thead class="bg-slate-50/50">
                        <tr>
                            <th class="p-6 text-[10px] font-black uppercase text-slate-400">Host Details</th>
                            <th class="p-6 text-[10px] font-black uppercase text-slate-400">Status</th>
                            <th class="p-6 text-[10px] font-black uppercase text-slate-400 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @forelse($hosts as $host)
                            <tr class="hover:bg-slate-50/30 transition">
                                <td class="p-6">
                                    <div class="flex items-center gap-4">
                                        <div class="w-10 h-10 rounded-full bg-slate-100 flex items-center justify-center font-bold text-[#1A2B3C] border border-white shadow-sm shrink-0">
                                            {{ strtoupper(substr($host->name, 0, 2)) }}
                                        </div>
                                        <div class="min-w-0">
                                            <p class="font-bold text-[#1A2B3C] truncate">{{ $host->name }}</p>
                                            <p class="text-xs text-slate-400 truncate">{{ $host->email }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="p-6">
                                    @if($host->is_approved)
                                        <span class="px-3 py-1 bg-emerald-50 text-emerald-600 rounded-lg text-[9px] font-black uppercase">Verified</span>
                                    @else
                                        <span class="px-3 py-1 bg-amber-50 text-amber-600 rounded-lg text-[9px] font-black uppercase">Pending</span>
                                    @endif
                                </td>
                                <td class="p-6 text-right">
                                    <form action="{{ route('admin.users.approve', $host->id) }}" method="POST">
                                        @csrf @method('PATCH')
                                        <button type="submit" 
                                                class="px-4 py-2 rounded-xl text-[9px] font-black uppercase tracking-widest transition
                                                {{ $host->is_approved ? 'bg-rose-50 text-rose-500' : 'bg-[#2ECC71] text-white' }}">
                                            {{ $host->is_approved ? 'Revoke' : 'Verify' }}
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="p-20 text-center text-slate-400 font-bold">No Hosts found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- TAB 2: CUSTOMERS -->
    <div x-show="tab === 'customers'" x-cloak class="space-y-6">
        <div class="bg-white rounded-[32px] md:rounded-[40px] shadow-sm border border-slate-100 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse min-w-[600px]">
                    <thead class="bg-slate-50/50">
                        <tr>
                            <th class="p-6 text-[10px] font-black uppercase text-slate-400">Customer</th>
                            <th class="p-6 text-[10px] font-black uppercase text-slate-400">Contact</th>
                            <th class="p-6 text-[10px] font-black uppercase text-slate-400">Joined</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @forelse($customers as $customer)
                            <tr class="hover:bg-slate-50/30 transition">
                                <td class="p-6">
                                    <p class="font-bold text-[#1A2B3C]">{{ $customer->name }}</p>
                                    <p class="text-[9px] font-black text-[#2ECC71] uppercase">Verified Guest</p>
                                </td>
                                <td class="p-6">
                                    <p class="text-sm text-slate-600">{{ $customer->email }}</p>
                                    <p class="text-xs text-slate-400">{{ $customer->phone ?? 'No phone' }}</p>
                                </td>
                                <td class="p-6">
                                    <p class="text-xs text-slate-400 font-bold uppercase">{{ $customer->created_at->format('M d, Y') }}</p>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="p-20 text-center text-slate-400 font-bold">No customers yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@include('partials.admin-footer')