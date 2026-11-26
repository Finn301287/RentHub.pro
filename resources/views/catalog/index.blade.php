<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $type === 'car' ? 'Cars' : 'Houses' }} for Rent - {{ \App\Models\Setting::get('site_name', 'RentHUB') }}</title>
    @include('partials.favicon')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .cat-grid{display:grid;grid-template-columns:1fr;gap:1.5rem}
        .cat-toolbar{display:flex;flex-direction:column;gap:1rem}
        .cat-search{display:flex;gap:.75rem;flex-wrap:wrap}
        .cat-stats{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:.75rem}
        @media(min-width:700px){.cat-grid{grid-template-columns:repeat(2,minmax(0,1fr))}}
        @media(min-width:1024px){
            .cat-grid{grid-template-columns:repeat(3,minmax(0,1fr))}
            .cat-toolbar{flex-direction:row;align-items:center;justify-content:space-between}
        }
    </style>
</head>
<body class="bg-[#0a0a0a] text-white font-sans antialiased min-h-screen">

@include('partials.public-nav', ['active' => $type])

@php
    $routeName = $type === 'car' ? 'cars.index' : 'houses.index';
    $label     = $type === 'car' ? 'Cars' : 'Houses';
    $filters   = ['all' => 'All', 'available' => 'Available', 'rented' => 'Already rented'];
    $query     = fn (array $extra) => array_filter(array_merge(['q' => $q, 'sort' => $sort === 'newest' ? null : $sort, 'status' => $status === 'all' ? null : $status], $extra), fn ($v) => $v !== null && $v !== '');
@endphp

<div class="relative">
    <div class="absolute inset-x-0 top-0 h-80 bg-gradient-to-b from-orange-500/10 to-transparent pointer-events-none"></div>

    <main class="relative max-w-7xl mx-auto px-4 sm:px-6 py-10">

        <!-- Header -->
        <header class="mb-8">
            <p class="text-orange-500 text-xs font-black uppercase tracking-[0.25em] mb-2">{{ $type === 'car' ? 'Vehicles' : 'Properties' }}</p>
            <h1 class="text-4xl sm:text-5xl font-black">{{ $type === 'car' ? 'Cars for Rent' : 'Houses for Rent' }}</h1>
            <p class="text-gray-400 mt-3 max-w-2xl">See what's free and what's already taken. Pick an available one and rent it in a few clicks, or reserve a rented one for later.</p>

            <div class="cat-stats mt-6 max-w-xl">
                <div class="bg-[#141414] border border-gray-800 rounded-2xl p-4">
                    <p class="text-3xl font-black">{{ $counts['all'] }}</p>
                    <p class="text-[11px] text-gray-500 font-bold uppercase tracking-widest">Total</p>
                </div>
                <div class="bg-[#141414] border border-green-500/20 rounded-2xl p-4">
                    <p class="text-3xl font-black text-green-400">{{ $counts['available'] }}</p>
                    <p class="text-[11px] text-gray-500 font-bold uppercase tracking-widest">Available</p>
                </div>
                <div class="bg-[#141414] border border-red-500/20 rounded-2xl p-4">
                    <p class="text-3xl font-black text-red-400">{{ $counts['rented'] }}</p>
                    <p class="text-[11px] text-gray-500 font-bold uppercase tracking-widest">Rented</p>
                </div>
            </div>
        </header>

        @guest
            <div class="mb-8 flex flex-col sm:flex-row sm:items-center gap-3 sm:justify-between bg-orange-500/10 border border-orange-500/20 rounded-2xl px-5 py-4">
                <p class="text-sm text-orange-200"><span class="font-black text-orange-400">Want to rent?</span> You can browse freely. You'll just need to log in (or sign up) when you're ready to book.</p>
                <div class="flex gap-2 shrink-0">
                    <a href="{{ route('login') }}" class="text-sm font-bold px-4 py-2 rounded-full bg-white/10 hover:bg-white/20 transition">Log in</a>
                    <a href="{{ route('register') }}" class="text-sm font-bold px-4 py-2 rounded-full bg-orange-500 hover:bg-orange-400 text-black transition">Sign up</a>
                </div>
            </div>
        @endguest

        <!-- Toolbar -->
        <div class="cat-toolbar mb-8">
            <div class="flex gap-2 overflow-x-auto pb-1">
                @foreach($filters as $key => $text)
                    <a href="{{ route($routeName, $query(['status' => $key === 'all' ? null : $key])) }}"
                       class="shrink-0 flex items-center gap-2 px-5 py-2 rounded-full border text-sm font-bold transition
                       {{ $status === $key ? 'bg-orange-500 text-black border-orange-500' : 'bg-[#141414] text-gray-400 border-gray-800 hover:text-white hover:border-gray-600' }}">
                        {{ $text }}
                        <span class="text-[11px] px-1.5 rounded-full {{ $status === $key ? 'bg-black/20' : 'bg-gray-800' }}">{{ $counts[$key] }}</span>
                    </a>
                @endforeach
            </div>

            <form method="GET" action="{{ route($routeName) }}" class="cat-search">
                @if($status !== 'all') <input type="hidden" name="status" value="{{ $status }}"> @endif
                <input type="text" name="q" value="{{ $q }}" placeholder="{{ $type === 'car' ? 'Search name or brand...' : 'Search title or address...' }}"
                       class="bg-[#141414] border border-gray-800 focus:border-orange-500 focus:outline-none rounded-full py-2.5 px-5 text-sm w-full sm:w-64">
                <select name="sort" onchange="this.form.submit()" class="bg-[#141414] border border-gray-800 rounded-full py-2.5 px-4 text-sm focus:border-orange-500 focus:outline-none">
                    <option value="newest" @selected($sort === 'newest')>Newest</option>
                    <option value="price_asc" @selected($sort === 'price_asc')>Price: low to high</option>
                    <option value="price_desc" @selected($sort === 'price_desc')>Price: high to low</option>
                </select>
                <button type="submit" class="bg-orange-500 hover:bg-orange-400 text-black font-bold text-sm px-5 rounded-full transition">Search</button>
            </form>
        </div>

        <!-- Items -->
        <div class="cat-grid">
            @forelse($items as $item)
                @php
                    $rented  = $item->isRented();
                    $from    = $rented ? $item->availableFrom() : null;
                    $ranges  = $item->bookedRanges()->take(3);
                @endphp
                <article class="bg-[#141414] border border-gray-800 hover:border-orange-500/40 rounded-2xl overflow-hidden transition duration-300 flex flex-col group">
                    <div class="relative h-56 overflow-hidden">
                        <img src="{{ $item->imageUrl() }}" alt="{{ $item->displayName() }}"
                             class="w-full h-full object-cover transition duration-500 group-hover:scale-105 {{ $rented ? 'grayscale opacity-70' : '' }}">

                        <span class="absolute top-4 left-4 text-[10px] font-black uppercase tracking-wider px-3 py-1 rounded-md bg-black/70 backdrop-blur">{{ $type === 'car' ? 'Car' : 'House' }}</span>

                        @if($rented)
                            <span class="absolute top-4 right-4 flex items-center gap-2 text-[11px] font-black uppercase tracking-wider px-3 py-1 rounded-full bg-red-500/90 text-white">
                                <span class="w-2 h-2 rounded-full bg-white"></span> {{ $item->availabilityLabel() }}
                            </span>
                        @else
                            <span class="absolute top-4 right-4 flex items-center gap-2 text-[11px] font-black uppercase tracking-wider px-3 py-1 rounded-full bg-green-500 text-black">
                                <span class="relative flex h-2 w-2"><span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-black/40"></span><span class="relative inline-flex rounded-full h-2 w-2 bg-black"></span></span> Available
                            </span>
                        @endif
                    </div>

                    <div class="p-6 flex-1 flex flex-col">
                        <h3 class="text-xl font-black truncate">{{ $item->displayName() }}</h3>
                        <p class="text-sm text-gray-400 mt-1 truncate">{{ $item->displaySubtitle() }}</p>

                        @if($rented)
                            <p class="mt-4 text-sm font-bold text-amber-400">
                                {{ $from ? 'Available again from ' . $from->format('M d, Y') : 'Currently unavailable' }}
                            </p>
                        @else
                            <p class="mt-4 text-sm font-bold text-green-400">Ready to rent today</p>
                        @endif

                        @if($ranges->isNotEmpty())
                            <div class="mt-3">
                                <p class="text-[10px] text-gray-500 font-black uppercase tracking-widest mb-1.5">Already booked</p>
                                <div class="flex flex-wrap gap-1.5">
                                    @foreach($ranges as $r)
                                        <span class="text-[11px] px-2 py-1 rounded-md bg-red-500/10 text-red-300 border border-red-500/20">{{ $r['start']->format('M d') }} – {{ $r['end']->format('M d') }}</span>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        <div class="mt-auto pt-5">
                            <div class="flex items-end justify-between border-t border-gray-800 pt-4 gap-3">
                                <p class="text-2xl font-black text-orange-500">₱{{ number_format($item->priceValue(), 0) }}<span class="text-sm text-gray-500 font-normal"> / {{ $item->priceUnit() }}</span></p>

                                @if($item->isManuallyUnavailable())
                                    <span class="text-sm font-bold py-2.5 px-5 rounded-lg text-center border border-gray-700 text-gray-500 cursor-not-allowed">Unavailable</span>
                                @else
                                <a href="{{ route('rent', ['type' => $type, 'id' => $item->id]) }}"
                                   class="text-sm font-bold py-2.5 px-5 rounded-lg transition text-center
                                   {{ $rented ? 'border border-gray-600 hover:border-orange-500 hover:text-orange-400' : 'bg-orange-500 hover:bg-orange-400 text-black' }}">
                                    @auth
                                        {{ $rented ? 'Reserve for later' : 'Book Now' }}
                                    @else
                                        {{ $rented ? 'Log in to reserve' : 'Log in to rent' }}
                                    @endauth
                                </a>
                                @endif
                            </div>
                        </div>
                    </div>
                </article>
            @empty
                <div class="col-span-full text-center py-20 bg-[#141414] border border-dashed border-gray-800 rounded-2xl" style="grid-column:1/-1">
                    <p class="text-xl font-black">No {{ strtolower($label) }} found</p>
                    <p class="text-gray-500 text-sm mt-1">Try a different search or filter.</p>
                    <a href="{{ route($routeName) }}" class="inline-block mt-5 text-sm font-bold text-orange-500 hover:text-orange-400">Clear filters</a>
                </div>
            @endforelse
        </div>
    </main>
</div>

<footer class="border-t border-gray-800 py-8 text-center text-gray-600 text-xs">
    &copy; {{ date('Y') }} {{ \App\Models\Setting::get('site_name', 'RentHUB') }}. All rights reserved.
</footer>
</body>
</html>
