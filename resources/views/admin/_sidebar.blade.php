<!-- Admin sidebar (shared by every admin page) -->
<aside id="appSidebar" class="app-aside w-64 shrink-0 bg-[#111111] border-r border-gray-800 flex flex-col h-full z-20 shadow-[4px_0_24px_rgba(0,0,0,0.5)]">
    <div class="p-6 border-b border-gray-800 flex items-center gap-3">
        <div class="w-8 h-8 bg-orange-500 rounded-lg flex items-center justify-center">
            <svg class="w-5 h-5 text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
        </div>
        <div>
            <h1 class="text-xl font-black text-orange-500 tracking-tight">{{ \App\Models\Setting::get('site_name', 'RentHUB') }}</h1>
            <p class="text-[10px] text-gray-500 uppercase tracking-widest font-bold">Admin System</p>
        </div>
    </div>

    <nav class="flex-1 p-4 space-y-1 overflow-y-auto">
            <a href="{{ route('admin.dashboard') }}"
               class="flex items-center space-x-3 px-4 py-3 rounded-lg border transition-all duration-200 {{ request()->routeIs('admin.dashboard') ? 'bg-orange-500/10 text-orange-500 border-orange-500/20' : 'text-gray-400 hover:text-white hover:bg-gray-800 border-transparent' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                <span class="font-bold text-sm">Overview</span>
            </a>
            <a href="{{ route('admin.bookings.index') }}"
               class="flex items-center space-x-3 px-4 py-3 rounded-lg border transition-all duration-200 {{ request()->routeIs('admin.bookings.*') ? 'bg-orange-500/10 text-orange-500 border-orange-500/20' : 'text-gray-400 hover:text-white hover:bg-gray-800 border-transparent' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
                <span class="font-bold text-sm">Manage Bookings</span>
            </a>
            <a href="{{ route('admin.cars.index') }}"
               class="flex items-center space-x-3 px-4 py-3 rounded-lg border transition-all duration-200 {{ request()->routeIs('admin.cars.*') ? 'bg-orange-500/10 text-orange-500 border-orange-500/20' : 'text-gray-400 hover:text-white hover:bg-gray-800 border-transparent' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path></svg>
                <span class="font-bold text-sm">Manage Cars</span>
            </a>
            <a href="{{ route('admin.houses.index') }}"
               class="flex items-center space-x-3 px-4 py-3 rounded-lg border transition-all duration-200 {{ request()->routeIs('admin.houses.*') ? 'bg-orange-500/10 text-orange-500 border-orange-500/20' : 'text-gray-400 hover:text-white hover:bg-gray-800 border-transparent' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                <span class="font-bold text-sm">Manage Houses</span>
            </a>
            <a href="{{ route('admin.users.index') }}"
               class="flex items-center space-x-3 px-4 py-3 rounded-lg border transition-all duration-200 {{ request()->routeIs('admin.users.*') ? 'bg-orange-500/10 text-orange-500 border-orange-500/20' : 'text-gray-400 hover:text-white hover:bg-gray-800 border-transparent' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                <span class="font-bold text-sm">System Users</span>
            </a>
            <a href="{{ route('admin.logs.index') }}"
               class="flex items-center space-x-3 px-4 py-3 rounded-lg border transition-all duration-200 {{ request()->routeIs('admin.logs.*') ? 'bg-orange-500/10 text-orange-500 border-orange-500/20' : 'text-gray-400 hover:text-white hover:bg-gray-800 border-transparent' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                <span class="font-bold text-sm">Activity Logs</span>
            </a>
            <a href="{{ route('admin.settings.index') }}"
               class="flex items-center space-x-3 px-4 py-3 rounded-lg border transition-all duration-200 {{ request()->routeIs('admin.settings.*') ? 'bg-orange-500/10 text-orange-500 border-orange-500/20' : 'text-gray-400 hover:text-white hover:bg-gray-800 border-transparent' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065zM15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                <span class="font-bold text-sm">Settings</span>
            </a>
    </nav>

    <div class="p-4 border-t border-gray-800">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="w-full flex items-center space-x-2 text-red-500 font-bold text-sm px-4 py-2 hover:bg-red-500/10 rounded-lg transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                Sign Out
            </button>
        </form>
    </div>
</aside>
@include('partials.drawer-assets', ['panel' => 'Admin'])
