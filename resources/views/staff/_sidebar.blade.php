@php
    $me = auth()->user();
    $pendingBadge = \App\Models\Booking::where('status', 'pending')->count();

    // [label, route, active-route patterns, icon path, badge]
    $nav = [
        ['Dashboard', 'staff.dashboard', ['staff.dashboard', 'staff.booking.*'],
            'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01', $pendingBadge],
        ['Inventory', 'staff.inventory', ['staff.inventory'],
            'M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10', 0],
        ['Customers', 'staff.customers', ['staff.customers'],
            'M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z', 0],
        ['My Profile', 'profile.edit', ['profile.edit'],
            'M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0zm6 2a9 9 0 11-18 0 9 9 0 0118 0z', 0],
    ];
@endphp
<aside id="appSidebar" class="app-aside w-64 shrink-0 bg-[#111111] border-r border-gray-800 flex flex-col h-full z-20 shadow-[4px_0_24px_rgba(0,0,0,0.5)]">
    <div class="p-6 border-b border-gray-800 flex items-center gap-3">
        <div class="w-8 h-8 bg-orange-500 rounded-lg flex items-center justify-center">
            <svg class="w-5 h-5 text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
        </div>
        <div>
            <h1 class="text-xl font-black text-orange-500 tracking-tight">{{ \App\Models\Setting::get('site_name', 'RentHUB') }}</h1>
            <p class="text-[10px] text-gray-500 uppercase tracking-widest font-bold">Manager Panel</p>
        </div>
    </div>

    <nav class="flex-1 p-4 space-y-1 overflow-y-auto">
        <p class="px-4 pb-2 text-[10px] font-bold uppercase tracking-widest text-gray-600">Workspace</p>
        @foreach($nav as [$label, $route, $patterns, $icon, $badge])
            @php $active = request()->routeIs(...$patterns); @endphp
            <a href="{{ route($route) }}"
               class="flex items-center space-x-3 px-4 py-3 rounded-lg border transition-all duration-200 {{ $active ? 'bg-orange-500/10 text-orange-500 border-orange-500/20' : 'text-gray-400 hover:text-white hover:bg-gray-800 border-transparent' }}">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $icon }}"></path></svg>
                <span class="font-bold text-sm flex-1">{{ $label }}</span>
                @if($badge > 0)
                    <span class="text-[10px] font-black bg-orange-500 text-black rounded-full px-2 py-0.5">{{ $badge }}</span>
                @endif
            </a>
        @endforeach
    </nav>

    <div class="p-4 border-t border-gray-800">
        <div class="flex items-center gap-3 px-2 mb-3">
            <span class="w-9 h-9 rounded-full bg-orange-500 text-black font-black text-sm flex items-center justify-center shrink-0">{{ $me->initials() }}</span>
            <div class="min-w-0">
                <p class="text-sm font-bold truncate">{{ $me->name }}</p>
                <p class="text-[11px] text-gray-500 truncate">{{ $me->phone ?: 'Rent Manager' }}</p>
            </div>
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="w-full text-left text-red-500 font-bold text-sm px-4 py-2 hover:bg-red-500/10 rounded-lg transition">Log Out</button>
        </form>
    </div>
</aside>
@include('partials.drawer-assets', ['panel' => 'Manager'])
