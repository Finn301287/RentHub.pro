<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Car - Admin</title>
    @include('partials.favicon')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#0a0a0a] text-white font-sans antialiased h-screen flex overflow-hidden">
    @include('admin._sidebar')
    <main class="flex-1 h-full overflow-y-auto">
    <div class="max-w-3xl mx-auto py-10 px-4">
        <div class="flex justify-between items-center mb-8">
            <h1 class="text-3xl font-bold text-orange-500">Edit Car: {{ $car->name }}</h1>
            <a href="{{ route('admin.cars.index') }}" class="text-gray-400 hover:text-white transition">← Back to List</a>
        </div>

        <div class="bg-[#1a1a1a] border border-gray-800 rounded-xl p-8">
            <form method="POST" action="{{ route('admin.cars.update', $car->id) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                
                <div class="mb-5">
                    <label class="block text-xs font-bold text-gray-400 mb-2 uppercase tracking-wide">Car Name</label>
                    <input type="text" name="name" value="{{ $car->name }}" required class="w-full bg-[#2a2a2a] border border-gray-700 rounded-lg px-4 py-3 text-white focus:outline-none focus:border-orange-500 transition">
                </div>

                <div class="mb-5">
                    <label class="block text-xs font-bold text-gray-400 mb-2 uppercase tracking-wide">Brand</label>
                    <input type="text" name="brand" value="{{ $car->brand }}" required class="w-full bg-[#2a2a2a] border border-gray-700 rounded-lg px-4 py-3 text-white focus:outline-none focus:border-orange-500 transition">
                </div>

                <div class="mb-5">
                    <label class="block text-xs font-bold text-gray-400 mb-2 uppercase tracking-wide">Price Per Day (₱)</label>
                    <input type="number" name="price_per_day" step="0.01" value="{{ $car->price_per_day }}" required class="w-full bg-[#2a2a2a] border border-gray-700 rounded-lg px-4 py-3 text-white focus:outline-none focus:border-orange-500 transition">
                </div>

                <div class="mb-8">
                    <label class="block text-xs font-bold text-gray-400 mb-2 uppercase tracking-wide">Current Image</label>
                    @if($car->image)
                        <img src="{{ asset('storage/' . $car->image) }}" class="w-32 h-24 object-cover rounded mb-4 border border-gray-700">
                    @else
                        <p class="text-gray-500 mb-4 text-sm">No image uploaded.</p>
                    @endif
                    <input type="file" name="image" class="w-full bg-[#2a2a2a] border border-gray-700 rounded-lg px-4 py-3 text-gray-400 focus:outline-none file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-orange-500 file:text-black hover:file:bg-orange-600 transition">
                    <p class="text-xs text-gray-500 mt-2">Leave blank if you don't want to change the image.</p>
                </div>

                <button type="submit" class="w-full bg-orange-500 hover:bg-orange-600 text-black font-bold text-lg py-3 rounded-lg transition">
                    UPDATE CAR
                </button>
            </form>
        </div>
    </div>
    </main>
</body>
</html>