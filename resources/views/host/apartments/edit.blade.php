@include('partials.host-header')

<div class="p-4 lg:p-10 max-w-3xl">
    <div class="flex items-center gap-4 mb-8">
        <a href="{{ route('host.apartments.index') }}" class="p-2 bg-white rounded-xl shadow-sm text-slate-400 hover:text-slate-900 transition">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
        </a>
        <h1 class="text-3xl font-extrabold text-slate-900">Edit Property</h1>
    </div>

    <!-- Display Validation Errors -->
    @if ($errors->any())
        <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-500 text-red-700 rounded-lg">
            <p class="font-bold">Please fix the following:</p>
            <ul class="list-disc ml-5 mt-1 text-sm">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('host.apartments.update', $apartment->id) }}" method="POST" enctype="multipart/form-data" class="bg-white p-8 rounded-[32px] shadow-sm border border-slate-100 space-y-6">
        @csrf
        @method('PUT') <!-- IMPORTANT: HTML forms only support POST, so we tell Laravel this is an Update -->
        
        <div>
            <label class="block text-sm font-bold text-slate-700 mb-2">Property Name</label>
            <input type="text" name="name" value="{{ old('name', $apartment->name) }}" class="w-full border-slate-200 rounded-xl focus:ring-[#1A1D1F]" required>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-2">Price per Night ($)</label>
                <input type="number" name="price_per_night" value="{{ old('price_per_night', $apartment->price_per_night) }}" class="w-full border-slate-200 rounded-xl" required>
            </div>
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-2">Status</label>
                <select name="status" class="w-full border-slate-200 rounded-xl">
                    <option value="available" {{ $apartment->status == 'available' ? 'selected' : '' }}>Available</option>
                    <option value="maintenance" {{ $apartment->status == 'maintenance' ? 'selected' : '' }}>Maintenance</option>
                </select>
            </div>
        </div>

        <div>
            <label class="block text-sm font-bold text-slate-700 mb-2">Full Address</label>
            <input type="text" name="address" value="{{ old('address', $apartment->address) }}" class="w-full border-slate-200 rounded-xl" required>
        </div>

        <!-- CURRENT IMAGES PREVIEW -->
        <div>
            <label class="block text-sm font-bold text-slate-700 mb-2">Current Images</label>
            <div class="grid grid-cols-3 gap-4 mb-4">
                @if($apartment->images)
                    @foreach($apartment->images as $img)
                        <div class="relative group">
                            <img src="{{ asset('storage/' . $img) }}" class="w-full h-24 object-cover rounded-xl border border-slate-100">
                        </div>
                    @endforeach
                @endif
            </div>
            
            <div class="p-6 border-2 border-dashed border-slate-200 rounded-2xl bg-slate-50">
                <label class="block text-sm font-bold text-slate-700 mb-1">Replace Images</label>
                <p class="text-[10px] text-slate-400 mb-3 italic text-xs">Uploading new images will replace the current ones.</p>
                <input type="file" name="images[]" multiple class="w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-bold file:bg-[#1A2B3C] file:text-white transition">
            </div>
        </div>

        <div>
            <label class="block text-sm font-bold text-slate-700 mb-2">Description</label>
            <textarea name="description" rows="4" class="w-full border-slate-200 rounded-xl">{{ old('description', $apartment->description) }}</textarea>
        </div>

        <div class="flex gap-4">
            <a href="{{ route('host.apartments.index') }}" class="flex-1 text-center py-4 rounded-xl font-bold border border-slate-200 text-slate-600 hover:bg-slate-50 transition">Cancel</a>
            <button type="submit" class="flex-[2] bg-[#1A1D1F] text-white py-4 rounded-xl font-bold hover:bg-black transition shadow-lg">
                Update Property
            </button>
        </div>
    </form>
</div>

@include('partials.host-footer')