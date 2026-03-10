@include('partials.host-header')

<!-- Main Container with Alpine.js State -->
<div class="p-4 lg:p-10" x-data="{ showDeleteModal: false, deleteUrl: '' }">
    
    <!-- Header Section -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-10">
        <div>
            <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">My Properties</h1>
            <p class="text-slate-500 font-medium mt-1">Manage your active listings and availability.</p>
        </div>
        <a href="{{ route('host.apartments.create') }}" class="w-full md:w-auto bg-[#1A1D1F] text-white px-6 py-4 rounded-2xl font-bold flex items-center justify-center gap-2 hover:bg-black transition shadow-lg shadow-slate-200">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            List New Property
        </a>
    </div>

    <!-- Success Message Alert -->
    @if(session('success'))
        <div class="mb-8 p-4 bg-emerald-50 border border-emerald-100 rounded-2xl flex items-center gap-3 text-emerald-700 animate-fade-in-down">
            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
            <span class="font-bold text-sm">{{ session('success') }}</span>
        </div>
    @endif

    <!-- Properties Table Card -->
    <div class="bg-white rounded-[32px] shadow-sm border border-slate-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/50">
                        <th class="p-6 text-[10px] font-bold text-slate-400 uppercase tracking-widest">Property Details</th>
                        <th class="p-6 text-[10px] font-bold text-slate-400 uppercase tracking-widest">Price / Night</th>
                        <th class="p-6 text-[10px] font-bold text-slate-400 uppercase tracking-widest">Status</th>
                        <th class="p-6 text-[10px] font-bold text-slate-400 uppercase tracking-widest text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($apartments as $apartment)
                    <tr class="hover:bg-slate-50/30 transition group">
                        <!-- Property Info -->
                        <td class="p-6">
                            <div class="flex items-center gap-4">
                                <!-- Preview Image (First one from array) -->
                                <div class="w-16 h-16 rounded-2xl bg-slate-100 overflow-hidden flex-shrink-0 border border-slate-100">
                                    @if($apartment->images && count($apartment->images) > 0)
                                        <img src="{{ asset('storage/' . $apartment->images[0]) }}" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center text-slate-300 italic text-[10px]">No Image</div>
                                    @endif
                                </div>
                                <div>
                                    <p class="font-bold text-slate-900 leading-tight mb-1">{{ $apartment->name }}</p>
                                    <p class="text-xs text-slate-400 flex items-center gap-1">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path></svg>
                                        {{ Str::limit($apartment->address, 35) }}
                                    </p>
                                </div>
                            </div>
                        </td>

                        <!-- Price -->
                        <td class="p-6">
                            <span class="text-lg font-extrabold text-slate-900">${{ number_format($apartment->price_per_night) }}</span>
                        </td>

                        <!-- Status Badge -->
                        <td class="p-6">
                            <span class="px-3 py-1.5 rounded-full text-[10px] font-bold uppercase tracking-wider
                                {{ $apartment->status == 'available' ? 'bg-emerald-50 text-emerald-600' : 'bg-amber-50 text-amber-600' }}">
                                {{ $apartment->status }}
                            </span>
                        </td>

                        <!-- Action Buttons -->
                        <td class="p-6 text-right">
                            <div class="flex items-center justify-end gap-4">
                                <a href="{{ route('host.apartments.edit', $apartment->id) }}" class="text-sm font-bold text-indigo-500 hover:text-indigo-700 transition flex items-center gap-1">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                    Edit
                                </a>
                                
                                <button @click="showDeleteModal = true; deleteUrl = '{{ route('host.apartments.destroy', $apartment->id) }}'" 
                                        class="text-sm font-bold text-red-400 hover:text-red-600 transition flex items-center gap-1">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                    Delete
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="p-20 text-center">
                            <div class="flex flex-col items-center justify-center">
                                <div class="bg-slate-50 p-6 rounded-full mb-4 text-slate-300">
                                    <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-10V4m-5 4h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M15 14h.01M12 17h.01M15 17h.01"></path></svg>
                                </div>
                                <h3 class="text-xl font-bold text-slate-900">No properties yet</h3>
                                <p class="text-slate-500 mb-6">List your first apartment to start earning.</p>
                                <a href="{{ route('host.apartments.create') }}" class="bg-[#1A1D1F] text-white px-6 py-3 rounded-xl font-bold">+ New Listing</a>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- DELETE CONFIRMATION MODAL -->
    <div x-show="showDeleteModal" 
         class="fixed inset-0 z-[100] overflow-y-auto" 
         x-cloak>
        
        <!-- Backdrop -->
        <div x-show="showDeleteModal" 
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             @click="showDeleteModal = false"
             class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm"></div>

        <!-- Modal Content -->
        <div class="relative min-h-screen flex items-center justify-center p-4">
            <div x-show="showDeleteModal" 
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                 x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave="transition ease-in duration-200"
                 x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                 class="relative bg-white w-full max-w-md rounded-[40px] p-10 shadow-2xl text-center">
                
                <!-- Danger Icon -->
                <div class="mx-auto flex items-center justify-center h-24 w-24 rounded-full bg-red-50 mb-8">
                    <svg class="h-12 w-12 text-red-500 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                </div>

                <h3 class="text-3xl font-black text-slate-900 mb-3 tracking-tighter">Delete Property?</h3>
                <p class="text-slate-500 mb-10 leading-relaxed font-medium">
                    This will permanently remove the listing and all its images from LodgeHub. This action is irreversible.
                </p>

                <!-- Buttons -->
                <div class="flex flex-col sm:flex-row gap-4">
                    <button @click="showDeleteModal = false" 
                            class="flex-1 px-8 py-4 rounded-2xl bg-slate-100 text-slate-600 font-bold hover:bg-slate-200 transition">
                        Cancel
                    </button>
                    
                    <form :action="deleteUrl" method="POST" class="flex-1">
                        @csrf
                        @method('DELETE')
                        <button type="submit" 
                                class="w-full px-8 py-4 rounded-2xl bg-red-500 text-white font-bold hover:bg-red-600 transition shadow-xl shadow-red-200">
                            Yes, delete
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@include('partials.host-footer')