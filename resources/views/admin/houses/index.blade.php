<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Houses - RentHUB Admin</title>
    @include('partials.favicon')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#0a0a0a] text-white font-sans antialiased h-screen flex overflow-hidden">
    @include('admin._sidebar')
    <main class="flex-1 h-full overflow-y-auto">
    <div class="max-w-7xl mx-auto py-10 px-4">
        
        <div class="mb-8">
            <div class="flex justify-between items-center mb-6">
                <div>
                    <h1 class="text-3xl font-bold text-orange-500">Manage Houses</h1>
                    <p class="text-gray-400">View, edit, archive, or restore properties.</p>
                </div>
                <div class="flex gap-4">
                    <a href="{{ route('admin.dashboard') }}" class="text-gray-400 hover:text-white transition py-2 font-bold">← Back to Dashboard</a>
                    <a href="{{ route('admin.houses.create') }}" class="bg-orange-500 hover:bg-orange-600 text-black font-bold py-2 px-6 rounded-lg transition shadow-lg">+ Add New House</a>
                </div>
            </div>

            <form method="GET" action="{{ route('admin.houses.index') }}" class="relative max-w-md">
                <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Search by title or address..." 
                       class="w-full bg-[#1a1a1a] border border-gray-700 rounded-xl py-3 pl-12 pr-4 text-white focus:outline-none focus:border-orange-500 transition shadow-lg">
                <svg class="w-5 h-5 text-gray-400 absolute left-4 top-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                @if($search)<a href="{{ route('admin.houses.index') }}" class="absolute right-4 top-3.5 text-gray-500 hover:text-white text-sm font-bold">Clear</a>@endif
            </form>
        </div>

        @if(session('success'))
            <div class="bg-green-500/10 text-green-500 p-4 rounded-xl mb-6 text-sm font-bold border border-green-500/20">{{ session('success') }}</div>
        @endif

        <div class="bg-[#1a1a1a] border border-gray-800 rounded-2xl overflow-hidden shadow-2xl">
            <table class="w-full text-left">
                <thead class="bg-[#222] border-b border-gray-800 text-gray-400 text-xs uppercase tracking-wider">
                    <tr>
                        <th class="p-5">Property</th>
                        <th class="p-5">Address</th>
                        <th class="p-5">Price/Month</th>
                        <th class="p-5">Status</th>
                        <th class="p-5 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($houses as $house)
                        <tr class="border-b border-gray-800/50 hover:bg-gray-800/30 transition {{ $house->trashed() ? 'opacity-50 bg-red-900/10' : '' }}">
                            <td class="p-5">
                                <div class="flex items-center gap-4">
                                    <img src="{{ $house->image ? asset('storage/' . $house->image) : 'https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?q=80&w=100' }}" class="w-16 h-12 object-cover rounded-lg border border-gray-700 {{ $house->trashed() ? 'grayscale' : '' }}">
                                    <p class="font-bold text-white">{{ $house->title }}</p>
                                </div>
                            </td>
                            <td class="p-5 text-gray-400">{{ $house->address }}</td>
                            <td class="p-5 text-orange-500 font-bold">₱{{ number_format($house->price_per_month, 2) }}</td>
                            <td class="p-5">
                                @if($house->trashed())
                                    <span class="bg-red-500/20 text-red-500 px-3 py-1 rounded-full text-xs font-bold uppercase">Archived</span>
                                @else
                                    <span class="bg-green-500/20 text-green-500 px-3 py-1 rounded-full text-xs font-bold uppercase">Active</span>
                                @endif
                            </td>
                            <td class="p-5 text-right">
                                @if($house->trashed())
                                    <div class="flex justify-end gap-2">
                                        <form method="POST" action="{{ route('admin.houses.restore', $house->id) }}">
                                            @csrf
                                            <button type="submit" class="bg-green-500/20 text-green-400 hover:bg-green-500 hover:text-black px-4 py-2 rounded-lg text-sm font-bold transition border border-green-500/30">Restore</button>
                                        </form>
                                        <form method="POST" action="{{ route('admin.houses.forceDelete', $house->id) }}" onsubmit="return confirm('PERMANENTLY delete this house? This cannot be undone.');">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="bg-red-600/20 text-red-500 hover:bg-red-600 hover:text-white px-4 py-2 rounded-lg text-sm font-bold transition border border-red-600/30">Delete Forever</button>
                                        </form>
                                    </div>
                                @else
                                    <div class="flex justify-end gap-2">
                                        <a href="{{ route('admin.houses.edit', $house->id) }}" class="bg-blue-500/20 text-blue-400 hover:bg-blue-500 hover:text-white px-4 py-2 rounded-lg text-sm font-bold transition">Edit</a>
                                        <form method="POST" action="{{ route('admin.houses.destroy', $house->id) }}" onsubmit="return confirm('Move this house to archive?');">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="bg-orange-500/20 text-orange-500 hover:bg-orange-500 hover:text-black px-4 py-2 rounded-lg text-sm font-bold transition border border-orange-500/30">Archive</button>
                                        </form>
                                    </div>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="p-10 text-center text-gray-500">No houses found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    </main>
</body>
</html>