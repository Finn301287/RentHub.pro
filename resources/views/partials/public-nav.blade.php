@php
    $siteName = \App\Models\Setting::get('site_name', 'RentHUB');
    $active = $active ?? '';
    $linkClass = fn ($key) => $active === $key
        ? 'text-orange-500 border-b-2 border-orange-500 pb-1'
        : 'text-gray-300 hover:text-white pb-1';
@endphp
<style>
    .pn-links{display:none;align-items:center;gap:2rem}
    @media(min-width:768px){.pn-links{display:flex}}
</style>
<nav class="sticky top-0 z-50 bg-[#0a0a0a]/85 backdrop-blur-xl border-b border-gray-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 h-20 flex justify-between items-center">
        <a href="/" class="flex items-center gap-2">
            <span class="w-8 h-8 bg-orange-500 rounded-lg flex items-center justify-center">
                <svg class="w-5 h-5 text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
            </span>
            <span class="text-2xl font-black text-orange-500 tracking-tight">{{ $siteName }}</span>
        </a>

        <div class="pn-links text-sm font-bold">
            <a href="/" class="{{ $linkClass('home') }} transition">Home</a>
        </div>

        <div class="flex items-center gap-3">
            @auth
                <a href="{{ route('dashboard') }}" class="text-sm font-bold text-black bg-orange-500 hover:bg-orange-400 px-5 py-2 rounded-full transition">My Dashboard</a>
            @else
                <a href="{{ route('login') }}" class="text-sm font-bold text-gray-300 hover:text-white transition">Log In</a>
                <a href="{{ route('register') }}" class="text-sm font-bold text-black bg-orange-500 hover:bg-orange-400 px-5 py-2 rounded-full transition shadow-[0_0_15px_rgba(249,115,22,0.3)]">Sign Up</a>
            @endauth
        </div>
    </div>
</nav>
