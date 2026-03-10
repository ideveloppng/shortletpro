<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    @foreach($apartments as $apartment)
    <div class="bg-white p-4 rounded-lg shadow-md border-t-4 border-indigo-500">
        <h3 class="text-xl font-bold">{{ $apartment->name }}</h3>
        <p class="text-gray-600">${{ $apartment->price_per_night }} / night</p>
        <div class="mt-4">
            <span class="px-2 py-1 bg-green-100 text-green-800 text-xs rounded">
                {{ $apartment->status }}
            </span>
        </div>
        <button class="mt-4 w-full bg-indigo-600 text-white py-2 rounded">Book Now</button>
    </div>
    @endforeach
</div>