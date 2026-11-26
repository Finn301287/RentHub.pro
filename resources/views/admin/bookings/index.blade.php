<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Bookings - RentHUB Admin</title>
    @include('partials.favicon')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#0a0a0a] text-white font-sans antialiased h-screen flex overflow-hidden">
    @include('admin._sidebar')
    <main class="flex-1 h-full overflow-y-auto">
    <div class="max-w-7xl mx-auto py-10 px-4">
        
        <!-- Header with Search -->
        <div class="mb-8">
            <div class="flex justify-between items-center mb-6">
                <div>
                    <h1 class="text-3xl font-bold text-orange-500">Booking Command Center</h1>
                    <p class="text-gray-400">Monitor all transactions, revenue, and booking statuses.</p>
                </div>
                <a href="{{ route('admin.dashboard') }}" class="text-gray-400 hover:text-white transition font-bold">← Back to Dashboard</a>
            </div>

            <form method="GET" action="{{ route('admin.bookings.index') }}" class="relative max-w-md">
                <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Search by customer, email, or status..." 
                       class="w-full bg-[#1a1a1a] border border-gray-700 rounded-xl py-3 pl-12 pr-4 text-white focus:outline-none focus:border-orange-500 transition shadow-lg">
                <svg class="w-5 h-5 text-gray-400 absolute left-4 top-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                @if($search)
                    <a href="{{ route('admin.bookings.index') }}" class="absolute right-4 top-3.5 text-gray-500 hover:text-white text-sm font-bold">Clear</a>
                @endif
            </form>
        </div>

        <!-- Revenue Stats -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-10">
            <div class="bg-gradient-to-br from-[#1a1a1a] to-[#111] border border-green-500/30 rounded-2xl p-6 relative overflow-hidden shadow-[0_0_20px_rgba(34,197,94,0.1)]">
                <h3 class="text-gray-400 text-xs font-bold uppercase tracking-widest mb-1">Total Confirmed Revenue</h3>
                <p class="text-5xl font-black text-green-500">₱{{ number_format($totalRevenue, 2) }}</p>
            </div>
            
            <div class="bg-gradient-to-br from-[#1a1a1a] to-[#111] border border-orange-500/30 rounded-2xl p-6 relative overflow-hidden shadow-[0_0_20px_rgba(249,115,22,0.1)]">
                <h3 class="text-gray-400 text-xs font-bold uppercase tracking-widest mb-1">Pending Revenue</h3>
                <p class="text-5xl font-black text-orange-500">₱{{ number_format($pendingRevenue, 2) }}</p>
            </div>
        </div>

        @if(session('success'))
            <div class="bg-green-500/10 text-green-500 p-4 rounded-xl mb-6 text-sm font-bold border border-green-500/20">{{ session('success') }}</div>
        @endif

        <!-- Bookings Table -->
        <div class="bg-[#1a1a1a] border border-gray-800 rounded-2xl overflow-hidden shadow-2xl">
            <table class="w-full text-left">
                <thead class="bg-[#222] border-b border-gray-800 text-gray-400 text-xs uppercase tracking-wider">
                    <tr>
                        <th class="p-5">Customer</th>
                        <th class="p-5">Item Rented</th>
                        <th class="p-5">Dates</th>
                        <th class="p-5">Total Price</th>
                        <th class="p-5">Status</th>
                        <th class="p-5 text-right">Admin Override</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($bookings as $booking)
                        <tr class="border-b border-gray-800/50 hover:bg-gray-800/30 transition">
                            <td class="p-5">
                                <p class="font-bold text-white">{{ $booking->user->name }}</p>
                                <p class="text-xs text-gray-400">{{ $booking->user->email }}</p>
                            </td>
                            <td class="p-5">
                                <span class="bg-gray-800 text-gray-300 px-3 py-1 rounded-md text-xs font-bold uppercase border border-gray-700">
                                    {{ str_replace('App\Models\\', '', $booking->item_type) }} #{{ $booking->item_id }}
                                </span>
                            </td>
                            <td class="p-5 text-sm text-gray-400">
                                {{ \Carbon\Carbon::parse($booking->start_date)->format('M d, Y') }} to {{ \Carbon\Carbon::parse($booking->end_date)->format('M d, Y') }}
                            </td>
                            <td class="p-5 text-orange-500 font-bold">₱{{ number_format($booking->total_price, 2) }}</td>
                            <td class="p-5">
                                @if($booking->status === 'pending')
                                    <span class="bg-yellow-500/20 text-yellow-500 px-3 py-1 rounded-full text-xs font-bold uppercase border border-yellow-500/20">Pending</span>
                                @elseif($booking->status === 'approved')
                                    <span class="bg-green-500/20 text-green-500 px-3 py-1 rounded-full text-xs font-bold uppercase border border-green-500/20">Approved</span>
                                @else
                                    <span class="bg-red-500/20 text-red-500 px-3 py-1 rounded-full text-xs font-bold uppercase border border-red-500/20">Cancelled</span>
                                @endif
                            </td>
                            <td class="p-5 text-right">
                                <form method="POST" action="{{ route('admin.bookings.status', $booking->id) }}" class="flex justify-end gap-2">
                                    @csrf
                                    <select name="status" onchange="this.form.submit()" class="bg-[#222] border border-gray-700 text-sm text-white rounded-lg px-3 py-1.5 focus:outline-none focus:border-orange-500 cursor-pointer">
                                        <option value="pending" {{ $booking->status == 'pending' ? 'selected' : '' }}>Set Pending</option>
                                        <option value="approved" {{ $booking->status == 'approved' ? 'selected' : '' }}>Set Approved</option>
                                        <option value="cancelled" {{ $booking->status == 'cancelled' ? 'selected' : '' }}>Set Cancelled</option>
                                    </select>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="p-12 text-center text-gray-500">No bookings found matching your search.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    </main>
</body>
</html>