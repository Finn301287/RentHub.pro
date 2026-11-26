@php
    $user = auth()->user();
    $isCustomer = $user->role === 'customer';
    $roleLabel = ['customer' => 'Guest', 'staff' => 'Rent Manager', 'admin' => 'Administrator'][$user->role] ?? ucfirst($user->role);
    $siteName = \App\Models\Setting::get('site_name', 'RentHUB');

    // Profile completeness (phone + address are required to book)
    $fields = [
        'Contact number'    => filled($user->phone),
        'Address'           => filled($user->address),
        'Emergency contact' => filled($user->emergency_contact_name) && filled($user->emergency_contact_phone),
    ];
    $done = collect($fields)->filter()->count();
    $percent = (int) round($done / count($fields) * 100);

    $input = 'w-full bg-[#2a2a2a] border border-gray-700 rounded-lg px-4 py-3 text-white focus:outline-none focus:border-orange-500 focus:ring-1 focus:ring-orange-500 transition';
    $label = 'block text-xs font-bold text-gray-400 mb-2 uppercase tracking-wide';
@endphp
<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile - {{ $siteName }}</title>
    @include('partials.favicon')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>[x-cloak]{display:none !important}</style>
</head>
<body class="bg-[#0a0a0a] text-white font-sans antialiased min-h-screen">

    <nav class="sticky top-0 z-30 bg-[#0a0a0a]/85 backdrop-blur-xl border-b border-gray-800">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 h-16 flex justify-between items-center">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-2">
                <span class="w-8 h-8 bg-orange-500 rounded-lg flex items-center justify-center">
                    <svg class="w-5 h-5 text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                </span>
                <span class="text-xl font-black text-orange-500 tracking-tight">{{ $siteName }}</span>
            </a>
            <a href="{{ route('dashboard') }}" class="text-sm font-bold text-gray-400 hover:text-white transition">← Back to dashboard</a>
        </div>
    </nav>

    <main class="max-w-5xl mx-auto px-4 sm:px-6 py-8 space-y-6">

        <!-- Flash messages -->
        @if(session('warning'))
            <div class="bg-yellow-500/10 text-yellow-400 p-4 rounded-xl border border-yellow-500/30 font-bold text-sm">{{ session('warning') }}</div>
        @endif
        @if(session('success'))
            <div class="bg-green-500/10 text-green-400 p-4 rounded-xl border border-green-500/20 font-bold text-sm">{{ session('success') }}</div>
        @endif
        @if(session('status') === 'profile-updated')
            <div class="bg-green-500/10 text-green-400 p-4 rounded-xl border border-green-500/20 font-bold text-sm">Your profile was saved.</div>
        @endif
        @if(session('status') === 'password-updated')
            <div class="bg-green-500/10 text-green-400 p-4 rounded-xl border border-green-500/20 font-bold text-sm">Your password was updated.</div>
        @endif

        <!-- Header card -->
        <div class="bg-[#141414] border border-gray-800 rounded-2xl p-6 flex flex-col sm:flex-row sm:items-center gap-5">
            <div class="w-16 h-16 rounded-2xl bg-orange-500 text-black flex items-center justify-center text-2xl font-black shrink-0">{{ $user->initials() }}</div>
            <div class="min-w-0 flex-1">
                <h1 class="text-2xl font-black truncate">{{ $user->name }}</h1>
                <p class="text-gray-400 text-sm truncate">{{ $user->email }}</p>
                <span class="inline-block mt-2 text-[10px] font-black uppercase tracking-wider px-2.5 py-1 rounded-full bg-orange-500/15 text-orange-400 border border-orange-500/30">{{ $roleLabel }}</span>
            </div>
            <div class="sm:w-60">
                <div class="flex justify-between text-xs font-bold mb-2">
                    <span class="text-gray-400 uppercase tracking-wide">Profile completeness</span>
                    <span class="{{ $percent === 100 ? 'text-green-400' : 'text-orange-400' }}">{{ $percent }}%</span>
                </div>
                <div class="h-2 bg-gray-800 rounded-full overflow-hidden"><div class="h-full {{ $percent === 100 ? 'bg-green-500' : 'bg-orange-500' }}" style="width: {{ $percent }}%"></div></div>
                <ul class="mt-3 space-y-1 text-xs">
                    @foreach($fields as $name => $ok)
                        <li class="flex items-center gap-2 {{ $ok ? 'text-gray-300' : 'text-gray-500' }}">
                            <span class="{{ $ok ? 'text-green-400' : 'text-gray-600' }}">{{ $ok ? '✓' : '○' }}</span>{{ $name }}
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>

        <!-- Personal information -->
        <section class="bg-[#141414] border border-gray-800 rounded-2xl p-6 sm:p-8">
            <h2 class="text-lg font-bold">Personal information</h2>
            <p class="text-gray-500 text-sm mt-1 mb-6">
                @if($isCustomer)
                    Your contact number and address are required to book. The rental manager uses them to reach you and to verify who they hand the rental over to.
                @else
                    Keep your contact details up to date so customers and the admin can reach you.
                @endif
            </p>

            <form method="POST" action="{{ route('profile.update') }}" class="space-y-5">
                @csrf
                @method('PATCH')

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label for="name" class="{{ $label }}">Full name</label>
                        <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" required autocomplete="name" class="{{ $input }}">
                        @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="email" class="{{ $label }}">Email address</label>
                        <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required autocomplete="username" class="{{ $input }}">
                        @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="phone" class="{{ $label }}">Contact number <span class="text-orange-500">*</span></label>
                        <input id="phone" name="phone" type="tel" inputmode="tel" value="{{ old('phone', $user->phone) }}" required autocomplete="tel" placeholder="0917 123 4567" class="{{ $input }}">
                        @error('phone') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="address" class="{{ $label }}">Address @if($isCustomer)<span class="text-orange-500">*</span>@endif</label>
                        <input id="address" name="address" type="text" value="{{ old('address', $user->address) }}" @if($isCustomer) required @endif autocomplete="street-address" placeholder="House no., street, barangay, city" class="{{ $input }}">
                        @error('address') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="pt-5 border-t border-gray-800">
                    <h3 class="text-sm font-bold">Emergency contact <span class="text-gray-500 font-normal">(optional)</span></h3>
                    <p class="text-gray-500 text-xs mt-1 mb-4">Someone we can call if we can't reach you.</p>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <label for="emergency_contact_name" class="{{ $label }}">Contact name</label>
                            <input id="emergency_contact_name" name="emergency_contact_name" type="text" value="{{ old('emergency_contact_name', $user->emergency_contact_name) }}" class="{{ $input }}">
                            @error('emergency_contact_name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="emergency_contact_phone" class="{{ $label }}">Contact number</label>
                            <input id="emergency_contact_phone" name="emergency_contact_phone" type="tel" inputmode="tel" value="{{ old('emergency_contact_phone', $user->emergency_contact_phone) }}" placeholder="0917 123 4567" class="{{ $input }}">
                            @error('emergency_contact_phone') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>
                </div>

                <div class="flex justify-end">
                    <button type="submit" class="bg-orange-500 hover:bg-orange-400 text-black font-black px-8 py-3 rounded-lg transition shadow-[0_0_15px_rgba(249,115,22,0.25)]">Save changes</button>
                </div>
            </form>
        </section>

        <!-- Password -->
        <section class="bg-[#141414] border border-gray-800 rounded-2xl p-6 sm:p-8">
            <h2 class="text-lg font-bold">Change password</h2>
            <p class="text-gray-500 text-sm mt-1 mb-6">Use a long, unique password. Use the eye icon to check what you typed.</p>

            <form method="POST" action="{{ route('password.update') }}" class="space-y-5 max-w-md">
                @csrf
                @method('PUT')

                <div>
                    <label for="update_current_password" class="{{ $label }}">Current password</label>
                    <x-password-input id="update_current_password" name="current_password" autocomplete="current-password" />
                    @if($errors->updatePassword->has('current_password')) <p class="text-red-500 text-xs mt-1">{{ $errors->updatePassword->first('current_password') }}</p> @endif
                </div>
                <div>
                    <label for="update_password" class="{{ $label }}">New password</label>
                    <x-password-input id="update_password" name="password" autocomplete="new-password" />
                    @if($errors->updatePassword->has('password')) <p class="text-red-500 text-xs mt-1">{{ $errors->updatePassword->first('password') }}</p> @endif
                </div>
                <div>
                    <label for="update_password_confirmation" class="{{ $label }}">Confirm new password</label>
                    <x-password-input id="update_password_confirmation" name="password_confirmation" autocomplete="new-password" />
                    @if($errors->updatePassword->has('password_confirmation')) <p class="text-red-500 text-xs mt-1">{{ $errors->updatePassword->first('password_confirmation') }}</p> @endif
                </div>

                <button type="submit" class="bg-white hover:bg-gray-200 text-black font-black px-8 py-3 rounded-lg transition">Update password</button>
            </form>
        </section>

        <!-- Delete account (not offered to the administrator) -->
        @if($user->role !== 'admin')
            <section class="bg-[#141414] border border-red-500/20 rounded-2xl p-6 sm:p-8" x-data="{ open: {{ $errors->userDeletion->isNotEmpty() ? 'true' : 'false' }} }">
                <h2 class="text-lg font-bold text-red-400">Delete account</h2>
                <p class="text-gray-500 text-sm mt-1">This permanently removes your account{{ $isCustomer ? ' and your booking history' : '' }}. This cannot be undone.</p>

                <button type="button" x-show="!open" @click="open = true" class="mt-5 bg-red-500/10 hover:bg-red-500/20 text-red-400 border border-red-500/30 font-bold px-6 py-2.5 rounded-lg transition">Delete my account</button>

                <form x-show="open" x-cloak method="POST" action="{{ route('profile.destroy') }}" class="mt-5 max-w-md space-y-4">
                    @csrf
                    @method('DELETE')
                    <div>
                        <label for="delete_password" class="{{ $label }}">Enter your password to confirm</label>
                        <x-password-input id="delete_password" name="password" autocomplete="current-password" />
                        @if($errors->userDeletion->has('password')) <p class="text-red-500 text-xs mt-1">{{ $errors->userDeletion->first('password') }}</p> @endif
                    </div>
                    <div class="flex gap-3">
                        <button type="submit" class="bg-red-500 hover:bg-red-600 text-white font-black px-6 py-2.5 rounded-lg transition">Permanently delete</button>
                        <button type="button" @click="open = false" class="bg-[#222] hover:bg-[#2a2a2a] text-gray-300 font-bold px-6 py-2.5 rounded-lg border border-gray-700 transition">Cancel</button>
                    </div>
                </form>
            </section>
        @endif
    </main>
</body>
</html>
