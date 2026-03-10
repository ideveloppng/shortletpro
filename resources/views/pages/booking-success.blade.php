@include('partials.header')

<div class="max-w-3xl mx-auto px-4 py-24 text-center">
    <!-- Success Icon -->
    <div class="w-20 h-20 bg-emerald-50 text-[#2ECC71] rounded-full flex items-center justify-center mx-auto mb-8">
        <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
    </div>
    
    <h1 class="text-4xl font-black text-slate-900 mb-2 tracking-tighter">Booking Requested!</h1>
    <p class="text-slate-500 mb-12">Total Amount Due: <span class="text-slate-900 font-bold">${{ number_format($booking->total_price) }}</span></p>

    <!-- UI Component with Alpine.js -->
    <div class="bg-white rounded-[40px] p-10 text-left border border-slate-100 shadow-xl" x-data="{ fileName: '' }">
        
        <h3 class="font-bold text-slate-900 mb-4 uppercase tracking-widest text-[10px]">Step 1: Transfer Payment</h3>
        <div class="bg-slate-50 p-6 rounded-2xl border border-slate-100 mb-10">
            <p class="text-sm text-slate-600 mb-2">Account: <b class="text-slate-900">StaySync Mgmt</b></p>
            <p class="text-sm text-slate-600 mb-2">Number: <b class="text-slate-900">0123456789</b></p>
            <p class="text-sm text-slate-600">Bank: <b class="text-slate-900">LodgeHub Central Bank</b></p>
        </div>

        <h3 class="font-bold text-slate-900 mb-4 uppercase tracking-widest text-[10px]">Step 2: Upload Receipt</h3>
        
        <form action="{{ route('bookings.receipt.upload', $booking->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="relative group border-2 border-dashed rounded-2xl p-8 text-center transition cursor-pointer"
                 :class="fileName ? 'border-[#2ECC71] bg-green-50/30' : 'border-slate-200 hover:border-[#2ECC71]'">
                
                <!-- Hidden Input -->
                <input type="file" name="receipt" 
                       class="absolute inset-0 w-full h-full opacity-0 cursor-pointer" 
                       required
                       x-on:change="fileName = $event.target.files[0].name">
                
                <div class="text-slate-400">
                    <!-- Icon changes if file is selected -->
                    <template x-if="!fileName">
                        <svg class="w-8 h-8 mx-auto mb-2 group-hover:text-[#2ECC71]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path>
                        </svg>
                    </template>
                    <template x-if="fileName">
                        <svg class="w-8 h-8 mx-auto mb-2 text-[#2ECC71]" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4z" clip-rule="evenodd"></path>
                        </svg>
                    </template>

                    <!-- Text changes if file is selected -->
                    <p class="text-xs font-bold uppercase tracking-widest" 
                       x-text="fileName ? 'File Selected:' : 'Click to Select Receipt Image'"></p>
                    
                    <p class="text-sm font-bold text-slate-900 mt-1" x-show="fileName" x-text="fileName"></p>
                </div>
            </div>

            <!-- Submit Button -->
            <button type="submit" 
                    class="mt-8 w-full bg-[#1A2B3C] text-white py-5 rounded-2xl font-black hover:bg-black transition shadow-xl disabled:opacity-50"
                    :disabled="!fileName">
                Upload & Finish
            </button>
        </form>
    </div>
</div>

@include('partials.footer')