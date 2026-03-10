@include('partials.host-header')

<div class="p-4 lg:p-10">
    <h1 class="text-3xl font-extrabold mb-1 text-slate-900 leading-tight">Good morning, {{ explode(' ', Auth::user()->name)[0] }}</h1>
    <p class="text-sm text-slate-400 font-medium mb-10">Here's how your properties are performing.</p>

    <!-- STATS GRID (Actual Data) -->
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-6 mb-10">
        <!-- Earnings -->
        <div class="bg-white p-6 rounded-[32px] shadow-sm border border-slate-50">
            <div class="flex justify-between items-start mb-4">
                <div class="p-3 bg-green-50 rounded-2xl text-green-500 text-sm">💵</div>
            </div>
            <p class="text-[11px] font-bold text-slate-400 uppercase tracking-widest">Total Earnings</p>
            <p class="text-2xl font-extrabold text-slate-900">${{ number_format($totalEarnings) }}</p>
        </div>

        <!-- Active Listings -->
        <div class="bg-white p-6 rounded-[32px] shadow-sm border border-slate-50">
            <div class="flex justify-between items-start mb-4">
                <div class="p-3 bg-blue-50 rounded-xl text-blue-500 text-sm">📋</div>
            </div>
            <p class="text-[11px] font-bold text-slate-400 uppercase tracking-widest">Active Listings</p>
            <p class="text-2xl font-extrabold text-slate-900">{{ $activeListingsCount }}</p>
        </div>

        <!-- Average Rating (Placeholder for now) -->
        <div class="bg-white p-6 rounded-[32px] shadow-sm border border-slate-50">
            <div class="flex justify-between items-start mb-4">
                <div class="p-3 bg-orange-50 rounded-xl text-orange-500 text-sm">⭐</div>
            </div>
            <p class="text-[11px] font-bold text-slate-400 uppercase tracking-widest">Platform Rating</p>
            <p class="text-2xl font-extrabold text-slate-900">4.9</p>
        </div>

        <!-- Check-outs -->
        <div class="bg-white p-6 rounded-[32px] shadow-sm border border-slate-50">
            <div class="flex justify-between items-start mb-4">
                <div class="p-3 bg-rose-50 rounded-xl text-rose-500 text-sm">🚪</div>
                @if($checkoutsToday > 0)
                <span class="text-[8px] font-bold text-rose-500 bg-rose-50 px-2 py-0.5 rounded-full uppercase">Action Required</span>
                @endif
            </div>
            <p class="text-[11px] font-bold text-slate-400 uppercase tracking-widest">Check-outs Today</p>
            <p class="text-2xl font-extrabold text-slate-900">{{ $checkoutsToday }}</p>
        </div>
    </div>

    <!-- PERFORMANCE & TOP PROPERTIES -->
    <div class="grid grid-cols-1 xl:grid-cols-3 gap-8">
        <!-- Revenue Chart Card -->
        <div class="xl:col-span-2 bg-white rounded-[32px] p-8 shadow-sm border border-slate-50">
            <h3 class="font-extrabold text-lg mb-6">Property Performance</h3>
            <div class="h-[300px]">
                <canvas id="revenueChart"></canvas>
            </div>
        </div>

        <!-- Top Properties Side List -->
        <div class="bg-white rounded-[32px] p-8 shadow-sm border border-slate-50">
            <div class="flex justify-between items-center mb-8">
                <h3 class="font-extrabold text-lg">Top Properties</h3>
                <a href="{{ route('host.apartments.index') }}" class="text-[10px] font-bold text-slate-400 uppercase underline">View All</a>
            </div>
            <div class="space-y-6">
                @forelse($topProperties as $prop)
                <div class="flex items-center gap-4">
                    <div class="w-14 h-14 rounded-2xl bg-slate-100 overflow-hidden shrink-0 border border-slate-50">
                        <img src="{{ asset('storage/' . ($prop->images[0] ?? 'default.jpg')) }}" class="w-full h-full object-cover">
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="font-bold text-sm text-slate-900 truncate">{{ $prop->name }}</p>
                        <p class="text-[10px] text-slate-400 font-bold uppercase">{{ $prop->bookings_count }} Bookings</p>
                    </div>
                    <p class="text-sm font-black text-[#2ECC71]">${{ number_format($prop->price_per_night) }}</p>
                </div>
                @empty
                <p class="text-center py-10 text-slate-300 text-sm">No bookings recorded yet.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>

<!-- Chart.js Injection -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('revenueChart').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: {!! json_encode($months) !!},
            datasets: [{
                label: 'Monthly Revenue ($)',
                data: {!! json_encode($revenueData) !!},
                borderColor: '#2ECC71',
                backgroundColor: 'rgba(46, 204, 113, 0.1)',
                borderWidth: 4,
                tension: 0.4,
                fill: true,
                pointBackgroundColor: '#fff',
                pointBorderColor: '#2ECC71',
                pointBorderWidth: 2,
                pointRadius: 6
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                y: { beginAtZero: true, grid: { display: false } },
                x: { grid: { display: false } }
            }
        }
    });
</script>

@include('partials.host-footer')