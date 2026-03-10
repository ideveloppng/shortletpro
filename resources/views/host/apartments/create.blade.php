@include('partials.host-header')

<div class="p-4 lg:p-10 max-w-3xl">
    <h1 class="text-3xl font-extrabold mb-8">List New Property</h1>
    <form action="{{ route('host.apartments.store') }}" method="POST" enctype="multipart/form-data" class="bg-white p-8 rounded-[32px] shadow-sm border border-slate-100 space-y-6">
        @csrf
        
        <div>
            <label class="block text-sm font-bold text-slate-700 mb-2">Property Name</label>
            <input type="text" name="name" class="w-full border-slate-200 rounded-xl focus:ring-[#1A1D1F]" placeholder="e.g. Skyline Penthouse" required>
        </div>

        <div class="grid grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-2">Price per Night ($)</label>
                <input type="number" name="price_per_night" class="w-full border-slate-200 rounded-xl" required>
            </div>
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-2">Status</label>
                <select name="status" class="w-full border-slate-200 rounded-xl">
                    <option value="available">Available</option>
                    <option value="maintenance">Maintenance</option>
                </select>
            </div>
        </div>

        <div>
            <label class="block text-sm font-bold text-slate-700 mb-2">Full Address</label>
            <input type="text" name="address" class="w-full border-slate-200 rounded-xl" required>
        </div>

        <div class="p-6 border-2 border-dashed border-slate-200 rounded-2xl bg-slate-50">
            <label class="block text-sm font-bold text-slate-700 mb-2">Property Images</label>
            <input type="file" name="images[]" multiple class="w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-bold file:bg-[#1A2B3C] file:text-white hover:file:bg-black transition" required>
            <p class="text-[10px] text-slate-400 mt-2 italic">You can select multiple photos at once (JPEG, PNG).</p>
        </div>

        <div>
            <label class="block text-sm font-bold text-slate-700 mb-2">Description</label>
            <textarea name="description" rows="4" class="w-full border-slate-200 rounded-xl" placeholder="Describe the amenities and vibes..."></textarea>
        </div>

        <button type="submit" class="w-full bg-[#1A1D1F] text-white py-4 rounded-xl font-bold hover:bg-black transition">
            Publish Property
        </button>
    </form>
</div>