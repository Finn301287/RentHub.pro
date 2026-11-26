<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Log In - RentHUB</title>
    @include('partials.favicon')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#0a0a0a] text-white font-sans antialiased min-h-screen flex items-center justify-center px-4 py-6">

    <div class="w-full max-w-md bg-[#1a1a1a] border border-gray-800 rounded-2xl shadow-2xl overflow-hidden relative">
        
        <!-- Header -->
        <div class="flex justify-between items-center p-6 border-b border-gray-800">
            <h2 class="text-sm font-bold tracking-widest text-gray-400 uppercase">Log In</h2>
            <div class="flex items-center space-x-4">
                <a href="/" class="text-xs font-bold text-gray-400 hover:text-white flex items-center transition">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                    BACK
                </a>
            </div>
        </div>

        <!-- Form Area -->
        <div class="p-8">
            <div class="text-center mb-8">
                <h1 class="text-3xl font-bold text-orange-500 mb-2">RentHUB</h1>
                <p class="text-gray-400 text-sm">Welcome back to your journey</p>
            </div>

            <!-- Session Status -->
            @if (session('status'))
                <div class="mb-4 font-medium text-sm text-green-500 bg-green-500/10 p-3 rounded-lg">
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <!-- Email -->
                <div class="mb-5">
                    <label for="email" class="block text-xs font-bold text-gray-400 mb-2 uppercase tracking-wide">Email Address</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" 
                           class="w-full bg-[#2a2a2a] border border-gray-700 rounded-lg px-4 py-3 text-white focus:outline-none focus:border-orange-500 focus:ring-1 focus:ring-orange-500 transition"
                           placeholder="you@example.com">
                    @error('email')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Password -->
                <div class="mb-5">
                    <label for="password" class="block text-xs font-bold text-gray-400 mb-2 uppercase tracking-wide">Password</label>
                    <x-password-input id="password" name="password" autocomplete="current-password" />
                    @error('password')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Forgot Password -->
                <div class="flex justify-end mb-6">
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="text-xs font-bold text-orange-500 hover:text-orange-400 transition uppercase tracking-wide">
                            Forgot Password?
                        </a>
                    @endif
                </div>

                <!-- Sign In Button -->
                <button type="submit" class="w-full bg-orange-500 hover:bg-orange-600 text-black font-bold text-lg py-3 rounded-lg transition">
                    SIGN IN
                </button>
            </form>

            <!-- Register Link -->
            <div class="text-center mt-8 text-sm text-gray-500 font-medium">
                DON'T HAVE AN ACCOUNT? <a href="{{ route('register') }}" class="text-orange-500 font-bold hover:text-orange-400 ml-1">Register</a>
            </div>
        </div>
        
        <!-- Footer Terms -->
        <div class="bg-[#111111] p-6 text-center border-t border-gray-800">
            <p class="text-[10px] text-gray-500 font-bold uppercase tracking-wider leading-relaxed">
                By continuing, you provide consent to our<br>
                <a href="#" class="text-orange-500 hover:text-orange-400">Terms of Service</a> and <a href="#" class="text-orange-500 hover:text-orange-400">Privacy Policy</a>
            </p>
        </div>
    </div>

</body>
</html>