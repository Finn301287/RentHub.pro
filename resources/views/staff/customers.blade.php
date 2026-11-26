<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customers - RentHUB Staff</title>
    @include('partials.favicon')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#0a0a0a] text-white font-sans antialiased h-screen flex overflow-hidden">

    @include('staff._sidebar')

    <main class="flex-1 flex flex-col h-full overflow-y-auto relative">
        <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-orange-500/5 rounded-full blur-[100px] pointer-events-none"></div>

        <header class="bg-[#111111]/80 backdrop-blur-md border-b border-gray-800 px-8 py-5 sticky top-0 z-10">
            <h2 class="text-xl font-bold">Customers</h2>
            <p class="text-xs text-gray-500 mt-1">Contact details for everyone who rents with you.</p>
        </header>

        <div class="p-8 space-y-6 relative">
            <div class="grid grid-cols-2 gap-4 max-w-xl">
                <div class="bg-[#1a1a1a] border border-gray-800 rounded-2xl p-5"><p class="text-gray-400 text-[11px] font-bold uppercase tracking-widest">Customers</p><p class="text-4xl font-black mt-2">{{ $totalCustomers }}</p></div>
                <div class="bg-[#1a1a1a] border border-gray-800 rounded-2xl p-5"><p class="text-gray-400 text-[11px] font-bold uppercase tracking-widest">No contact number</p><p class="text-4xl font-black mt-2 {{ $missingContact > 0 ? 'text-red-400' : 'text-green-400' }}">{{ $missingContact }}</p></div>
            </div>

            <div class="bg-[#1a1a1a] border border-gray-800 rounded-2xl p-6">
                <form method="GET" action="{{ route('staff.customers') }}" class="flex flex-col sm:flex-row gap-2 mb-6">
                    <input type="text" name="q" value="{{ $q }}" placeholder="Search by name, email or phone"
                           class="flex-1 bg-[#2a2a2a] border border-gray-700 rounded-lg px-3 py-2 text-sm text-white placeholder-gray-500 focus:outline-none focus:border-orange-500">
                    <button type="submit" class="bg-orange-500 hover:bg-orange-600 text-black font-bold px-5 py-2 rounded-lg text-sm transition">Search</button>
                    @if($q !== '')
                        <a href="{{ route('staff.customers') }}" class="text-center text-gray-400 hover:text-white font-bold px-3 py-2 text-sm">Clear</a>
                    @endif
                </form>

                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead>
                            <tr class="border-b border-gray-800 text-gray-400 text-xs uppercase tracking-wider">
                                <th class="pb-3">Customer</th>
                                <th class="pb-3">Contact</th>
                                <th class="pb-3">Address</th>
                                <th class="pb-3">Emergency contact</th>
                                <th class="pb-3 text-right">Bookings</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($customers as $c)
                                <tr class="border-b border-gray-800/50 hover:bg-gray-800/20 transition align-top">
                                    <td class="py-4 pr-4">
                                        <div class="flex items-center gap-3">
                                            <span class="w-9 h-9 rounded-full bg-gray-800 text-orange-400 font-black text-xs flex items-center justify-center shrink-0">{{ $c->initials() }}</span>
                                            <div>
                                                <p class="font-bold">{{ $c->name }}</p>
                                                <p class="text-xs text-gray-500">Joined {{ $c->created_at->format('M d, Y') }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-4 pr-4 text-sm">
                                        @if($c->phone)
                                            <a href="{{ $c->phoneLink() }}" class="text-orange-400 hover:text-orange-300 font-bold">{{ $c->phone }}</a>
                                        @else
                                            <span class="text-red-400 font-bold">No number</span>
                                        @endif
                                        <p class="text-xs text-gray-500"><a href="mailto:{{ $c->email }}" class="hover:text-gray-300">{{ $c->email }}</a></p>
                                    </td>
                                    <td class="py-4 pr-4 text-sm text-gray-300 max-w-[14rem]">{{ $c->address ?: '—' }}</td>
                                    <td class="py-4 pr-4 text-sm">
                                        @if($c->emergency_contact_name || $c->emergency_contact_phone)
                                            <p class="text-gray-300">{{ $c->emergency_contact_name ?: '—' }}</p>
                                            @if($c->emergency_contact_phone)
                                                <a href="tel:{{ \App\Models\User::cleanPhone($c->emergency_contact_phone) }}" class="text-xs text-orange-400 hover:text-orange-300 font-bold">{{ $c->emergency_contact_phone }}</a>
                                            @endif
                                        @else
                                            <span class="text-gray-600">—</span>
                                        @endif
                                    </td>
                                    <td class="py-4 text-right">
                                        <p class="font-black text-lg">{{ $c->bookings_count }}</p>
                                        @if($c->bookings_max_created_at)
                                            <p class="text-[11px] text-gray-500">Last {{ \Carbon\Carbon::parse($c->bookings_max_created_at)->format('M d, Y') }}</p>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="py-12 text-center text-gray-500">{{ $q !== '' ? 'No customers match your search.' : 'No customers have registered yet.' }}</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{ $customers->links('partials.pagination') }}
            </div>
        </div>
    </main>
</body>
</html>
