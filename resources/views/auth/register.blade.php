<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - RentHUB</title>
    @include('partials.favicon')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#0a0a0a] text-white font-sans antialiased min-h-screen flex items-center justify-center px-4 py-10">

    <div class="w-full max-w-md bg-[#1a1a1a] border border-gray-800 rounded-2xl shadow-2xl overflow-hidden relative">
        
        <div class="flex justify-between items-center p-6 border-b border-gray-800">
            <h2 class="text-sm font-bold tracking-widest text-gray-400 uppercase">Register</h2>
            <a href="/" class="text-xs font-bold text-gray-400 hover:text-white flex items-center transition">
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                BACK
            </a>
        </div>

        <div class="p-8">
            <div class="text-center mb-8">
                <h1 class="text-3xl font-bold text-orange-500 mb-2">RentHUB</h1>
                <p class="text-gray-400 text-sm" id="subtitle">Choose how you want to join</p>
            </div>

            <!-- Session Status (Shows Admin approval message if redirected) -->
            @if (session('status'))
                <div class="mb-4 font-medium text-sm text-green-500 bg-green-500/10 p-3 rounded-lg">
                    {{ session('status') }}
                </div>
            @endif

            <!-- Role Selection UI (Always Visible) -->
            <div class="mb-6 space-y-3" id="role-selection">
                <!-- Guest Box -->
                <div onclick="showForm('customer', 'guest-box', 'manager-box')" id="guest-box" 
                     class="flex items-center p-4 bg-[#222222] border-2 border-gray-700 rounded-xl cursor-pointer hover:border-gray-500 transition">
                    <div class="bg-[#111] p-2 rounded-lg mr-4">
                        <svg class="w-6 h-6 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                    </div>
                    <div>
                        <h3 class="text-sm font-bold text-white uppercase tracking-wide">Guest</h3>
                        <p class="text-xs text-gray-400">Browse properties and manage your stay.</p>
                    </div>
                </div>

                <!-- Manager Box -->
                <div onclick="showForm('staff', 'manager-box', 'guest-box')" id="manager-box" 
                     class="flex items-center p-4 bg-[#222222] border-2 border-gray-700 rounded-xl cursor-pointer hover:border-gray-500 transition">
                    <div class="bg-[#111] p-2 rounded-lg mr-4">
                        <svg class="w-6 h-6 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                    </div>
                    <div>
                        <h3 class="text-sm font-bold text-white uppercase tracking-wide">Rent Manager</h3>
                        <p class="text-xs text-gray-400">List properties (Requires Admin Approval).</p>
                    </div>
                </div>
            </div>

            <!-- The Actual Form (Hidden by default) -->
            <form method="POST" action="{{ route('register') }}" id="registerForm" class="hidden">
                @csrf
                <input type="hidden" name="role" id="selectedRole" value="">

                <div class="mb-4">
                    <label for="name" class="block text-xs font-bold text-gray-400 mb-2 uppercase tracking-wide">Full Name</label>
                    <input id="name" type="text" name="name" value="{{ old('name') }}" required 
                           class="w-full bg-[#2a2a2a] border border-gray-700 rounded-lg px-4 py-3 text-white focus:outline-none focus:border-orange-500 transition" placeholder="John Doe">
                    @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="mb-4">
                    <label for="email" class="block text-xs font-bold text-gray-400 mb-2 uppercase tracking-wide">Email Address</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required 
                           class="w-full bg-[#2a2a2a] border border-gray-700 rounded-lg px-4 py-3 text-white focus:outline-none focus:border-orange-500 transition" placeholder="you@example.com">
                    @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="mb-4">
                    <label for="phone" class="block text-xs font-bold text-gray-400 mb-2 uppercase tracking-wide">Contact Number</label>
                    <input id="phone" type="tel" name="phone" value="{{ old('phone') }}" required inputmode="tel" autocomplete="tel"
                           class="w-full bg-[#2a2a2a] border border-gray-700 rounded-lg px-4 py-3 text-white focus:outline-none focus:border-orange-500 transition" placeholder="0917 123 4567">
                    <p class="text-gray-500 text-[11px] mt-1">The rental manager will use this number to reach you about your booking.</p>
                    @error('phone') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="mb-4">
                    <label for="password" class="block text-xs font-bold text-gray-400 mb-2 uppercase tracking-wide">Password</label>
                    <x-password-input id="password" name="password" autocomplete="new-password" />
                    @error('password') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="mb-6">
                    <label for="password_confirmation" class="block text-xs font-bold text-gray-400 mb-2 uppercase tracking-wide">Confirm Password</label>
                    <x-password-input id="password_confirmation" name="password_confirmation" autocomplete="new-password" />
                </div>

                <button type="submit" class="w-full bg-orange-500 hover:bg-orange-600 text-black font-bold text-lg py-3 rounded-lg transition">
                    CREATE ACCOUNT
                </button>
            </form>

            <div class="text-center mt-6 text-sm text-gray-500 font-medium">
                ALREADY HAVE AN ACCOUNT? <a href="{{ route('login') }}" class="text-orange-500 font-bold hover:text-orange-400 ml-1">Login</a>
            </div>
        </div>
    </div>

    <script>
        function showForm(role, activeId, inactiveId) {
            document.getElementById('selectedRole').value = role;

            const activeBox = document.getElementById(activeId);
            const inactiveBox = document.getElementById(inactiveId);
            
            activeBox.classList.remove('border-gray-700', 'hover:border-gray-500');
            activeBox.classList.add('border-orange-500');
            
            inactiveBox.classList.remove('border-orange-500');
            inactiveBox.classList.add('border-gray-700', 'hover:border-gray-500');

            const form = document.getElementById('registerForm');
            form.classList.remove('hidden');
            form.classList.add('animate-[fadeIn_0.5s_ease-in-out]');
            
            document.getElementById('subtitle').innerText = role === 'customer' ? "Create your Guest account" : "Apply as a Rent Manager";
        }
    </script>
    <style>
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</body>
</html>