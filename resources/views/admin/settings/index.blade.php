<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Platform Settings - RentHUB Admin</title>
    @include('partials.favicon')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#0a0a0a] text-white font-sans antialiased h-screen flex overflow-hidden">
    @include('admin._sidebar')
    <main class="flex-1 h-full overflow-y-auto">
    <div class="max-w-4xl mx-auto py-10 px-4">
        
        <!-- Header -->
        <div class="flex justify-between items-center mb-8">
            <div>
                <h1 class="text-3xl font-bold text-orange-500">Platform Settings</h1>
                <p class="text-gray-400">Manage global configuration for RentHUB.</p>
            </div>
            <a href="{{ route('admin.dashboard') }}" class="text-gray-400 hover:text-white transition font-bold">← Back to Dashboard</a>
        </div>

        @if(session('success'))
            <div class="bg-green-500/10 text-green-500 p-4 rounded-xl mb-6 text-sm font-bold border border-green-500/20">{{ session('success') }}</div>
        @endif

        <div class="bg-[#1a1a1a] border border-gray-800 rounded-2xl p-8 shadow-2xl">
            <form method="POST" action="{{ route('admin.settings.update') }}">
                @csrf
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <!-- Site Name -->
                    <div>
                        <label class="block text-xs font-bold text-gray-400 mb-2 uppercase tracking-wide">Platform Name</label>
                        <input type="text" name="site_name" value="{{ $settings['site_name'] }}" required class="w-full bg-[#2a2a2a] border border-gray-700 rounded-lg px-4 py-3 text-white focus:outline-none focus:border-orange-500 transition">
                    </div>

                    <!-- Support Email -->
                    <div>
                        <label class="block text-xs font-bold text-gray-400 mb-2 uppercase tracking-wide">Support Email</label>
                        <input type="email" name="site_email" value="{{ $settings['site_email'] }}" required class="w-full bg-[#2a2a2a] border border-gray-700 rounded-lg px-4 py-3 text-white focus:outline-none focus:border-orange-500 transition">
                    </div>

                    <!-- Phone -->
                    <div>
                        <label class="block text-xs font-bold text-gray-400 mb-2 uppercase tracking-wide">Contact Phone</label>
                        <input type="text" name="site_phone" value="{{ $settings['site_phone'] }}" class="w-full bg-[#2a2a2a] border border-gray-700 rounded-lg px-4 py-3 text-white focus:outline-none focus:border-orange-500 transition">
                    </div>

                    <!-- Commission Rate -->
                    <div>
                        <label class="block text-xs font-bold text-gray-400 mb-2 uppercase tracking-wide">Platform Commission (%)</label>
                        <input type="number" name="commission_rate" value="{{ $settings['commission_rate'] }}" step="0.1" class="w-full bg-[#2a2a2a] border border-gray-700 rounded-lg px-4 py-3 text-white focus:outline-none focus:border-orange-500 transition">
                    </div>
                </div>

                <!-- Address -->
                <div class="mb-8">
                    <label class="block text-xs font-bold text-gray-400 mb-2 uppercase tracking-wide">Headquarters Address</label>
                    <input type="text" name="site_address" value="{{ $settings['site_address'] }}" class="w-full bg-[#2a2a2a] border border-gray-700 rounded-lg px-4 py-3 text-white focus:outline-none focus:border-orange-500 transition">
                </div>

                <button type="submit" class="w-full bg-orange-500 hover:bg-orange-600 text-black font-bold text-lg py-4 rounded-xl transition shadow-[0_0_15px_rgba(249,115,22,0.3)]">
                    SAVE SETTINGS
                </button>
            </form>
        </div>
    </div>
    </main>
</body>
</html>
