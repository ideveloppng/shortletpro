@include('partials.admin-header')

<header class="mb-10">
    <h1 class="text-2xl md:text-3xl font-black text-[#1A2B3C] tracking-tighter">Financial Oversight</h1>
    <p class="text-slate-500 font-medium text-sm">Real-time platform revenue and transaction audit.</p>
</header>

<!-- QUICK STATS -->
<div class="grid grid-cols-1 sm:grid-cols-2 gap-6 mb-10">
    <div class="bg-white p-8 rounded-[40px] border border-slate-100 shadow-sm">
        <p class="text-[10px] font-black uppercase text-slate-400 tracking-widest mb-1">Total Transaction Volume</p>
        <p class="text-3xl font-black text-[#1A2B3C]">₦{{ number_format($allPayments->sum('total_price')) }}</p>
    </div>
    <div class="bg-[#1A2B3C] p-8 rounded-[40px] text-white shadow-xl shadow-blue-900/10">
        <p class="text-[10px] font-black uppercase text-slate-500 tracking-widest mb-1">Total Marketplace Fee (10%)</p>
        <p class="text-3xl font-black text-[#2ECC71]">₦{{ number_format($allPayments->sum('total_price') * 0.10) }}</p>
    </div>
</div>

<!-- TRANSACTION TABLE -->
<div class="bg-white rounded-[32px] md:rounded-[40px] shadow-sm border border-slate-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse min-w-[800px]">
            <thead class="bg-slate-50/50">
                <tr>
                    <th class="p-6 text-[10px] font-black uppercase text-slate-400">Ref ID</th>
                    <th class="p-6 text-[10px] font-black uppercase text-slate-400">Host / Property</th>
                    <th class="p-6 text-[10px] font-black uppercase text-slate-400">Guest</th>
                    <th class="p-6 text-[10px] font-black uppercase text-slate-400">Amount</th>
                    <th class="p-6 text-[10px] font-black uppercase text-slate-400 text-right">Date</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
                @foreach($allPayments as $payment)
                <tr class="hover:bg-slate-50/30 transition">
                    <td class="p-6 font-mono text-[10px] text-slate-400">#BK-{{ $payment->id }}</td>
                    <td class="p-6">
                        <p class="text-sm font-bold text-[#1A2B3C]">{{ $payment->apartment->user->name }}</p>
                        <p class="text-[10px] text-slate-400 font-bold uppercase">{{ $payment->apartment->name }}</p>
                    </td>
                    <td class="p-6 text-sm text-slate-600">{{ $payment->user->name }}</td>
                    <td class="p-6 font-black text-[#2ECC71]">₦{{ number_format($payment->total_price) }}</td>
                    <td class="p-6 text-right text-xs text-slate-400 font-bold uppercase">{{ $payment->updated_at->format('d M, Y') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="p-6 bg-slate-50/50 border-t border-slate-100">
        {{ $allPayments->links() }}
    </div>
</div>

@include('partials.admin-footer')