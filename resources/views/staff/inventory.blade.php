<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventory - RentHUB Staff</title>
    @include('partials.favicon')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#0a0a0a] text-white font-sans antialiased h-screen flex overflow-hidden">

    @include('staff._sidebar')

    @php
        $filtersActive = $q !== '' || $type !== 'all' || $state !== 'all';
    @endphp

    <main class="flex-1 flex flex-col h-full overflow-y-auto relative">
        <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-orange-500/5 rounded-full blur-[100px] pointer-events-none"></div>

        <header class="bg-[#111111]/80 backdrop-blur-md border-b border-gray-800 px-8 py-5 sticky top-0 z-10">
            <h2 class="text-xl font-bold">Inventory</h2>
            <p class="text-xs text-gray-500 mt-1">See what is available, what is rented out, and when each item is free again.</p>
        </header>

        <div class="p-8 space-y-6 relative">
            @if(session('success'))
                <div class="bg-green-500/10 text-green-500 p-4 rounded-lg border border-green-500/30 font-bold text-sm">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="bg-red-500/10 text-red-500 p-4 rounded-lg border border-red-500/30 font-bold text-sm">{{ session('error') }}</div>
            @endif

            <!-- Summary -->
            <div class="grid grid-cols-3 gap-4">
                <div class="bg-[#1a1a1a] border border-gray-800 rounded-2xl p-5"><p class="text-gray-400 text-[11px] font-bold uppercase tracking-widest">Listed</p><p class="text-4xl font-black mt-2">{{ $totals['all'] }}</p></div>
                <div class="bg-[#1a1a1a] border border-gray-800 rounded-2xl p-5"><p class="text-gray-400 text-[11px] font-bold uppercase tracking-widest">Available</p><p class="text-4xl font-black mt-2 text-green-400">{{ $totals['available'] }}</p></div>
                <div class="bg-[#1a1a1a] border border-gray-800 rounded-2xl p-5"><p class="text-gray-400 text-[11px] font-bold uppercase tracking-widest">Rented out</p><p class="text-4xl font-black mt-2 text-orange-500">{{ $totals['rented'] }}</p></div>
            </div>

            <div class="bg-[#1a1a1a] border border-gray-800 rounded-2xl p-6">
                <form method="GET" action="{{ route('staff.inventory') }}" class="flex flex-col md:flex-row gap-2 mb-6">
                    <input type="text" name="q" value="{{ $q }}" placeholder="Search by name, brand or address"
                           class="flex-1 bg-[#2a2a2a] border border-gray-700 rounded-lg px-3 py-2 text-sm text-white placeholder-gray-500 focus:outline-none focus:border-orange-500">
                    <select name="type" class="bg-[#2a2a2a] border border-gray-700 rounded-lg px-3 py-2 text-sm text-white focus:outline-none focus:border-orange-500">
                        <option value="all" {{ $type === 'all' ? 'selected' : '' }}>Cars &amp; houses</option>
                        <option value="car" {{ $type === 'car' ? 'selected' : '' }}>Cars only</option>
                        <option value="house" {{ $type === 'house' ? 'selected' : '' }}>Houses only</option>
                    </select>
                    <select name="state" class="bg-[#2a2a2a] border border-gray-700 rounded-lg px-3 py-2 text-sm text-white focus:outline-none focus:border-orange-500">
                        <option value="all" {{ $state === 'all' ? 'selected' : '' }}>Any status</option>
                        <option value="available" {{ $state === 'available' ? 'selected' : '' }}>Available</option>
                        <option value="rented" {{ $state === 'rented' ? 'selected' : '' }}>Rented out</option>
                    </select>
                    <button type="submit" class="bg-orange-500 hover:bg-orange-600 text-black font-bold px-4 py-2 rounded-lg text-sm transition">Filter</button>
                    @if($filtersActive)
                        <a href="{{ route('staff.inventory') }}" class="text-center text-gray-400 hover:text-white font-bold px-3 py-2 text-sm">Clear</a>
                    @endif
                </form>

                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead>
                            <tr class="border-b border-gray-800 text-gray-400 text-xs uppercase tracking-wider">
                                <th class="pb-3">Item</th>
                                <th class="pb-3">Type</th>
                                <th class="pb-3">Rate</th>
                                <th class="pb-3">Status</th>
                                <th class="pb-3">Next reservation</th>
                                <th class="pb-3 text-right">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($items as $item)
                                @php
                                    $rented  = $item->isRented();
                                    $current = $item->currentBooking();
                                    $from    = $rented ? $item->availableFrom() : null;
                                    $upcoming = $item->blockingBookings()->first(fn ($b) => !$current || $b->id !== $current->id);
                                @endphp
                                <tr class="border-b border-gray-800/50 hover:bg-gray-800/20 transition">
                                    <td class="py-4 pr-4">
                                        <div class="flex items-center gap-3">
                                            <img src="{{ $item->imageUrl() }}" alt="" class="w-14 h-10 rounded-lg object-cover bg-gray-800 shrink-0 {{ $rented ? 'grayscale opacity-80' : '' }}">
                                            <div class="min-w-0">
                                                <p class="font-bold truncate">{{ $item->displayName() }}</p>
                                                <p class="text-xs text-gray-500 truncate">{{ $item->displaySubtitle() }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-4 pr-4 text-sm text-gray-300">{{ $item->typeKey() === 'car' ? 'Car' : 'House' }}</td>
                                    <td class="py-4 pr-4 text-sm"><span class="text-orange-500 font-bold">₱{{ number_format($item->priceValue(), 2) }}</span> <span class="text-gray-500">/ {{ $item->priceUnit() }}</span></td>
                                    <td class="py-4 pr-4">
                                        @if($rented)
                                            <span class="text-[11px] font-black uppercase tracking-wider px-2.5 py-1 rounded-full bg-red-500/15 text-red-400 border border-red-500/30">{{ $item->availabilityLabel() }}</span>
                                            @if($from)
                                                <p class="text-[11px] text-gray-500 mt-1">Free from {{ $from->format('M d, Y') }}</p>
                                            @endif
                                        @else
                                            <span class="text-[11px] font-black uppercase tracking-wider px-2.5 py-1 rounded-full bg-green-500/15 text-green-400 border border-green-500/30">Available</span>
                                        @endif
                                    </td>
                                    <td class="py-4 text-sm text-gray-300">
                                        @if($upcoming)
                                            {{ $upcoming->start_date->format('M d') }} → {{ $upcoming->end_date->format('M d, Y') }}
                                            <p class="text-xs text-gray-500">{{ $upcoming->reference() }}</p>
                                        @else
                                            <span class="text-gray-600">None</span>
                                        @endif
                                    </td>
                                    <td class="py-4 pl-4 text-right">
                                        <form method="POST" action="{{ route('staff.inventory.toggle', ['type' => $item->typeKey(), 'id' => $item->id]) }}"
                                              onsubmit="return confirm('{{ $item->isManuallyUnavailable() ? 'Make this item available again?' : 'Mark this item as unavailable? Customers will see it as unavailable.' }}');">
                                            @csrf
                                            @if($item->isManuallyUnavailable())
                                                <button type="submit" class="text-xs font-bold px-3 py-2 rounded-lg bg-green-500/10 text-green-400 border border-green-500/30 hover:bg-green-500 hover:text-black transition whitespace-nowrap">Make available</button>
                                            @else
                                                <button type="submit" class="text-xs font-bold px-3 py-2 rounded-lg bg-red-500/10 text-red-400 border border-red-500/30 hover:bg-red-500 hover:text-white transition whitespace-nowrap">Mark unavailable</button>
                                            @endif
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="6" class="py-12 text-center text-gray-500">{{ $filtersActive ? 'Nothing matches those filters.' : 'No cars or houses have been listed yet.' }}</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <p class="text-xs text-gray-600 mt-5">Listings are added and edited by the administrator.</p>
            </div>
        </div>
    </main>
</body>
</html>
