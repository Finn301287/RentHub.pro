<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book {{ $item->displayName() }} - {{ \App\Models\Setting::get('site_name', 'RentHUB') }}</title>
    @include('partials.favicon')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .bk-grid{display:grid;grid-template-columns:1fr;gap:1.5rem}
        .bk-dates{display:grid;grid-template-columns:1fr;gap:1rem}
        @media(min-width:640px){.bk-dates{grid-template-columns:1fr 1fr}}
        @media(min-width:900px){.bk-grid{grid-template-columns:5fr 6fr;align-items:start}}
    </style>
</head>
<body class="bg-[#0a0a0a] text-white font-sans antialiased min-h-screen">

@include('partials.public-nav', ['active' => $type])

@php
    $rented = $item->isRented();
    $from   = $rented ? $item->availableFrom() : null;
    $unit   = $item->priceUnit();
@endphp

<main class="max-w-6xl mx-auto px-4 sm:px-6 py-10">
    <a href="{{ route($type === 'car' ? 'cars.index' : 'houses.index') }}" class="text-gray-400 hover:text-white text-sm font-bold inline-flex items-center gap-1 mb-6">← Back to {{ $type === 'car' ? 'cars' : 'houses' }}</a>

    <div class="bk-grid">
        <!-- Item summary -->
        <section class="bg-[#141414] border border-gray-800 rounded-3xl overflow-hidden">
            <div class="relative h-64">
                <img src="{{ $item->imageUrl() }}" alt="" class="w-full h-full object-cover {{ $rented ? 'grayscale opacity-80' : '' }}">
                <span class="absolute top-4 left-4 text-[10px] font-black uppercase tracking-wider px-3 py-1 rounded-md bg-black/70">{{ $type === 'car' ? 'Car' : 'House' }}</span>
                <span class="absolute top-4 right-4 text-[11px] font-black uppercase tracking-wider px-3 py-1 rounded-full {{ $rented ? 'bg-red-500 text-white' : 'bg-green-500 text-black' }}">{{ $item->availabilityLabel() }}</span>
            </div>
            <div class="p-6">
                <h1 class="text-3xl font-black">{{ $item->displayName() }}</h1>
                <p class="text-gray-400 mt-1">{{ $item->displaySubtitle() }}</p>
                <p class="text-orange-500 font-black text-2xl mt-4">₱{{ number_format($item->priceValue(), 2) }} <span class="text-sm text-gray-500 font-normal">/ {{ $unit }}</span></p>

                @if($rented)
                    <div class="mt-5 bg-amber-500/10 border border-amber-500/30 rounded-xl p-4 text-sm text-amber-200">
                        <span class="font-black text-amber-400">{{ $item->isManuallyUnavailable() ? 'Currently unavailable.' : ($item->isReserved() ? 'Already reserved.' : 'Currently rented.') }}</span>
                        {{ $item->isManuallyUnavailable() ? 'Please check back later.' : ($from ? 'You can reserve it starting ' . $from->format('M d, Y') . '.' : 'Please check back later.') }}
                    </div>
                @endif

                @if($bookedRanges->isNotEmpty())
                    <div class="mt-5">
                        <p class="text-[11px] text-gray-500 font-black uppercase tracking-widest mb-2">Already booked dates</p>
                        <div class="flex flex-wrap gap-2">
                            @foreach($bookedRanges as $r)
                                <span class="text-xs px-3 py-1.5 rounded-lg bg-red-500/10 text-red-300 border border-red-500/20">{{ \Carbon\Carbon::parse($r['start'])->format('M d, Y') }} – {{ \Carbon\Carbon::parse($r['end'])->format('M d, Y') }}</span>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        </section>

        <!-- Booking form -->
        <section class="bg-[#141414] border border-gray-800 rounded-3xl p-6 sm:p-8">
            <h2 class="text-2xl font-black">Choose your dates</h2>
            <p class="text-gray-400 text-sm mt-1 mb-6">A manager will review your request and confirm it. You can follow every step from your dashboard.</p>

            @if($errors->any())
                <div class="mb-6 bg-red-500/10 border border-red-500/30 text-red-300 rounded-xl p-4 text-sm font-bold">
                    @foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('book.store', ['type' => $type, 'id' => $item->id]) }}" id="bookingForm">
                @csrf
                <div class="bk-dates mb-6">
                    <div>
                        <label class="block text-xs font-bold text-gray-400 mb-2 uppercase tracking-wide">{{ $type === 'car' ? 'Pick-up date' : 'Move-in date' }}</label>
                        <input type="date" name="start_date" id="startDate" value="{{ old('start_date') }}" min="{{ now()->toDateString() }}" required
                               class="w-full bg-[#222] border border-gray-700 rounded-xl px-4 py-3 text-white focus:outline-none focus:border-orange-500">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-400 mb-2 uppercase tracking-wide">{{ $type === 'car' ? 'Return date' : 'Move-out date' }}</label>
                        <input type="date" name="end_date" id="endDate" value="{{ old('end_date') }}" min="{{ now()->addDay()->toDateString() }}" required
                               class="w-full bg-[#222] border border-gray-700 rounded-xl px-4 py-3 text-white focus:outline-none focus:border-orange-500">
                    </div>
                </div>

                <!-- Live estimate -->
                <div class="bg-[#0f0f0f] border border-gray-800 rounded-2xl p-5 mb-6">
                    <div class="flex justify-between text-sm"><span class="text-gray-400">Duration</span><span id="estDuration" class="font-bold">—</span></div>
                    <div class="flex justify-between text-sm mt-2"><span class="text-gray-400">Rate</span><span class="font-bold">₱{{ number_format($item->priceValue(), 2) }} / {{ $unit }}</span></div>
                    <div class="flex justify-between items-end mt-4 pt-4 border-t border-gray-800"><span class="text-gray-400 text-sm">Estimated total</span><span id="estTotal" class="text-3xl font-black text-orange-500">₱0.00</span></div>
                </div>

                <p id="conflictMsg" class="hidden mb-4 text-sm font-bold text-red-400 bg-red-500/10 border border-red-500/20 rounded-xl px-4 py-3">These dates overlap with an existing booking. Please choose other dates.</p>

                <button type="submit" id="submitBtn" class="w-full bg-orange-500 hover:bg-orange-400 text-black font-black text-lg py-4 rounded-xl transition shadow-[0_0_25px_rgba(249,115,22,0.3)] disabled:opacity-40 disabled:cursor-not-allowed">
                    Send Booking Request
                </button>
                <p class="text-center text-xs text-gray-500 mt-3">No payment is taken now. You can cancel while the request is pending.</p>
            </form>
        </section>
    </div>
</main>

<script>
    (function () {
        var isCar  = @js($type === 'car');
        var price  = @js($item->priceValue());
        var booked = @js($bookedRanges);

        var start = document.getElementById('startDate');
        var end   = document.getElementById('endDate');
        var dur   = document.getElementById('estDuration');
        var total = document.getElementById('estTotal');
        var warn  = document.getElementById('conflictMsg');
        var btn   = document.getElementById('submitBtn');

        function peso(n) { return '₱' + n.toLocaleString('en-PH', {minimumFractionDigits: 2, maximumFractionDigits: 2}); }
        function toDate(v) { var p = v.split('-'); return new Date(+p[0], +p[1] - 1, +p[2]); }

        function update() {
            if (start.value) {
                var min = toDate(start.value); min.setDate(min.getDate() + 1);
                end.min = min.getFullYear() + '-' + String(min.getMonth() + 1).padStart(2, '0') + '-' + String(min.getDate()).padStart(2, '0');
            }

            if (!start.value || !end.value || toDate(end.value) <= toDate(start.value)) {
                dur.textContent = '—'; total.textContent = peso(0); warn.classList.add('hidden'); btn.disabled = false; return;
            }

            var s = toDate(start.value), e = toDate(end.value), units, label;
            if (isCar) {
                units = Math.round((e - s) / 86400000) + 1;
                label = units + (units === 1 ? ' day' : ' days');
            } else {
                units = (e.getFullYear() - s.getFullYear()) * 12 + (e.getMonth() - s.getMonth());
                if (e.getDate() > s.getDate()) units += 1;
                units = Math.max(1, units);
                label = units + (units === 1 ? ' month' : ' months');
            }
            dur.textContent = label;
            total.textContent = peso(units * price);

            var clash = booked.some(function (r) { return s <= toDate(r.end) && e >= toDate(r.start); });
            warn.classList.toggle('hidden', !clash);
            btn.disabled = clash;
        }

        start.addEventListener('change', update);
        end.addEventListener('change', update);
        update();
    })();
</script>
</body>
</html>
