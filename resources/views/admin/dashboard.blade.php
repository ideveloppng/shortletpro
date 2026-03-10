@include('partials.admin-header')

<header class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-10">
    <div>
        <h1 class="text-3xl font-black text-[#1A2B3C] tracking-tighter">Dashboard Overview</h1>
        <p class="text-slate-500 font-medium mt-1">Global platform financial and operational control center.</p>
    </div>
</header>

<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-6 mb-10">
    <div class="bg-white p-6 rounded-[32px] shadow-sm border border-slate-100 transition-all duration-300 hover:border-[#2ECC71]">
        <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Gross Volume</p>
        <p class="text-3xl font-black text-[#1A2B3C] tracking-tighter">₦{{ number_format($totalRevenue) }}</p>
    </div>
    
    <div class="bg-white p-6 rounded-[32px] shadow-sm border border-slate-100 transition-all duration-300 hover:border-[#2ECC71]">
        <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Earnings (10%)</p>
        <p class="text-3xl font-black text-[#2ECC71] tracking-tighter">₦{{ number_format($platformEarnings) }}</p>
    </div>

    <a href="{{ route('admin.disputes.index') }}" class="bg-white p-6 rounded-[32px] shadow-sm border border-slate-100 transition-all duration-300 {{ $activeDisputesCount > 0 ? 'hover:border-rose-500' : 'hover:border-emerald-500' }} group">
        <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Active Disputes</p>
        <p class="text-3xl font-black {{ $activeDisputesCount > 0 ? 'text-rose-500' : 'text-slate-300' }} tracking-tighter">{{ $activeDisputesCount }}</p>
    </a>

    <div class="bg-white p-6 rounded-[32px] shadow-sm border border-slate-100 transition-all duration-300 hover:border-amber-500">
        <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Pending Approvals</p>
        <p class="text-3xl font-black {{ $pendingApprovals > 0 ? 'text-amber-500' : 'text-slate-300' }} tracking-tighter">{{ $pendingApprovals }}</p>
    </div>
</div>

<div class="grid grid-cols-1 xl:grid-cols-12 gap-8 mb-10">
    <div class="xl:col-span-8 bg-white rounded-[40px] shadow-sm border border-slate-100 p-8">
        <h3 class="font-black text-[#1A2B3C] uppercase text-xs tracking-widest mb-8">Revenue Performance (₦)</h3>
        <div class="relative h-[350px] w-full">
            <canvas id="adminRevenueChart"></canvas>
        </div>
    </div>

    <div class="xl:col-span-4 bg-white rounded-[40px] shadow-sm border border-slate-100 overflow-hidden flex flex-col">
        <div class="p-6 border-b border-slate-50 flex justify-between items-center bg-slate-50/20">
            <h3 class="font-bold text-[#1A2B3C]">Recent Activity</h3>
        </div>
        <div class="divide-y divide-slate-50 overflow-y-auto flex-1">
            @foreach($recentActivity as $activity)
            <div class="p-5 flex gap-4 items-start hover:bg-slate-50 transition">
                <div class="w-2 h-2 mt-1.5 rounded-full flex-shrink-0 {{ $activity->status == 'confirmed' ? 'bg-[#2ECC71]' : 'bg-amber-400' }}"></div>
                <div class="flex-1">
                    <p class="text-xs font-bold text-slate-900 leading-tight">{{ $activity->guest_name }} booked {{ $activity->apartment->name }}</p>
                    <p class="text-[10px] font-black text-[#1A2B3C] mt-1">₦{{ number_format($activity->total_price) }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('adminRevenueChart').getContext('2d');
        if (window.revenueChartInstance) { window.revenueChartInstance.destroy(); }
        window.revenueChartInstance = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: {!! json_encode($months) !!},
                datasets: [{
                    label: 'Gross Revenue (₦)',
                    data: {!! json_encode($revenueData) !!},
                    backgroundColor: '#1A2B3C',
                    borderRadius: 12,
                    barThickness: 45
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            color: '#94A3B8',
                            font: { size: 10, weight: '600' },
                            // THE FIX: Changed from $ to ₦
                            callback: function(value) { return '₦' + value.toLocaleString(); }
                        }
                    },
                    x: { ticks: { color: '#94A3B8', font: { size: 10, weight: '600' } } }
                }
            }
        });
    });
</script>

@include('partials.admin-footer')