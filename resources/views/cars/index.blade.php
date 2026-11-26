<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Cars - Admin</title>
    @include('partials.favicon')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#0a0a0a] text-white font-sans antialiased min-h-screen">
    <div class="max-w-7xl mx-auto py-10 px-4">
        <div class="flex justify-between items-center mb-8">
            <h1 class="text-3xl font-bold text-orange-500">Manage Cars</h1>
            <div class="flex gap-4">
                <a href="{{ route('admin.dashboard') }}" class="text-gray-400 hover:text-white transition py-2">← Back to Dashboard</a>
                <a href="{{ route('admin.cars.create') }}" class="bg-orange-500 hover:bg-orange-600 text-black font-bold py-2 px-6 rounded-lg transition">+ Add New Car</a>
            </div>
        </div>

        @if(session('success'))
            <div class="bg-green-500/10 text-green-500 p-4 rounded-lg mb-6 border border-green-500/20">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-[#1a1a1a] border border-gray-800 rounded-xl overflow-hidden">
            <table class="w-full text-left">
                <thead class="bg-[#222] border-b border-gray-800 text-gray-400 text-sm uppercase">
                    <tr>
                        <th class="p-4">Image</th>
                        <th class="p-4">Name</th>
                        <th class="p-4">Brand</th>
                        <th class="p-4">Price/Day</th>
                        <th class="p-4">Status</th>
                        <th class="p-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($cars as $car)
                        <tr class="border-b border-gray-800/50 hover:bg-gray-800/30 transition">
                            <td class="p-4">
                                <img src="{{ $car->image ? asset('storage/' . $car->image) : 'https://images.unsplash.com/photo-1494976388531-d1058494cdd8?q=80&w=100' }}" class="w-16 h-12 object-cover rounded">
                            </td>
                            <td class="p-4 font-bold">{{ $car->name }}</td>
                            <td class="p-4 text-gray-400">{{ $car->brand }}</td>
                            <td class="p-4 text-orange-500 font-bold">₱{{ number_format($car->price_per_day, 2) }}</td>
                            <td class="p-4">
                                <span class="bg-green-500/20 text-green-500 px-3 py-1 rounded-full text-xs font-bold uppercase">{{ $car->status }}</span>
                            </td>
                            <td class="p-4 flex space-x-2">
                                <a href="{{ route('admin.cars.edit', $car->id) }}" class="bg-blue-500/20 text-blue-500 hover:bg-blue-500 hover:text-white px-3 py-1 rounded text-sm transition">Edit</a>
                                <form method="POST" action="{{ route('admin.cars.destroy', $car->id) }}" onsubmit="return confirm('Are you sure you want to delete this car?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="bg-red-500/20 text-red-500 hover:bg-red-500 hover:text-white px-3 py-1 rounded text-sm transition">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="p-8 text-center text-gray-500">No cars found in the database.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>