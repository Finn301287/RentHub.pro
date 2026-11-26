<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Houses for Rent - RentHUB</title>
    @include('partials.favicon')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#0f0f0f] text-white font-sans antialiased min-h-screen">

    <!-- Top Navigation Bar -->
    <nav class="border-b border-gray-800 bg-[#0f0f0f] sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <div class="flex-shrink-0 flex items-center">
                    <a href="/" class="text-3xl font-bold text-orange-500 tracking-wider">RentHUB</a>
                </div>
                <div class="hidden md:flex space-x-8 items-center">
                    <a href="/" class="text-gray-300 hover:text-white transition">Home</a>
                    <a href="{{ route('cars.index') }}" class="text-gray-300 hover:text-white transition">Cars</a>
                    <a href="{{ route('houses.index') }}" class="text-orange-500 font-bold border-b-2 border-orange-500 pb-1">Houses</a>
                </div>
                <div class="flex items-center space-x-4">
                    @auth
                        <a href="/dashboard" class="text-gray-300 hover:text-white transition font-bold text-sm">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="text-gray-300 hover:text-white transition text-sm">Login</a>
                        <a href="{{ route('register') }}" class="bg-orange-500 text-black px-5 py-2 rounded-full font-bold hover:bg-orange-400 transition text-sm">Register</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        
        <!-- Header / Search Area -->
        <div class="bg-[#1a1a1a] border border-gray-800 rounded-2xl p-8 mb-12 shadow-2xl flex flex-col md:flex-row justify-between items-center">
            <div class="mb-6 md:mb-0">
                <h1 class="text-4xl font-bold mb-2">Properties for Rent</h1>
                <p class="text-gray-400">Browse {{ $houses->count() }} verified houses and condos. Find your perfect space.</p>
            </div>
            
            <div class="w-full md:w-1/3 relative">
                <input type="text" placeholder="Search properties..." class="w-full bg-[#2a2a2a] border border-gray-700 rounded-full py-3 px-6 text-white focus:outline-none focus:border-orange-500">
                <button class="absolute right-2 top-2 bg-orange-500 p-2 rounded-full text-black hover:bg-orange-400">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                </button>
            </div>
        </div>

        <!-- Filter Pills -->
        <div class="flex space-x-3 mb-8 overflow-x-auto pb-2">
            <button class="bg-orange-500/10 text-orange-500 border border-orange-500/30 px-6 py-2 rounded-full font-bold text-sm">All</button>
            <button class="bg-[#1a1a1a] text-gray-400 border border-gray-800 hover:border-gray-600 px-6 py-2 rounded-full font-bold text-sm transition">Featured</button>
            <button class="bg-[#1a1a1a] text-gray-400 border border-gray-800 hover:border-gray-600 px-6 py-2 rounded-full font-bold text-sm transition">New</button>
            <button class="bg-[#1a1a1a] text-gray-400 border border-gray-800 hover:border-gray-600 px-6 py-2 rounded-full font-bold text-sm transition">Budget</button>
        </div>

        <!-- Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($houses as $house)
                <div class="bg-[#1a1a1a] border border-gray-800 rounded-2xl overflow-hidden group hover:border-orange-500/50 transition duration-300">
                    
                    <div class="relative h-56 overflow-hidden">
                        <img src="{{ $house->image ? asset('storage/' . $house->image) : 'https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?q=80&w=2075' }}" class="w-full h-full object-cover transform group-hover:scale-105 transition duration-500">
                        
                        <div class="absolute top-4 left-4 bg-black/70 backdrop-blur-sm text-white text-xs font-bold px-3 py-1 rounded-md uppercase tracking-wider">
                            House
                        </div>

                        <button class="absolute top-4 right-4 bg-black/50 backdrop-blur-sm p-2 rounded-full text-white hover:text-orange-500 hover:bg-black transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
                        </button>
                    </div>

                    <div class="p-6">
                        <h3 class="text-xl font-bold text-white mb-1">{{ $house->title }}</h3>
                        <p class="text-sm text-gray-400 mb-4 flex items-center">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                            {{ $house->address }}
                        </p>
                        
                        <div class="flex items-end justify-between border-t border-gray-800 pt-4">
                            <div>
                                <p class="text-2xl font-bold text-orange-500">₱{{ number_format($house->price_per_month, 0) }}<span class="text-sm text-gray-500 font-normal"> / month</span></p>
                            </div>
                            <a href="{{ route('book.create', ['type' => 'house', 'id' => $house->id]) }}" class="bg-orange-500 hover:bg-orange-400 text-black font-bold py-2 px-5 rounded-lg transition text-sm">
                                Book Now
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center text-gray-500 py-20 bg-[#1a1a1a] border border-gray-800 rounded-2xl">
                    <svg class="w-16 h-16 mx-auto mb-4 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                    <p class="text-xl font-bold text-white mb-2">No houses available</p>
                    <p>Check back later or ask the admin to add new listings.</p>
                </div>
            @endforelse
        </div>
    </div>
</body>
</html>