<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Car - RentHUB Admin</title>
    @include('partials.favicon')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#0a0a0a] text-white font-sans antialiased h-screen flex overflow-hidden">
    @include('admin._sidebar')
    <main class="flex-1 h-full overflow-y-auto">
    <div class="max-w-3xl mx-auto py-10 px-4">
        <div class="flex justify-between items-center mb-8">
            <h1 class="text-3xl font-bold text-orange-500">Add New Car</h1>
            <a href="{{ route('admin.cars.index') }}" class="text-gray-400 hover:text-white transition font-bold">← Back to Cars</a>
        </div>

        <div class="bg-[#1a1a1a] border border-gray-800 rounded-2xl p-8 shadow-2xl">
            <form method="POST" action="{{ route('admin.cars.store') }}" enctype="multipart/form-data">
                @csrf
                
                <div class="mb-6">
                    <label class="block text-xs font-bold text-gray-400 mb-2 uppercase tracking-wide">Car Name</label>
                    <input type="text" name="name" required class="w-full bg-[#2a2a2a] border border-gray-700 rounded-lg px-4 py-3 text-white focus:outline-none focus:border-orange-500 transition" placeholder="e.g., Toyota Vios">
                </div>

                <div class="mb-6">
                    <label class="block text-xs font-bold text-gray-400 mb-2 uppercase tracking-wide">Brand</label>
                    <input type="text" name="brand" required class="w-full bg-[#2a2a2a] border border-gray-700 rounded-lg px-4 py-3 text-white focus:outline-none focus:border-orange-500 transition" placeholder="e.g., Toyota">
                </div>

                <div class="mb-6">
                    <label class="block text-xs font-bold text-gray-400 mb-2 uppercase tracking-wide">Price Per Day (₱)</label>
                    <input type="number" name="price_per_day" step="0.01" required class="w-full bg-[#2a2a2a] border border-gray-700 rounded-lg px-4 py-3 text-white focus:outline-none focus:border-orange-500 transition" placeholder="2500.00">
                </div>

                <div class="mb-8">
                    <label class="block text-xs font-bold text-gray-400 mb-2 uppercase tracking-wide">Car Image</label>
                    <input type="file" name="image" class="w-full bg-[#2a2a2a] border border-gray-700 rounded-lg px-4 py-3 text-gray-400 focus:outline-none file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-orange-500 file:text-black hover:file:bg-orange-600 transition">
                    <p class="text-xs text-gray-500 mt-2">Accepted formats: JPG, PNG, GIF. Max size 2MB.</p>
                </div>

                <button type="submit" class="w-full bg-orange-500 hover:bg-orange-600 text-black font-bold text-lg py-4 rounded-xl transition shadow-[0_0_15px_rgba(249,115,22,0.3)] hover:shadow-[0_0_25px_rgba(249,115,22,0.5)]">
                    SAVE CAR
                </button>
            </form>
        </div>
    </div>
    </main>
</body>
</html>