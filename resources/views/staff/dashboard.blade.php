<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Staff Dashboard - RentHUB</title>
    @include('partials.favicon')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#0a0a0a] text-white font-sans antialiased h-screen flex overflow-hidden">

    @include('staff._sidebar')

    @php
        $stages = \App\Models\Booking::STAGES;

        $tabs = [
            'pending' => ['New Requests', 'Awaiting your approval'],
            'prepare' => ['To Prepare',   'Approved, being prepared'],
            'ready'   => ['Ready',        'Waiting for the customer'],
            'active'  => ['Handed Over',  'Currently with customer'],
            'done'    => ['Completed',    'Finished bookings'],
        ];

        $filtersActive = $q !== '' || $type !== 'all';
        $hour = now('Asia/Manila')->hour;
        $greet = $hour < 12 ? 'Good morning' : ($hour < 18 ? 'Good afternoon' : 'Good evening');
        $firstName = explode(' ', trim(Auth::user()->name))[0];

        $emptyText = [
            'pending' => 'No new requests. You are all caught up.',
            'prepare' => 'Nothing waiting to be prepared.',
            'ready'   => 'Nothing is waiting for pick-up right now.',
            'active'  => 'No rentals are currently with customers.',
            'done'    => 'No completed bookings yet.',
        ];
    @endphp

    <main class="flex-1 flex flex-col h-full overflow-y-auto relative">
        <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-orange-500/5 rounded-full blur-[100px] pointer-events-none"></div>

        <header class="bg-[#111111]/80 backdrop-blur-md border-b border-gray-800 px-8 py-5 flex justify-between items-center sticky top-0 z-10">
            <div>
                <h2 class="text-xl font-bold">{{ $greet }}, <span class="text-orange-500">{{ $firstName }}</span></h2>
                <p class="text-xs text-gray-500 mt-1">{{ now('Asia/Manila')->format('l, F j, Y') }} · Service Dashboard</p>
            </div>
            @if($counts['pending'] > 0 || $overdueReturns > 0)
                <div class="hidden sm:flex items-center gap-2 text-xs font-bold">
                    @if($counts['pending'] > 0)
                        <a href="{{ route('staff.dashboard', ['tab' => 'pending']) }}" class="px-3 py-1.5 rounded-full bg-yellow-500/15 text-yellow-400 border border-yellow-500/30 hover:bg-yellow-500/25 transition">{{ $counts['pending'] }} awaiting approval</a>
                    @endif
                    @if($overdueReturns > 0)
                        <span class="px-3 py-1.5 rounded-full bg-red-500/15 text-red-400 border border-red-500/30">{{ $overdueReturns }} overdue {{ \Illuminate\Support\Str::plural('return', $overdueReturns) }}</span>
                    @endif
                </div>
            @endif
        </header>

        <div class="p-8 space-y-8 relative">
            @if(session('success'))
                <div class="bg-green-500/10 text-green-500 p-4 rounded-lg border border-green-500/20 font-bold text-sm">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="bg-red-500/10 text-red-500 p-4 rounded-lg border border-red-500/20 font-bold text-sm">{{ session('error') }}</div>
            @endif

            <!-- KPI cards -->
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                <a href="{{ route('staff.dashboard', ['tab' => 'pending']) }}" class="bg-[#1a1a1a] border border-gray-800 hover:border-yellow-500/40 rounded-2xl p-5 transition">
                    <div class="flex items-center justify-between">
                        <p class="text-gray-400 text-[11px] font-bold uppercase tracking-widest">Awaiting approval</p>
                        <span class="w-8 h-8 rounded-lg bg-yellow-500/15 text-yellow-400 flex items-center justify-center"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg></span>
                    </div>
                    <p class="text-4xl font-black mt-3 text-yellow-400">{{ $counts['pending'] }}</p>
                    <p class="text-xs text-gray-500 mt-1">New booking requests</p>
                </a>

                <div class="bg-[#1a1a1a] border border-gray-800 rounded-2xl p-5">
                    <div class="flex items-center justify-between">
                        <p class="text-gray-400 text-[11px] font-bold uppercase tracking-widest">Pickups due</p>
                        <span class="w-8 h-8 rounded-lg bg-blue-500/15 text-blue-400 flex items-center justify-center"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg></span>
                    </div>
                    <p class="text-4xl font-black mt-3 text-blue-400">{{ $pickupsToday->count() }}</p>
                    <p class="text-xs text-gray-500 mt-1">{{ $pickupsToday->where('service_stage', '!=', 'ready')->count() }} not ready yet</p>
                </div>

                <div class="bg-[#1a1a1a] border border-gray-800 rounded-2xl p-5">
                    <div class="flex items-center justify-between">
                        <p class="text-gray-400 text-[11px] font-bold uppercase tracking-widest">Returns due</p>
                        <span class="w-8 h-8 rounded-lg {{ $overdueReturns > 0 ? 'bg-red-500/15 text-red-400' : 'bg-green-500/15 text-green-400' }} flex items-center justify-center"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"/></svg></span>
                    </div>
                    <p class="text-4xl font-black mt-3 {{ $overdueReturns > 0 ? 'text-red-400' : 'text-green-400' }}">{{ $returnsDue->count() }}</p>
                    <p class="text-xs {{ $overdueReturns > 0 ? 'text-red-400 font-bold' : 'text-gray-500' }} mt-1">{{ $overdueReturns > 0 ? $overdueReturns . ' overdue' : 'None overdue' }}</p>
                </div>

                <div class="bg-[#1a1a1a] border border-gray-800 rounded-2xl p-5">
                    <div class="flex items-center justify-between">
                        <p class="text-gray-400 text-[11px] font-bold uppercase tracking-widest">Revenue this month</p>
                        <span class="w-8 h-8 rounded-lg bg-orange-500/15 text-orange-400 flex items-center justify-center font-black text-sm">₱</span>
                    </div>
                    <p class="text-3xl font-black mt-3 text-orange-500 truncate">₱{{ number_format($revenueMonth, 0) }}</p>
                    <p class="text-xs text-gray-500 mt-1">Approved bookings</p>
                </div>
            </div>

            <!-- Today's schedule + utilization -->
            <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
                <div class="bg-[#1a1a1a] border border-gray-800 rounded-2xl p-6">
                    <h3 class="font-bold text-lg mb-1">Pickups &amp; Move-ins Due</h3>
                    <p class="text-gray-500 text-xs mb-4">Starting today or earlier and not handed over yet.</p>
                    @forelse($pickupsToday->take(5) as $b)
                        <a href="{{ route('staff.booking.show', $b->id) }}" class="flex items-center justify-between gap-3 p-3 rounded-lg hover:bg-gray-800/40 transition border-b border-gray-800/50 last:border-0">
                            <div class="min-w-0">
                                <p class="font-bold truncate">{{ $b->user->name }} <span class="text-gray-500 font-normal">· {{ $b->itemTitle() }}</span></p>
                                <p class="text-xs text-gray-500">Prep {{ $b->checklistDone() }}/{{ $b->checklistTotal() }} · {{ $stages[$b->service_stage] ?? '' }}</p>
                            </div>
                            <span class="text-xs font-bold px-2 py-1 rounded-full shrink-0 {{ $b->service_stage === 'ready' ? 'bg-green-500/20 text-green-500' : 'bg-red-500/20 text-red-500' }}">
                                {{ $b->service_stage === 'ready' ? 'Ready' : 'Not ready' }}
                            </span>
                        </a>
                    @empty
                        <p class="text-gray-500 text-sm py-4 text-center">Nothing due. You're on top of it.</p>
                    @endforelse
                    @if($pickupsToday->count() > 5)
                        <p class="text-xs text-gray-500 text-center mt-3">+ {{ $pickupsToday->count() - 5 }} more in the "To Prepare" and "Ready" lists</p>
                    @endif
                </div>

                <div class="bg-[#1a1a1a] border border-gray-800 rounded-2xl p-6">
                    <h3 class="font-bold text-lg mb-1">Returns &amp; Check-outs Due</h3>
                    <p class="text-gray-500 text-xs mb-4">Ending today or overdue.</p>
                    @forelse($returnsDue->take(5) as $b)
                        <a href="{{ route('staff.booking.show', $b->id) }}" class="flex items-center justify-between gap-3 p-3 rounded-lg hover:bg-gray-800/40 transition border-b border-gray-800/50 last:border-0">
                            <div class="min-w-0">
                                <p class="font-bold truncate">{{ $b->user->name }} <span class="text-gray-500 font-normal">· {{ $b->itemTitle() }}</span></p>
                                <p class="text-xs text-gray-500">Ends {{ $b->end_date->format('M d, Y') }}@if($b->user->phone) · <span class="text-orange-400">{{ $b->user->phone }}</span>@endif</p>
                            </div>
                            <span class="text-xs font-bold px-2 py-1 rounded-full shrink-0 {{ $b->end_date->isPast() && !$b->end_date->isToday() ? 'bg-red-500/20 text-red-500' : 'bg-yellow-500/20 text-yellow-500' }}">
                                {{ $b->end_date->isToday() ? 'Due today' : 'Overdue' }}
                            </span>
                        </a>
                    @empty
                        <p class="text-gray-500 text-sm py-4 text-center">No returns due.</p>
                    @endforelse
                    @if($returnsDue->count() > 5)
                        <p class="text-xs text-gray-500 text-center mt-3">+ {{ $returnsDue->count() - 5 }} more in the "Handed Over" list</p>
                    @endif
                </div>

                <div class="bg-[#1a1a1a] border border-gray-800 rounded-2xl p-6">
                    <div class="flex items-center justify-between mb-1">
                        <h3 class="font-bold text-lg">Utilization</h3>
                        <a href="{{ route('staff.inventory') }}" class="text-xs font-bold text-orange-500 hover:text-orange-400">View inventory →</a>
                    </div>
                    <p class="text-gray-500 text-xs mb-5">What is rented out right now.</p>
                    @foreach(['cars' => 'Cars', 'houses' => 'Houses'] as $key => $label)
                        @php $u = $utilization[$key]; @endphp
                        <div class="mb-5 last:mb-0">
                            <div class="flex justify-between text-sm mb-2">
                                <span class="font-bold">{{ $label }}</span>
                                <span class="text-gray-400">{{ $u['rented'] }} of {{ $u['total'] }} rented · <span class="font-bold text-orange-400">{{ $u['percent'] }}%</span></span>
                            </div>
                            <div class="h-2.5 bg-gray-800 rounded-full overflow-hidden"><div class="h-full bg-orange-500" style="width: {{ $u['percent'] }}%"></div></div>
                            <p class="text-[11px] text-gray-500 mt-1.5">{{ $u['total'] - $u['rented'] }} available</p>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Bookings -->
            <div class="bg-[#1a1a1a] border border-gray-800 rounded-2xl p-6">
                <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 mb-5">
                    <div>
                        <h3 class="text-lg font-bold">Bookings</h3>
                        <p class="text-gray-500 text-xs mt-0.5">{{ $tabs[$tab][1] }}</p>
                    </div>

                    <!-- Search & filter -->
                    <form method="GET" action="{{ route('staff.dashboard') }}" class="flex flex-col sm:flex-row gap-2">
                        <input type="hidden" name="tab" value="{{ $tab }}">
                        <div class="relative">
                            <svg class="w-4 h-4 text-gray-500 absolute left-3 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z"/></svg>
                            <input type="text" name="q" value="{{ $q }}" placeholder="Name, email, phone or RH-00012"
                                   class="w-full sm:w-64 bg-[#2a2a2a] border border-gray-700 rounded-lg pl-9 pr-3 py-2 text-sm text-white placeholder-gray-500 focus:outline-none focus:border-orange-500">
                        </div>
                        <select name="type" class="bg-[#2a2a2a] border border-gray-700 rounded-lg px-3 py-2 text-sm text-white focus:outline-none focus:border-orange-500">
                            <option value="all" {{ $type === 'all' ? 'selected' : '' }}>All types</option>
                            <option value="car" {{ $type === 'car' ? 'selected' : '' }}>Cars</option>
                            <option value="house" {{ $type === 'house' ? 'selected' : '' }}>Houses</option>
                        </select>
                        <button type="submit" class="bg-orange-500 hover:bg-orange-600 text-black font-bold px-4 py-2 rounded-lg text-sm transition">Search</button>
                        @if($filtersActive)
                            <a href="{{ route('staff.dashboard', ['tab' => $tab]) }}" class="text-center text-gray-400 hover:text-white font-bold px-3 py-2 text-sm">Clear</a>
                        @endif
                    </form>
                </div>

                <!-- Pipeline tabs -->
                <div class="flex flex-wrap gap-2 mb-5 border-b border-gray-800 pb-5">
                    @foreach($tabs as $key => [$label, $hint])
                        <a href="{{ route('staff.dashboard', array_filter(['tab' => $key, 'q' => $q, 'type' => $type !== 'all' ? $type : null])) }}"
                           class="flex items-center gap-2 px-4 py-2 rounded-lg border text-sm font-bold transition {{ $tab === $key ? 'bg-orange-500/10 border-orange-500/40 text-orange-500' : 'bg-[#222] border-gray-800 text-gray-400 hover:text-white hover:border-gray-600' }}">
                            {{ $label }}
                            <span class="text-[11px] font-black px-2 py-0.5 rounded-full {{ $tab === $key ? 'bg-orange-500 text-black' : ($key === 'pending' && $counts[$key] > 0 ? 'bg-yellow-500/20 text-yellow-400' : 'bg-gray-800 text-gray-400') }}">{{ $counts[$key] }}</span>
                        </a>
                    @endforeach
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead>
                            <tr class="border-b border-gray-800 text-gray-400 text-xs uppercase tracking-wider">
                                <th class="pb-3">Customer</th>
                                <th class="pb-3">Item</th>
                                <th class="pb-3">Schedule</th>
                                <th class="pb-3">Preparation</th>
                                <th class="pb-3">Total</th>
                                <th class="pb-3 text-right">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($bookings as $booking)
                                <tr class="border-b border-gray-800/50 hover:bg-gray-800/20 transition">
                                    <td class="py-4 pr-4">
                                        <div class="flex items-center gap-3">
                                            <span class="w-9 h-9 rounded-full bg-gray-800 text-orange-400 font-black text-xs flex items-center justify-center shrink-0">{{ $booking->user->initials() }}</span>
                                            <div>
                                                <p class="font-bold">{{ $booking->user->name }} <span class="text-[10px] text-gray-500 font-bold ml-1">{{ $booking->reference() }}</span></p>
                                                @if($booking->user->phone)
                                                    <a href="{{ $booking->user->phoneLink() }}" class="text-xs text-orange-400 hover:text-orange-300 font-bold">{{ $booking->user->phone }}</a>
                                                @else
                                                    <span class="text-xs text-red-400 font-bold">No contact number</span>
                                                @endif
                                                <p class="text-xs text-gray-500">{{ $booking->user->email }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-4 pr-4">
                                        <p class="font-bold">{{ $booking->itemTitle() }}</p>
                                        <p class="text-xs text-gray-500">{{ $booking->itemSubtitle() }}</p>
                                    </td>
                                    <td class="py-4 pr-4 text-sm text-gray-300">
                                        {{ $booking->start_date->format('M d') }} → {{ $booking->end_date->format('M d, Y') }}
                                        <p class="text-xs text-gray-500">{{ $booking->durationLabel() }}</p>
                                        @if($u = $booking->urgencyLabel())
                                            <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-red-500/20 text-red-500 uppercase">{{ $u }}</span>
                                        @endif
                                    </td>
                                    <td class="py-4 pr-4 w-44">
                                        @if($booking->status === 'approved')
                                            <div class="flex items-center gap-2">
                                                <div class="flex-1 h-2 bg-gray-800 rounded-full overflow-hidden">
                                                    <div class="h-full bg-orange-500" style="width: {{ $booking->progressPercent() }}%"></div>
                                                </div>
                                                <span class="text-xs text-gray-400">{{ $booking->checklistDone() }}/{{ $booking->checklistTotal() }}</span>
                                            </div>
                                            <p class="text-[11px] text-gray-500 mt-1">{{ $stages[$booking->service_stage] ?? '' }}</p>
                                        @else
                                            <span class="text-xs text-gray-500">Not started</span>
                                        @endif
                                    </td>
                                    <td class="py-4 pr-4 text-orange-500 font-bold">₱{{ number_format($booking->total_price, 2) }}</td>
                                    <td class="py-4 text-right whitespace-nowrap">
                                        @if($booking->status === 'pending')
                                            <div class="flex items-center justify-end gap-2">
                                                <a href="{{ route('staff.booking.show', $booking->id) }}" class="border border-gray-600 hover:border-orange-500 hover:text-orange-500 text-gray-200 font-bold py-1.5 px-4 rounded-lg text-sm transition">Review</a>
                                                <form method="POST" action="{{ route('staff.approve', $booking->id) }}">
                                                    @csrf
                                                    <button type="submit" class="bg-green-500 hover:bg-green-600 text-black font-bold py-1.5 px-4 rounded-lg text-sm transition">Approve</button>
                                                </form>
                                            </div>
                                        @else
                                            <a href="{{ route('staff.booking.show', $booking->id) }}" class="inline-block bg-orange-500 hover:bg-orange-600 text-black font-bold py-1.5 px-4 rounded-lg text-sm transition">
                                                {{ $booking->service_stage === 'completed' ? 'View' : 'Open' }}
                                            </a>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="py-12 text-center text-gray-500">
                                        {{ $filtersActive ? 'No bookings match your search in this list.' : $emptyText[$tab] }}
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{ $bookings->links('partials.pagination') }}
            </div>
        </div>
    </main>
</body>
</html>
