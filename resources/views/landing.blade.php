<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RentHUB - Premium Rentals in the Philippines</title>
    @include('partials.favicon')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        /* Custom Animations */
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-fade-up { animation: fadeInUp 1s ease-out forwards; opacity: 0; }
        .delay-100 { animation-delay: 100ms; }
        .delay-200 { animation-delay: 200ms; }
        .delay-300 { animation-delay: 300ms; }
        
        /* Glassmorphism Navbar */
        .glass-nav {
            background: rgba(10, 10, 10, 0.85);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }

        /* Smooth Scrolling via CSS instead of HTML class */
        html {
            scroll-behavior: smooth;
        }
        .cat-tiles{display:grid;grid-template-columns:1fr;gap:1.5rem}
        @media(min-width:768px){.cat-tiles{grid-template-columns:1fr 1fr}}
        /* Prevent text cursor on links */
        a, button {
            cursor: pointer;
            user-select: none;
        }
    </style>
</head>
<body class="bg-[#0a0a0a] text-white font-sans antialiased selection:bg-orange-500 selection:text-black">

    <!-- STICKY GLASS NAVBAR -->
    <nav class="fixed w-full top-0 z-50 glass-nav transition-all duration-300">
        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
            <!-- Logo -->
            <a href="/" class="flex items-center gap-2 group">
                <div class="w-8 h-8 bg-orange-500 rounded-lg flex items-center justify-center group-hover:rotate-12 transition-transform duration-300">
                    <svg class="w-5 h-5 text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                </div>
                <h1 class="text-2xl font-black text-white tracking-tight">Rent<span class="text-orange-500">HUB</span></h1>
            </a>
            
            <!-- Nav Links (Desktop) -->
            <div class="hidden md:flex space-x-8 items-center text-sm font-bold text-gray-300">
                <a href="#about" class="hover:text-orange-500 transition-colors">About</a>
                <a href="#features" class="hover:text-orange-500 transition-colors">Features</a>
                <a href="#listings" class="hover:text-orange-500 transition-colors">New Listings</a>
            </div>

            <!-- Auth Buttons -->
            <div class="flex items-center space-x-4">
                @auth
                    <a href="/dashboard" class="text-sm font-bold text-gray-300 hover:text-white transition">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="text-sm font-bold text-gray-300 hover:text-white transition">Log In</a>
                    <a href="{{ route('register') }}" class="text-sm font-bold text-black bg-orange-500 px-6 py-2.5 rounded-full hover:bg-orange-400 transition-all duration-300 shadow-[0_0_15px_rgba(249,115,22,0.3)] hover:shadow-[0_0_25px_rgba(249,115,22,0.5)]">Sign Up</a>
                @endauth
            </div>
        </div>
    </nav>

    <!-- HERO SECTION -->
    <section class="relative h-screen flex items-center justify-center overflow-hidden">
        <!-- Background Image & Overlay -->
        <div class="absolute inset-0 bg-[url('https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?q=80&w=2075')] bg-cover bg-center"></div>
        <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a]/80 via-[#0a0a0a]/60 to-[#0a0a0a]"></div>
        
        <!-- Ambient Glow -->
        <div class="absolute top-1/3 left-1/2 -translate-x-1/2 w-[600px] h-[600px] bg-orange-500/20 rounded-full blur-[120px] pointer-events-none"></div>

        <!-- Content -->
        <div class="relative z-10 text-center px-4 max-w-4xl mx-auto mt-20">
            <span class="inline-block py-2 px-4 rounded-full border border-orange-500/30 bg-orange-500/10 text-orange-500 text-xs font-bold uppercase tracking-widest mb-6 animate-fade-up">
                The Philippines #1 Rental Marketplace
            </span>
            <h1 class="text-5xl md:text-7xl font-extrabold tracking-tighter mb-6 animate-fade-up delay-100">
                Find Your Perfect <br>
                <span class="text-transparent bg-clip-text bg-gradient-to-r from-orange-400 to-orange-600">Ride or Home</span>
            </h1>
            <p class="text-lg md:text-xl text-gray-300 mb-10 max-w-2xl mx-auto animate-fade-up delay-200">
                Browse thousands of verified cars and properties. Whether you're looking for a weekend getaway or a long-term home, we've got you covered.
            </p>
            
            <!-- Hero Buttons -->
            <div class="flex flex-col sm:flex-row justify-center gap-4 animate-fade-up delay-300">
                <a href="{{ route('cars.index') }}" class="bg-orange-500 hover:bg-orange-400 text-black font-bold py-4 px-8 rounded-full text-lg transition duration-300 transform hover:scale-105 shadow-[0_0_20px_rgba(249,115,22,0.4)]">
                    Browse Cars
                </a>
                <a href="{{ route('houses.index') }}" class="bg-white/10 hover:bg-white/20 border border-white/20 text-white font-bold py-4 px-8 rounded-full text-lg transition duration-300 backdrop-blur-md transform hover:scale-105">
                    Browse Houses
                </a>
            </div>
        </div>
    </section>

    <!-- BROWSE BY CATEGORY -->
    <section id="browse" class="py-20 bg-[#0a0a0a]">
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-center mb-12">
                <h2 class="text-orange-500 font-bold tracking-widest uppercase text-sm mb-2">What are you looking for?</h2>
                <h3 class="text-4xl md:text-5xl font-extrabold">See what's available right now</h3>
                <p class="text-gray-400 mt-4 max-w-xl mx-auto">Open a category to see every listing, which ones are free and which ones are already rented.</p>
            </div>

            <div class="cat-tiles">
                @php
                    $tiles = [
                        ['Cars',   route('cars.index'),   $stats['cars'],   'https://images.unsplash.com/photo-1494976388531-d1058494cdd8?q=80&w=1400', 'Self-drive rentals by the day'],
                        ['Houses', route('houses.index'), $stats['houses'], 'https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?q=80&w=1400', 'Homes and condos by the month'],
                    ];
                @endphp
                @foreach($tiles as [$title, $url, $st, $img, $tagline])
                    <a href="{{ $url }}" class="group relative block h-80 rounded-3xl overflow-hidden border border-gray-800 hover:border-orange-500/60 transition duration-300">
                        <img src="{{ $img }}" alt="" class="absolute inset-0 w-full h-full object-cover transform group-hover:scale-105 transition duration-700">
                        <div class="absolute inset-0" style="background:linear-gradient(to top,rgba(10,10,10,.95) 0%,rgba(10,10,10,.55) 55%,rgba(10,10,10,.2) 100%)"></div>
                        <div class="absolute inset-0 p-8 flex flex-col justify-end">
                            <p class="text-gray-300 text-sm font-bold">{{ $tagline }}</p>
                            <h4 class="text-4xl font-black mt-1">{{ $title }}</h4>
                            <div class="flex flex-wrap items-center gap-3 mt-4">
                                <span class="inline-flex items-center gap-2 text-xs font-black uppercase tracking-wider px-3 py-1.5 rounded-full bg-green-500 text-black">{{ $st['available'] }} available</span>
                                <span class="inline-flex items-center gap-2 text-xs font-black uppercase tracking-wider px-3 py-1.5 rounded-full bg-red-500/90 text-white">{{ $st['rented'] }} rented</span>
                                <span class="ml-auto inline-flex items-center gap-2 text-orange-400 font-bold group-hover:translate-x-1 transition">View all
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                                </span>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <!-- ABOUT SECTION -->
    <section id="about" class="py-24 bg-[#0f0f0f] relative">
        <div class="max-w-7xl mx-auto px-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-16 items-center">
                <div>
                    <h2 class="text-orange-500 font-bold tracking-widest uppercase text-sm mb-2">About Us</h2>
                    <h3 class="text-4xl md:text-5xl font-extrabold mb-6 leading-tight">We make renting <br>simple and secure.</h3>
                    <p class="text-gray-400 text-lg leading-relaxed mb-6">
                        RentHUB is the only platform in the Philippines that provides specialized trainings and certification for rent managers, ensuring property clients work with qualified and trustworthy partners.
                    </p>
                    <p class="text-gray-400 text-lg leading-relaxed mb-8">
                        Established with one goal in mind: to serve as the vehicle in translating real estate investment into productive assets and providing customers with the best rental experience possible.
                    </p>
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 bg-orange-500/20 rounded-full flex items-center justify-center">
                            <svg class="w-6 h-6 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <div>
                            <p class="font-bold text-white">Verified Partners</p>
                            <p class="text-sm text-gray-500">Every manager is certified.</p>
                        </div>
                    </div>
                </div>
                <!-- About Image -->
                <div class="relative h-[400px] rounded-3xl overflow-hidden group">
                    <img src="https://images.unsplash.com/photo-1560518883-ce09059eeffa?q=80&w=2073" class="w-full h-full object-cover transform group-hover:scale-105 transition duration-700">
                    <div class="absolute inset-0 bg-gradient-to-t from-[#0f0f0f] to-transparent"></div>
                </div>
            </div>
        </div>
    </section>

    <!-- FEATURES SECTION -->
    <section id="features" class="py-24 bg-[#0a0a0a]">
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-center mb-16">
                <h2 class="text-orange-500 font-bold tracking-widest uppercase text-sm mb-2">Why Choose Us</h2>
                <h3 class="text-4xl md:text-5xl font-extrabold">The RentHUB Advantage</h3>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Feature 1 -->
                <div class="bg-[#1a1a1a] border border-gray-800 rounded-2xl p-8 hover:border-orange-500/50 transition duration-300 group">
                    <div class="w-14 h-14 bg-orange-500/10 rounded-xl flex items-center justify-center mb-6 group-hover:scale-110 transition duration-300">
                        <svg class="w-7 h-7 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                    </div>
                    <h4 class="text-xl font-bold mb-3">Verified Listings</h4>
                    <p class="text-gray-400 leading-relaxed">We personally verify every car and property to ensure you get exactly what you see. No surprises.</p>
                </div>

                <!-- Feature 2 -->
                <div class="bg-[#1a1a1a] border border-gray-800 rounded-2xl p-8 hover:border-orange-500/50 transition duration-300 group">
                    <div class="w-14 h-14 bg-orange-500/10 rounded-xl flex items-center justify-center mb-6 group-hover:scale-110 transition duration-300">
                        <svg class="w-7 h-7 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <h4 class="text-xl font-bold mb-3">Best Price Guarantee</h4>
                    <p class="text-gray-400 leading-relaxed">Transparent pricing with no hidden fees. What you see on the listing is exactly what you pay.</p>
                </div>

                <!-- Feature 3 -->
                <div class="bg-[#1a1a1a] border border-gray-800 rounded-2xl p-8 hover:border-orange-500/50 transition duration-300 group">
                    <div class="w-14 h-14 bg-orange-500/10 rounded-xl flex items-center justify-center mb-6 group-hover:scale-110 transition duration-300">
                        <svg class="w-7 h-7 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                    </div>
                    <h4 class="text-xl font-bold mb-3">24/7 Support</h4>
                    <p class="text-gray-400 leading-relaxed">Our dedicated staff and rent managers are always available to handle your concerns and payments.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- NEW LISTINGS SECTION (Functional with Database Data) -->
    <section id="listings" class="py-24 bg-[#0f0f0f] border-t border-gray-800">
        <div class="max-w-7xl mx-auto px-6">
            <div class="flex justify-between items-end mb-12">
                <div>
                    <h2 class="text-orange-500 font-bold tracking-widest uppercase text-sm mb-2">Just Added</h2>
                    <h3 class="text-4xl md:text-5xl font-extrabold">New Available Rentals</h3>
                </div>
                <a href="{{ route('cars.index') }}" class="hidden md:inline-flex items-center gap-2 text-orange-500 font-bold hover:text-orange-400 transition">
                    View All Cars <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                </a>
            </div>

            <!-- Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                
                <!-- Loop through Latest Cars -->
                @foreach($newCars as $car)
                    <div class="bg-[#1a1a1a] border border-gray-800 rounded-2xl overflow-hidden group hover:border-orange-500/50 transition duration-300">
                        <div class="relative h-56 overflow-hidden">
                            <img src="{{ $car->image ? asset('storage/' . $car->image) : 'https://images.unsplash.com/photo-1494976388531-d1058494cdd8?q=80&w=2070' }}" class="w-full h-full object-cover transform group-hover:scale-105 transition duration-500">
                            <div class="absolute top-4 left-4 bg-orange-500 text-black text-xs font-bold px-3 py-1 rounded-md uppercase tracking-wider">Car</div>
                            @if($car->isRented())
                                <div class="absolute top-4 right-4 bg-red-500 text-white text-[11px] font-black px-3 py-1 rounded-full uppercase tracking-wider">{{ $car->availabilityLabel() }}</div>
                            @else
                                <div class="absolute top-4 right-4 bg-green-500 text-black text-[11px] font-black px-3 py-1 rounded-full uppercase tracking-wider">Available</div>
                            @endif
                        </div>
                        <div class="p-6">
                            <h3 class="text-xl font-bold text-white mb-1">{{ $car->name }}</h3>
                            <p class="text-sm text-gray-400 mb-4">{{ $car->brand }}</p>
                            <div class="flex items-end justify-between border-t border-gray-800 pt-4">
                                <p class="text-2xl font-bold text-orange-500">₱{{ number_format($car->price_per_day, 0) }}<span class="text-sm text-gray-500 font-normal"> / day</span></p>
                                @if($car->isManuallyUnavailable())
<span class="font-bold py-2 px-5 rounded-lg text-sm border border-gray-700 text-gray-500 cursor-not-allowed">Unavailable</span>
@else
<a href="{{ route('rent', ['type' => 'car', 'id' => $car->id]) }}" class="{{ $car->isRented() ? 'border border-gray-600 hover:border-orange-500 text-white' : 'bg-orange-500 hover:bg-orange-400 text-black' }} font-bold py-2 px-5 rounded-lg transition text-sm">
                                    @auth {{ $car->isRented() ? 'Reserve' : 'Book Now' }} @else Log in to rent @endauth
                                </a>
@endif
                            </div>
                        </div>
                    </div>
                @endforeach

                <!-- Loop through Latest Houses -->
                @foreach($newHouses as $house)
                    <div class="bg-[#1a1a1a] border border-gray-800 rounded-2xl overflow-hidden group hover:border-orange-500/50 transition duration-300">
                        <div class="relative h-56 overflow-hidden">
                            <img src="{{ $house->image ? asset('storage/' . $house->image) : 'https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?q=80&w=2075' }}" class="w-full h-full object-cover transform group-hover:scale-105 transition duration-500">
                            <div class="absolute top-4 left-4 bg-orange-500 text-black text-xs font-bold px-3 py-1 rounded-md uppercase tracking-wider">House</div>
                            @if($house->isRented())
                                <div class="absolute top-4 right-4 bg-red-500 text-white text-[11px] font-black px-3 py-1 rounded-full uppercase tracking-wider">{{ $house->availabilityLabel() }}</div>
                            @else
                                <div class="absolute top-4 right-4 bg-green-500 text-black text-[11px] font-black px-3 py-1 rounded-full uppercase tracking-wider">Available</div>
                            @endif
                        </div>
                        <div class="p-6">
                            <h3 class="text-xl font-bold text-white mb-1">{{ $house->title }}</h3>
                            <p class="text-sm text-gray-400 mb-4">{{ $house->address }}</p>
                            <div class="flex items-end justify-between border-t border-gray-800 pt-4">
                                <p class="text-2xl font-bold text-orange-500">₱{{ number_format($house->price_per_month, 0) }}<span class="text-sm text-gray-500 font-normal"> / month</span></p>
                                @if($house->isManuallyUnavailable())
<span class="font-bold py-2 px-5 rounded-lg text-sm border border-gray-700 text-gray-500 cursor-not-allowed">Unavailable</span>
@else
<a href="{{ route('rent', ['type' => 'house', 'id' => $house->id]) }}" class="{{ $house->isRented() ? 'border border-gray-600 hover:border-orange-500 text-white' : 'bg-orange-500 hover:bg-orange-400 text-black' }} font-bold py-2 px-5 rounded-lg transition text-sm">
                                    @auth {{ $house->isRented() ? 'Reserve' : 'Book Now' }} @else Log in to rent @endauth
                                </a>
@endif
                            </div>
                        </div>
                    </div>
                @endforeach

            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer class="bg-[#050505] border-t border-gray-800 py-12 text-center">
        <div class="max-w-7xl mx-auto px-6">
            <h2 class="text-3xl font-black text-white mb-4">Rent<span class="text-orange-500">HUB</span></h2>
            <p class="text-gray-500 text-sm mb-8">The Philippines No.1 Trusted Rental Property Marketplace.</p>
            <div class="flex justify-center space-x-6 text-gray-400 mb-8">
                <a href="#" class="hover:text-orange-500 transition">About Us</a>
                <a href="#" class="hover:text-orange-500 transition">Contact</a>
                <a href="#" class="hover:text-orange-500 transition">Terms of Service</a>
                <a href="#" class="hover:text-orange-500 transition">Privacy Policy</a>
            </div>
            <p class="text-gray-600 text-xs">&copy; {{ date('Y') }} RentHUB. All rights reserved.</p>
        </div>
    </footer>

</body>
</html>