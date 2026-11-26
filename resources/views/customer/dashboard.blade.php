<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Bookings - {{ $support['name'] }}</title>
    @include('partials.favicon')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        [x-cloak]{display:none !important}
        html{scroll-behavior:smooth}
        /* Rent history scrolls inside its own box so "Available right now" stays easy to reach */
        .history-scroll{max-height:44rem;overflow-y:auto;padding-right:.5rem;scrollbar-width:thin;scrollbar-color:#f97316 #1a1a1a}
        .history-scroll::-webkit-scrollbar{width:8px}
        .history-scroll::-webkit-scrollbar-track{background:#1a1a1a;border-radius:9999px}
        .history-scroll::-webkit-scrollbar-thumb{background:#f97316;border-radius:9999px}
        #available-now{scroll-margin-top:1.5rem}
        .grad-text{background:linear-gradient(90deg,#f97316,#facc15);-webkit-background-clip:text;background-clip:text;color:transparent}
        .nav-links{display:none;align-items:center;gap:1.5rem}
        .hero-grid{display:grid;grid-template-columns:1fr;gap:1.5rem}
        .stats-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:1rem}
        .rentals-head{display:flex;flex-direction:column;gap:1rem;margin-bottom:1.25rem}
        .rental-card{display:flex;flex-direction:column}
        .rental-img{position:relative;height:11rem;flex-shrink:0}
        .rental-body{flex:1;min-width:0}
        .details-grid{display:grid;grid-template-columns:1fr;gap:1.5rem}
        .suggest-grid{display:grid;grid-template-columns:1fr;gap:1rem}
        .support-box{display:flex;flex-direction:column;gap:1.5rem}
        .support-actions{display:flex;flex-direction:column;gap:.75rem}
        @media(min-width:640px){
            .nav-links{display:flex}
            .rentals-head{flex-direction:row;align-items:center;justify-content:space-between}
            .rental-card{flex-direction:row}
            .rental-img{width:14rem;height:auto;min-height:12rem}
            .support-actions{flex-direction:row}
            .suggest-grid{grid-template-columns:repeat(2,minmax(0,1fr))}
        }
        @media(min-width:768px){
            .details-grid{grid-template-columns:1fr 1fr}
            .support-box{flex-direction:row;align-items:center}
            .support-actions{margin-left:auto}
        }
        @media(min-width:1024px){
            .hero-grid{grid-template-columns:5fr 7fr;align-items:stretch}
            .stats-grid{grid-template-columns:repeat(4,minmax(0,1fr))}
            .suggest-grid{grid-template-columns:repeat(3,minmax(0,1fr))}
        }
    </style>
</head>
<body class="bg-[#0a0a0a] text-white font-sans antialiased min-h-screen">

@php
    $hour = now('Asia/Manila')->hour;
    $greet = $hour < 12 ? 'Good morning' : ($hour < 18 ? 'Good afternoon' : 'Good evening');
    $firstName = explode(' ', trim(Auth::user()->name))[0];

    $groups = [
        'pending'   => ['Awaiting approval', 'bg-yellow-500/15 text-yellow-400 border-yellow-500/30'],
        'upcoming'  => ['Upcoming',          'bg-blue-500/15 text-blue-400 border-blue-500/30'],
        'active'    => ['In progress',       'bg-orange-500/15 text-orange-400 border-orange-500/30'],
        'completed' => ['Completed',         'bg-green-500/15 text-green-400 border-green-500/30'],
        'cancelled' => ['Cancelled',         'bg-red-500/15 text-red-400 border-red-500/30'],
    ];

    $filters = [
        'all' => 'All', 'pending' => 'Pending', 'upcoming' => 'Upcoming',
        'active' => 'In progress', 'completed' => 'Completed', 'cancelled' => 'Cancelled',
    ];
@endphp

    <!-- Glow background -->
    <div class="fixed inset-0 pointer-events-none overflow-hidden -z-0">
        <div class="absolute -top-40 -right-40 w-[600px] h-[600px] bg-orange-500/10 rounded-full blur-[120px]"></div>
        <div class="absolute top-1/2 -left-40 w-[500px] h-[500px] bg-blue-500/5 rounded-full blur-[120px]"></div>
    </div>

    <!-- Navbar -->
    <nav class="sticky top-0 z-30 bg-[#0a0a0a]/80 backdrop-blur-xl border-b border-gray-800/80">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 h-16 flex justify-between items-center">
            <a href="/" class="text-2xl font-black tracking-tight text-orange-500">{{ $support['name'] }}</a>

            <div class="flex items-center gap-3 sm:gap-6">
                <div class="nav-links">
                    <a href="{{ route('cars.index') }}" class="text-sm font-bold text-gray-400 hover:text-white transition">Browse Cars</a>
                    <a href="{{ route('houses.index') }}" class="text-sm font-bold text-gray-400 hover:text-white transition">Browse Houses</a>
                </div>

                <div class="relative" x-data="{ open: false }" @click.outside="open = false">
                    <button @click="open = !open" class="flex items-center gap-2 pl-2 pr-3 py-1.5 rounded-full bg-[#1a1a1a] border border-gray-800 hover:border-gray-600 transition">
                        <span class="w-8 h-8 rounded-full bg-orange-500 flex items-center justify-center font-black text-black text-sm">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</span>
                        <span class="text-sm font-bold">{{ $firstName }}</span>
                        <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </button>
                    <div x-show="open" x-cloak x-transition.origin.top.right class="absolute right-0 mt-2 w-48 bg-[#161616] border border-gray-800 rounded-xl shadow-2xl overflow-hidden">
                        <a href="{{ route('profile.edit') }}" class="block px-4 py-3 text-sm font-bold text-gray-300 hover:bg-gray-800 hover:text-white transition">My Profile</a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="w-full text-left px-4 py-3 text-sm font-bold text-red-500 hover:bg-red-500/10 transition">Log out</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <main class="relative z-10 max-w-6xl mx-auto px-4 sm:px-6 py-8 space-y-8">

        <!-- Incomplete profile reminder -->
        @unless(Auth::user()->hasCompleteProfile())
            <div class="flex flex-col sm:flex-row sm:items-center gap-3 bg-yellow-500/10 border border-yellow-500/30 rounded-xl p-4">
                <div class="flex-1">
                    <p class="text-sm font-black text-yellow-400">Complete your profile to book</p>
                    <p class="text-xs text-gray-400 mt-0.5">Add your contact number and address so the rental manager can reach you.</p>
                </div>
                <a href="{{ route('profile.edit') }}" class="text-sm font-black bg-yellow-400 hover:bg-yellow-300 text-black px-5 py-2 rounded-lg text-center transition">Complete profile</a>
            </div>
        @endunless

        <!-- Flash messages -->
        @if(session('success'))
            <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 5000)" x-show="show" x-transition
                 class="flex items-center justify-between bg-green-500/10 text-green-400 p-4 rounded-xl border border-green-500/20 text-sm font-bold">
                <span>{{ session('success') }}</span>
                <button @click="show = false" class="text-green-400/60 hover:text-green-400">✕</button>
            </div>
        @endif
        @if(session('error'))
            <div x-data="{ show: true }" x-show="show" x-transition
                 class="flex items-center justify-between bg-red-500/10 text-red-400 p-4 rounded-xl border border-red-500/20 text-sm font-bold">
                <span>{{ session('error') }}</span>
                <button @click="show = false" class="text-red-400/60 hover:text-red-400">✕</button>
            </div>
        @endif

        <!-- Greeting + featured booking -->
        <section class="hero-grid">
            <div class="flex flex-col justify-center">
                <p class="text-orange-500 text-xs font-black uppercase tracking-[0.25em] mb-3">My Bookings</p>
                <h1 class="text-4xl sm:text-5xl font-black leading-tight">{{ $greet }},<br><span class="grad-text">{{ $firstName }}</span></h1>
                <p class="text-gray-400 mt-4">Track every rental from request to return, all in one place.</p>
                <div class="flex flex-wrap gap-3 mt-6">
                    <a href="{{ route('cars.index') }}" class="bg-orange-500 hover:bg-orange-600 text-black font-bold py-3 px-6 rounded-xl transition shadow-[0_0_25px_rgba(249,115,22,0.35)]">Rent a Car</a>
                    <a href="{{ route('houses.index') }}" class="bg-white/5 hover:bg-white/10 border border-gray-700 text-white font-bold py-3 px-6 rounded-xl transition">Find a House</a>
                </div>
            </div>

            <div class="min-w-0">
                @if($featured)
                    @php
                        $fg = $featured->customerGroup();
                        if ($fg === 'active') {
                            $daysLeft = $featured->daysTo($featured->end_date);
                            $bigNumber = max($daysLeft, 0);
                            $bigLabel = $daysLeft < 0 ? 'overdue' : ($daysLeft === 1 ? 'day left' : 'days left');
                            $kicker = 'Currently with you';
                        } elseif ($fg === 'upcoming') {
                            $daysTo = $featured->daysTo($featured->start_date);
                            $bigNumber = max($daysTo, 0);
                            $bigLabel = $daysTo <= 0 ? 'starts today' : ($daysTo === 1 ? 'day to go' : 'days to go');
                            $kicker = 'Next up';
                        } else {
                            $bigNumber = '…';
                            $bigLabel = 'awaiting approval';
                            $kicker = 'Latest request';
                        }
                    @endphp
                    <div class="relative overflow-hidden rounded-3xl border border-gray-800 bg-[#111] shadow-2xl">
                        <img src="{{ $featured->itemImage() }}" alt="" class="absolute inset-0 w-full h-full object-cover opacity-30">
                        <div class="absolute inset-0" style="background:linear-gradient(90deg,#0a0a0a 0%,rgba(10,10,10,.9) 50%,rgba(10,10,10,.4) 100%)"></div>

                        <div class="relative p-6 sm:p-8">
                            <div class="flex justify-between items-start gap-4">
                                <div class="min-w-0">
                                    <p class="text-orange-500 text-[11px] font-black uppercase tracking-[0.25em]">{{ $kicker }}</p>
                                    <h2 class="text-2xl sm:text-3xl font-black mt-1 truncate">{{ $featured->itemTitle() }}</h2>
                                    <p class="text-gray-400 text-sm mt-1">{{ $featured->start_date->format('M d') }} → {{ $featured->end_date->format('M d, Y') }} · {{ $featured->durationLabel() }}</p>
                                </div>
                                <div class="text-right shrink-0">
                                    <p class="text-5xl font-black text-orange-500 leading-none">{{ $bigNumber }}</p>
                                    <p class="text-[11px] text-gray-400 font-bold uppercase tracking-wider mt-1">{{ $bigLabel }}</p>
                                </div>
                            </div>

                            <div class="mt-8">
                                @if($fg === 'pending')
                                    <div class="flex items-center gap-3 bg-yellow-500/10 border border-yellow-500/20 rounded-xl px-4 py-3">
                                        <span class="relative flex h-3 w-3"><span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-yellow-400 opacity-75"></span><span class="relative inline-flex rounded-full h-3 w-3 bg-yellow-400"></span></span>
                                        <p class="text-sm font-bold text-yellow-400">Waiting for a manager to approve your request.</p>
                                    </div>
                                @else
                                    @include('customer._tracker', ['b' => $featured])
                                    @if($featured->customerProgressText())
                                        <p class="text-center text-sm text-gray-300 font-bold mt-5">{{ $featured->customerProgressText() }}</p>
                                    @endif
                                @endif
                            </div>
                        </div>
                    </div>
                @else
                    <div class="w-full rounded-3xl border border-dashed border-gray-700 bg-[#111]/60 px-8 py-12 text-center h-full flex flex-col items-center justify-center">
                        <div class="w-16 h-16 rounded-2xl bg-orange-500/10 flex items-center justify-center mb-4">
                            <svg class="w-8 h-8 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        </div>
                        <h3 class="text-xl font-black">No bookings yet</h3>
                        <p class="text-gray-400 text-sm mt-2 max-w-sm mx-auto">Pick a car or a home and your booking will show up here with live progress tracking.</p>
                    </div>
                @endif
            </div>
        </section>

        <!-- Stats -->
        <section class="stats-grid">
            @php
                $stats = [
                    ['Total Bookings', $counts['all'],      'text-white',       'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2'],
                    ['In Progress',    $counts['active'],   'text-orange-500',  'M13 10V3L4 14h7v7l9-11h-7z'],
                    ['Upcoming',       $counts['upcoming'], 'text-blue-400',    'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z'],
                    ['Total Spent',    '₱' . number_format($totalSpent, 2), 'text-green-400', 'M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z'],
                ];
            @endphp
            @foreach($stats as [$label, $value, $color, $icon])
                <div class="group bg-[#141414] border border-gray-800 hover:border-orange-500/40 rounded-2xl p-5 transition relative overflow-hidden">
                    <div class="absolute -top-6 -right-6 w-20 h-20 bg-orange-500/5 rounded-full group-hover:bg-orange-500/10 transition"></div>
                    <svg class="w-5 h-5 text-gray-500 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $icon }}"/></svg>
                    <p class="text-2xl sm:text-3xl font-black {{ $color }}">{{ $value }}</p>
                    <p class="text-[11px] text-gray-500 font-bold uppercase tracking-widest mt-1">{{ $label }}</p>
                </div>
            @endforeach
        </section>

        <!-- Bookings list with filters -->
        <section x-data="{ filter: 'all', counts: @js($counts) }">
            <div class="rentals-head">
                <div class="flex flex-wrap items-center gap-x-4 gap-y-2">
                    <h2 class="text-2xl font-black">Your Rentals</h2>
                    @if($suggestions->isNotEmpty() || $unavailable->isNotEmpty())
                        <a href="#available-now" class="inline-flex items-center gap-1.5 text-xs font-black uppercase tracking-wider px-3 py-1.5 rounded-full bg-green-500/10 text-green-400 border border-green-500/30 hover:bg-green-500 hover:text-black transition">
                            Available right now
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/></svg>
                        </a>
                    @endif
                </div>
                <div class="flex gap-2 overflow-x-auto pb-1">
                    @foreach($filters as $key => $label)
                        <button @click="filter = '{{ $key }}'"
                            :class="filter === '{{ $key }}' ? 'bg-orange-500 text-black border-orange-500' : 'bg-[#141414] text-gray-400 border-gray-800 hover:text-white hover:border-gray-600'"
                            class="shrink-0 flex items-center gap-2 px-4 py-2 rounded-full border text-sm font-bold transition">
                            {{ $label }}
                            <span class="text-[11px] px-1.5 rounded-full" :class="filter === '{{ $key }}' ? 'bg-black/20' : 'bg-gray-800'">{{ $counts[$key] }}</span>
                        </button>
                    @endforeach
                </div>
            </div>

            <div class="space-y-4 history-scroll">
                @foreach($bookings as $b)
                    @php
                        $g = $b->customerGroup();
                        [$gLabel, $gClasses] = $groups[$g];
                        $timeline = [
                            ['Request sent',        $b->created_at],
                            ['Approved',            $b->confirmed_at],
                            ['Preparation started', $b->preparing_at],
                            ['Ready for handover',  $b->ready_at],
                            ['Handed over',         $b->handed_over_at],
                            ['Completed',           $b->completed_at],
                        ];
                    @endphp
                    <article x-data="{ open: false }" x-show="filter === 'all' || filter === '{{ $g }}'" x-transition.opacity
                             class="bg-[#141414] border border-gray-800 hover:border-gray-700 rounded-2xl overflow-hidden transition {{ $g === 'cancelled' ? 'opacity-70' : '' }}">
                        <div class="rental-card">
                            <div class="rental-img">
                                <img src="{{ $b->itemImage() }}" alt="" class="absolute inset-0 w-full h-full object-cover {{ $g === 'cancelled' ? 'grayscale' : '' }}">
                                <span class="absolute top-3 left-3 text-[10px] font-black uppercase tracking-wider px-2 py-1 rounded-md bg-black/70 backdrop-blur text-white">{{ $b->isCar() ? 'Car' : 'House' }}</span>
                            </div>

                            <div class="rental-body p-5 sm:p-6">
                                <div class="flex flex-wrap justify-between gap-3">
                                    <div class="min-w-0">
                                        <p class="text-[11px] text-gray-500 font-bold tracking-widest">{{ $b->reference() }}</p>
                                        <h3 class="text-xl font-black truncate">{{ $b->itemTitle() }}</h3>
                                        <p class="text-sm text-gray-400 mt-1">{{ $b->start_date->format('M d, Y') }} → {{ $b->end_date->format('M d, Y') }} · {{ $b->durationLabel() }}</p>
                                    </div>
                                    <div class="text-right">
                                        <p class="text-2xl font-black text-orange-500">₱{{ number_format($b->total_price, 2) }}</p>
                                        <span class="inline-block mt-1 text-[11px] font-black uppercase tracking-wider px-3 py-1 rounded-full border {{ $gClasses }}">{{ $gLabel }}</span>
                                    </div>
                                </div>

                                <!-- Progress -->
                                <div class="mt-5">
                                    @if($g === 'pending')
                                        <div class="flex items-center gap-3 text-sm text-yellow-400 font-bold">
                                            <span class="relative flex h-2.5 w-2.5"><span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-yellow-400 opacity-75"></span><span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-yellow-400"></span></span>
                                            Waiting for manager approval
                                        </div>
                                    @elseif($g === 'cancelled')
                                        @if($b->isDeclined())
                                            <p class="text-sm text-red-400 font-bold">The manager declined this request.</p>
                                            @if($b->decline_reason)
                                                <p class="text-xs text-gray-400 mt-1">Reason: {{ $b->decline_reason }}</p>
                                            @endif
                                        @else
                                            <p class="text-sm text-red-400 font-bold">This booking was cancelled.</p>
                                        @endif
                                    @else
                                        @include('customer._tracker', ['b' => $b])
                                        @if($b->service_stage === 'preparing')
                                            <div class="mt-4 flex items-center gap-3">
                                                <div class="flex-1 h-1.5 bg-gray-800 rounded-full overflow-hidden"><div class="h-full bg-orange-500 rounded-full transition-all" style="width: {{ $b->progressPercent() }}%"></div></div>
                                                <span class="text-xs text-gray-400 font-bold">Preparation {{ $b->progressPercent() }}%</span>
                                            </div>
                                        @endif
                                    @endif
                                </div>

                                <!-- Actions -->
                                <div class="flex flex-wrap items-center gap-2 mt-5">
                                    <button @click="open = !open" class="text-sm font-bold px-4 py-2 rounded-lg bg-white/5 hover:bg-white/10 border border-gray-700 transition flex items-center gap-2">
                                        <span x-text="open ? 'Hide details' : 'View details'"></span>
                                        <svg class="w-4 h-4 transition" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                                    </button>

                                    @if($b->status === 'approved')
                                        <a href="{{ route('customer.booking.confirmation', $b->id) }}" class="text-sm font-bold px-4 py-2 rounded-lg bg-white/5 hover:bg-white/10 border border-gray-700 transition">Confirmation</a>
                                    @endif

                                    @if($b->canRebook() && in_array($g, ['completed', 'cancelled']))
                                        <a href="{{ route('rent', [$b->isCar() ? 'car' : 'house', $b->item_id]) }}" class="text-sm font-bold px-4 py-2 rounded-lg bg-orange-500 hover:bg-orange-600 text-black transition">Book again</a>
                                    @endif

                                    <a href="mailto:{{ $support['email'] }}?subject={{ rawurlencode('Question about booking ' . $b->reference()) }}" class="text-sm font-bold px-4 py-2 rounded-lg text-gray-400 hover:text-white transition">Contact support</a>

                                    @if($b->canCancel())
                                        <form method="POST" action="{{ route('customer.booking.cancel', $b->id) }}" class="ml-auto" onsubmit="return confirm('Cancel booking {{ $b->reference() }}? This cannot be undone.');">
                                            @csrf
                                            <button type="submit" class="text-sm font-bold px-4 py-2 rounded-lg text-red-500 bg-red-500/10 hover:bg-red-500 hover:text-white border border-red-500/30 transition">Cancel request</button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- Details drawer -->
                        <div x-show="open" x-cloak x-transition class="border-t border-gray-800 bg-[#0f0f0f]">
                            <div class="p-5 sm:p-6 details-grid">
                                <div>
                                    <h4 class="text-xs font-black uppercase tracking-widest text-gray-500 mb-3">Booking details</h4>
                                    <dl class="text-sm space-y-2">
                                        <div class="flex justify-between"><dt class="text-gray-400">Reference</dt><dd class="font-bold">{{ $b->reference() }}</dd></div>
                                        <div class="flex justify-between"><dt class="text-gray-400">Item</dt><dd class="font-bold text-right">{{ $b->itemTitle() }}</dd></div>
                                        @if($b->itemSubtitle())
                                            <div class="flex justify-between"><dt class="text-gray-400">Info</dt><dd class="text-right text-gray-300">{{ $b->itemSubtitle() }}</dd></div>
                                        @endif
                                        <div class="flex justify-between"><dt class="text-gray-400">Start</dt><dd>{{ $b->start_date->format('l, M d, Y') }}</dd></div>
                                        <div class="flex justify-between"><dt class="text-gray-400">End</dt><dd>{{ $b->end_date->format('l, M d, Y') }}</dd></div>
                                        <div class="flex justify-between"><dt class="text-gray-400">Duration</dt><dd>{{ $b->durationLabel() }}</dd></div>
                                        <div class="flex justify-between pt-2 border-t border-gray-800"><dt class="text-gray-400">Total</dt><dd class="font-black text-orange-500">₱{{ number_format($b->total_price, 2) }}</dd></div>
                                    </dl>
                                </div>

                                <div>
                                    <h4 class="text-xs font-black uppercase tracking-widest text-gray-500 mb-3">Activity</h4>
                                    <ol class="relative border-l border-gray-800 ml-2 space-y-4">
                                        @foreach($timeline as [$tLabel, $tTime])
                                            @if($tTime)
                                                <li class="ml-5">
                                                    <span class="absolute -left-[5px] w-2.5 h-2.5 rounded-full bg-orange-500"></span>
                                                    <p class="text-sm font-bold">{{ $tLabel }}</p>
                                                    <p class="text-xs text-gray-500">{{ $tTime->format('M d, Y · g:i A') }}</p>
                                                </li>
                                            @endif
                                        @endforeach
                                        @if($g === 'cancelled')
                                            <li class="ml-5">
                                                <span class="absolute -left-[5px] w-2.5 h-2.5 rounded-full bg-red-500"></span>
                                                <p class="text-sm font-bold text-red-400">{{ $b->isDeclined() ? 'Declined' : 'Cancelled' }}</p>
                                                <p class="text-xs text-gray-500">{{ ($b->declined_at ?? $b->updated_at)->format('M d, Y · g:i A') }}</p>
                                            </li>
                                        @endif
                                    </ol>
                                </div>
                            </div>
                        </div>
                    </article>
                @endforeach

                <!-- Empty states -->
                @if($bookings->isEmpty())
                    <div class="text-center py-16 bg-[#141414] border border-dashed border-gray-800 rounded-2xl">
                        <p class="text-lg font-black">Nothing here yet</p>
                        <p class="text-gray-500 text-sm mt-1">When you book a car or a house, you'll be able to follow it here.</p>
                        <div class="flex justify-center gap-3 mt-6">
                            <a href="{{ route('cars.index') }}" class="bg-orange-500 hover:bg-orange-600 text-black font-bold py-2.5 px-6 rounded-xl transition">Browse Cars</a>
                            <a href="{{ route('houses.index') }}" class="bg-white/5 hover:bg-white/10 border border-gray-700 font-bold py-2.5 px-6 rounded-xl transition">Browse Houses</a>
                        </div>
                    </div>
                @else
                    <div x-show="filter !== 'all' && counts[filter] === 0" x-cloak class="text-center py-12 bg-[#141414] border border-dashed border-gray-800 rounded-2xl">
                        <p class="font-black">No bookings in this category</p>
                        <button @click="filter = 'all'" class="mt-3 text-sm font-bold text-orange-500 hover:text-orange-400">Show all bookings</button>
                    </div>
                @endif
            </div>
        </section>

        <!-- Available right now -->
        @if($suggestions->isNotEmpty() || $unavailable->isNotEmpty())
            <section id="available-now">
                <div class="flex items-end justify-between gap-4 mb-5">
                    <div>
                        <h2 class="text-2xl font-black">Available right now</h2>
                        <p class="text-gray-500 text-sm mt-1">Ready to rent today. Pick one and send a request in seconds.</p>
                    </div>
                    <div class="flex gap-4 text-sm font-bold shrink-0">
                        <a href="{{ route('cars.index') }}" class="text-orange-500 hover:text-orange-400">All cars →</a>
                        <a href="{{ route('houses.index') }}" class="text-orange-500 hover:text-orange-400">All houses →</a>
                    </div>
                </div>
                <div class="suggest-grid">
                    @foreach($suggestions as $s)
                        <a href="{{ route('rent', ['type' => $s->typeKey(), 'id' => $s->id]) }}" class="group bg-[#141414] border border-gray-800 hover:border-orange-500/50 rounded-2xl overflow-hidden transition">
                            <div class="relative h-40 overflow-hidden">
                                <img src="{{ $s->imageUrl() }}" alt="" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                                <span class="absolute top-3 left-3 text-[10px] font-black uppercase tracking-wider px-2 py-1 rounded-md bg-black/70">{{ $s->typeKey() === 'car' ? 'Car' : 'House' }}</span>
                                <span class="absolute top-3 right-3 text-[10px] font-black uppercase tracking-wider px-2 py-1 rounded-full bg-green-500 text-black">Available</span>
                            </div>
                            <div class="p-4">
                                <h3 class="font-black truncate">{{ $s->displayName() }}</h3>
                                <p class="text-xs text-gray-500 truncate">{{ $s->displaySubtitle() }}</p>
                                <div class="flex items-center justify-between mt-3">
                                    <p class="font-black text-orange-500">₱{{ number_format($s->priceValue(), 0) }}<span class="text-xs text-gray-500 font-normal"> / {{ $s->priceUnit() }}</span></p>
                                    <span class="text-xs font-bold px-3 py-1.5 rounded-lg bg-orange-500 text-black group-hover:bg-orange-400 transition">Rent</span>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>

                @if($unavailable->isNotEmpty())
                    <h3 class="text-xs font-black uppercase tracking-widest text-gray-500 mt-8 mb-3">Currently unavailable</h3>
                    <div class="suggest-grid">
                        @foreach($unavailable as $u)
                            <div class="bg-[#141414] border border-gray-800 rounded-2xl overflow-hidden opacity-80">
                                <div class="relative h-32 overflow-hidden">
                                    <img src="{{ $u->imageUrl() }}" alt="" class="w-full h-full object-cover grayscale">
                                    <span class="absolute top-3 left-3 text-[10px] font-black uppercase tracking-wider px-2 py-1 rounded-md bg-black/70">{{ $u->typeKey() === 'car' ? 'Car' : 'House' }}</span>
                                    <span class="absolute top-3 right-3 text-[10px] font-black uppercase tracking-wider px-2 py-1 rounded-full bg-red-500 text-white">{{ $u->availabilityLabel() }}</span>
                                </div>
                                <div class="p-4">
                                    <h3 class="font-black truncate">{{ $u->displayName() }}</h3>
                                    <p class="text-xs text-gray-500 truncate">{{ $u->displaySubtitle() }}</p>
                                    @php $free = $u->availableFrom(); @endphp
                                    <p class="text-xs font-bold text-amber-400 mt-3">{{ $free ? 'Available again from ' . $free->format('M d, Y') : 'Not available right now' }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </section>
        @endif

        <!-- Support -->
        <section class="support-box rounded-2xl bg-[#161616] border border-gray-800 p-6 sm:p-8 ">
            <div>
                <h3 class="text-xl font-black">Need help with a booking?</h3>
                <p class="text-gray-400 text-sm mt-1">Our team is happy to help with changes, questions or special requests. Mention your booking reference (RH-xxxxx).</p>
            </div>
            <div class="support-actions">
                <a href="mailto:{{ $support['email'] }}" class="bg-orange-500 hover:bg-orange-600 text-black font-bold py-3 px-6 rounded-xl transition text-center">{{ $support['email'] }}</a>
                @if($support['phone'])
                    <a href="tel:{{ preg_replace('/[^0-9+]/', '', $support['phone']) }}" class="bg-white/5 hover:bg-white/10 border border-gray-700 font-bold py-3 px-6 rounded-xl transition text-center">{{ $support['phone'] }}</a>
                @endif
            </div>
        </section>
    </main>
</body>
</html>
