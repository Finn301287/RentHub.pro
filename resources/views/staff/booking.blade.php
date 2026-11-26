<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking #{{ $booking->id }} - RentHUB Staff</title>
    @include('partials.favicon')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#0a0a0a] text-white font-sans antialiased h-screen flex overflow-hidden">

    @include('staff._sidebar')

    @php
        $isPending = $booking->status === 'pending';
        $customer  = $booking->user;

        $stageKeys = array_keys(\App\Models\Booking::STAGES);
        $currentIndex = array_search($booking->service_stage, $stageKeys);
        $next = \App\Models\Booking::NEXT_STAGE[$booking->service_stage] ?? null;
        $locked = in_array($booking->service_stage, ['handed_over', 'completed']);
        $blocked = $next && $next[0] === 'ready' && !$booking->isChecklistComplete();
    @endphp

    <main class="flex-1 flex flex-col h-full overflow-y-auto">
        <header class="bg-[#111111] border-b border-gray-800 p-6 flex justify-between items-center sticky top-0 z-10">
            <div>
                <a href="{{ route('staff.dashboard') }}" class="text-gray-400 hover:text-white text-sm font-bold">← Back to Service Dashboard</a>
                <h2 class="text-xl font-bold mt-1">{{ $booking->reference() }} · {{ $booking->itemTitle() }}</h2>
            </div>
            @if($isPending)
                <span class="text-xs font-bold px-3 py-1 rounded-full bg-yellow-500/20 text-yellow-400 uppercase">Awaiting approval</span>
            @else
                <span class="text-xs font-bold px-3 py-1 rounded-full bg-orange-500/20 text-orange-500 uppercase">{{ \App\Models\Booking::STAGES[$booking->service_stage] ?? $booking->service_stage }}</span>
            @endif
        </header>

        <div class="p-8 space-y-6 max-w-6xl w-full mx-auto">
            @if(session('success'))
                <div class="bg-green-500/10 text-green-500 p-4 rounded-lg border border-green-500/20 font-bold text-sm">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="bg-red-500/10 text-red-500 p-4 rounded-lg border border-red-500/20 font-bold text-sm">{{ session('error') }}</div>
            @endif

            @if(!$isPending)
            <!-- Stage stepper -->
            <div class="bg-[#1a1a1a] border border-gray-800 rounded-2xl p-6">
                <div class="flex items-start">
                    @foreach(\App\Models\Booking::STAGES as $key => $label)
                        @php
                            $i = array_search($key, $stageKeys);
                            $done = $i < $currentIndex || $booking->service_stage === 'completed';
                            $current = $i === $currentIndex && $booking->service_stage !== 'completed';
                            $col = \App\Models\Booking::STAGE_COLUMN[$key];
                        @endphp
                        <div class="flex-1 flex flex-col items-center text-center relative">
                            @if(!$loop->first)
                                <div class="absolute top-4 right-1/2 w-full h-0.5 {{ $i <= $currentIndex ? 'bg-orange-500' : 'bg-gray-800' }}"></div>
                            @endif
                            <div class="relative z-10 w-8 h-8 rounded-full flex items-center justify-center text-xs font-black border-2
                                {{ $done ? 'bg-orange-500 border-orange-500 text-black' : ($current ? 'bg-[#1a1a1a] border-orange-500 text-orange-500' : 'bg-[#1a1a1a] border-gray-700 text-gray-600') }}">
                                {{ $done ? '✓' : $i + 1 }}
                            </div>
                            <p class="text-xs font-bold mt-2 {{ $done || $current ? 'text-white' : 'text-gray-600' }}">{{ $label }}</p>
                            <p class="text-[10px] text-gray-500">{{ $booking->$col ? $booking->$col->format('M d, g:i A') : '' }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                <!-- LEFT COLUMN -->
                <div class="lg:col-span-2 space-y-6">
                @if($isPending)
                    <!-- Request summary -->
                    <div class="bg-[#1a1a1a] border border-gray-800 rounded-2xl overflow-hidden">
                        <div class="relative h-48">
                            <img src="{{ $booking->itemImage() }}" alt="" class="w-full h-full object-cover">
                            <div class="absolute inset-0 bg-gradient-to-t from-[#1a1a1a] via-transparent to-transparent"></div>
                            <span class="absolute top-4 left-4 text-[10px] font-black uppercase tracking-wider px-3 py-1 rounded-md bg-black/70">{{ $booking->isCar() ? 'Car' : 'House' }}</span>
                        </div>
                        <div class="p-6">
                            <h3 class="text-xl font-black">{{ $booking->itemTitle() }}</h3>
                            <p class="text-gray-400 text-sm">{{ $booking->itemSubtitle() }}</p>

                            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mt-6">
                                <div><p class="text-[10px] uppercase tracking-widest text-gray-500 font-bold">Start</p><p class="font-bold mt-1">{{ $booking->start_date->format('M d, Y') }}</p></div>
                                <div><p class="text-[10px] uppercase tracking-widest text-gray-500 font-bold">End</p><p class="font-bold mt-1">{{ $booking->end_date->format('M d, Y') }}</p></div>
                                <div><p class="text-[10px] uppercase tracking-widest text-gray-500 font-bold">Duration</p><p class="font-bold mt-1">{{ $booking->durationLabel() }}</p></div>
                                <div><p class="text-[10px] uppercase tracking-widest text-gray-500 font-bold">Total</p><p class="font-black text-orange-500 mt-1">₱{{ number_format($booking->total_price, 2) }}</p></div>
                            </div>
                            <p class="text-xs text-gray-500 mt-5">Requested {{ $booking->created_at->format('M d, Y · g:i A') }} ({{ $booking->created_at->diffForHumans() }})</p>
                        </div>
                    </div>

                    @if($conflict)
                        <div class="bg-red-500/10 border border-red-500/30 rounded-2xl p-5">
                            <p class="font-black text-red-400">Dates overlap an approved booking</p>
                            <p class="text-sm text-gray-300 mt-1">
                                {{ $conflict->reference() }} already holds this {{ $booking->isCar() ? 'car' : 'house' }}
                                from {{ $conflict->start_date->format('M d, Y') }} to {{ $conflict->end_date->format('M d, Y') }}.
                                You cannot approve this request. Decline it and suggest other dates.
                            </p>
                        </div>
                    @else
                        <div class="bg-green-500/10 border border-green-500/20 rounded-2xl p-4 text-sm font-bold text-green-400">
                            ✓ No conflicting bookings. These dates are free.
                        </div>
                    @endif

                    <!-- Decision -->
                    <div class="bg-[#1a1a1a] border border-gray-800 rounded-2xl p-6">
                        <h3 class="text-lg font-bold">Your decision</h3>
                        <p class="text-gray-500 text-xs mb-5">Before approving, check the customer's contact details on the right and confirm you can reach them.</p>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <form method="POST" action="{{ route('staff.approve', $booking->id) }}" class="flex flex-col">
                                @csrf
                                <p class="text-sm text-gray-400 mb-4 flex-1">Approving starts the preparation checklist and blocks these dates for other customers.</p>
                                <button type="submit" {{ $conflict ? 'disabled' : '' }}
                                    class="w-full font-black py-3 rounded-xl transition {{ $conflict ? 'bg-gray-800 text-gray-500 cursor-not-allowed' : 'bg-green-500 hover:bg-green-600 text-black' }}">
                                    Approve &amp; start preparing
                                </button>
                            </form>

                            <form method="POST" action="{{ route('staff.decline', $booking->id) }}">
                                @csrf
                                <label for="decline_reason" class="block text-xs font-bold text-gray-400 mb-2 uppercase tracking-wide">Reason shown to the customer</label>
                                <textarea id="decline_reason" name="decline_reason" rows="3" maxlength="500" required
                                    class="w-full bg-[#2a2a2a] border border-gray-700 rounded-lg px-3 py-2 text-sm text-white focus:outline-none focus:border-red-500">{{ old('decline_reason') }}</textarea>
                                @error('decline_reason') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                                <div class="flex flex-wrap gap-2 mt-2">
                                    @foreach(['Dates are no longer available.', 'We could not reach you on your contact number.', 'We could not verify your details.'] as $quick)
                                        <button type="button" onclick="document.getElementById('decline_reason').value = this.dataset.text"
                                                data-text="{{ $quick }}"
                                                class="text-[11px] font-bold px-2.5 py-1 rounded-full bg-[#222] border border-gray-700 text-gray-400 hover:text-white hover:border-gray-500 transition">{{ \Illuminate\Support\Str::limit($quick, 34) }}</button>
                                    @endforeach
                                </div>
                                <button type="submit" onclick="return confirm('Decline this request? The customer will be notified with your reason.')"
                                    class="mt-4 w-full font-black py-3 rounded-xl bg-red-500/10 hover:bg-red-500/20 text-red-400 border border-red-500/30 transition">Decline request</button>
                            </form>
                        </div>
                    </div>
                @else
                    <!-- Checklist -->
                    <div class="bg-[#1a1a1a] border border-gray-800 rounded-2xl p-6">
                        <div class="flex justify-between items-center mb-2">
                            <div>
                                <h3 class="text-lg font-bold">Preparation Checklist</h3>
                                <p class="text-gray-500 text-xs">Everything must be done before the booking can be marked ready.</p>
                            </div>
                            <span class="text-sm font-bold text-orange-500">{{ $booking->checklistDone() }}/{{ $booking->checklistTotal() }}</span>
                        </div>
                        <div class="h-2 bg-gray-800 rounded-full overflow-hidden mb-5">
                            <div class="h-full bg-orange-500 transition-all" style="width: {{ $booking->progressPercent() }}%"></div>
                        </div>

                        <div class="space-y-2">
                            @foreach($booking->checklistItems() as $key => $label)
                                @php $checked = $booking->isChecked($key); @endphp
                                <form method="POST" action="{{ route('staff.booking.checklist', [$booking->id, $key]) }}">
                                    @csrf
                                    <button type="submit" {{ $locked ? 'disabled' : '' }}
                                        class="w-full flex items-center gap-3 p-3 rounded-xl border text-left transition
                                        {{ $checked ? 'bg-green-500/10 border-green-500/30' : 'bg-[#222] border-gray-800 hover:border-gray-600' }}
                                        {{ $locked ? 'opacity-60 cursor-not-allowed' : '' }}">
                                        <span class="w-6 h-6 rounded-md border-2 flex items-center justify-center shrink-0 text-xs font-black
                                            {{ $checked ? 'bg-green-500 border-green-500 text-black' : 'border-gray-600' }}">{{ $checked ? '✓' : '' }}</span>
                                        <span class="flex-1 text-sm {{ $checked ? 'text-gray-400 line-through' : 'text-white font-medium' }}">{{ $label }}</span>
                                        @if($checked)
                                            <span class="text-[10px] text-gray-500">{{ \Carbon\Carbon::parse($booking->checklist[$key])->format('M d, g:i A') }}</span>
                                        @endif
                                    </button>
                                </form>
                            @endforeach
                        </div>

                        <!-- Advance -->
                        @if($next)
                            <form method="POST" action="{{ route('staff.booking.advance', $booking->id) }}" class="mt-6">
                                @csrf
                                <button type="submit" {{ $blocked ? 'disabled' : '' }}
                                    class="w-full font-bold text-lg py-4 rounded-xl transition
                                    {{ $blocked ? 'bg-gray-800 text-gray-500 cursor-not-allowed' : 'bg-orange-500 hover:bg-orange-600 text-black shadow-[0_0_15px_rgba(249,115,22,0.3)]' }}">
                                    {{ $next[1] }}
                                </button>
                                @if($blocked)
                                    <p class="text-xs text-gray-500 text-center mt-2">Finish the checklist to unlock this step.</p>
                                @endif
                            </form>
                        @else
                            <div class="mt-6 text-center text-green-500 font-bold bg-green-500/10 border border-green-500/20 rounded-xl py-4">This booking is completed.</div>
                        @endif
                    </div>
                @endif
                </div>

                <!-- RIGHT COLUMN -->
                <div class="space-y-6">
                    <!-- Customer -->
                    <div class="bg-[#1a1a1a] border border-gray-800 rounded-2xl p-6">
                        <div class="flex items-center gap-3 mb-5">
                            <span class="w-12 h-12 rounded-full bg-orange-500 text-black font-black flex items-center justify-center shrink-0">{{ $customer->initials() }}</span>
                            <div class="min-w-0">
                                <h3 class="font-bold truncate">{{ $customer->name }}</h3>
                                <p class="text-xs text-gray-500">Customer since {{ $customer->created_at->format('M Y') }}</p>
                            </div>
                        </div>

                        <dl class="space-y-4 text-sm">
                            <div>
                                <dt class="text-[10px] uppercase tracking-widest text-gray-500 font-bold">Contact number</dt>
                                <dd class="mt-1">
                                    @if($customer->phone)
                                        <div class="flex items-center justify-between gap-2">
                                            <span class="font-bold">{{ $customer->phone }}</span>
                                            <a href="{{ $customer->phoneLink() }}" class="text-xs font-black bg-green-500 hover:bg-green-400 text-black px-3 py-1.5 rounded-lg transition">Call</a>
                                        </div>
                                    @else
                                        <span class="text-red-400 font-bold">Not provided. Ask the customer to update their profile.</span>
                                    @endif
                                </dd>
                            </div>
                            <div>
                                <dt class="text-[10px] uppercase tracking-widest text-gray-500 font-bold">Email</dt>
                                <dd class="mt-1"><a href="mailto:{{ $customer->email }}" class="text-orange-400 hover:text-orange-300 font-bold break-all">{{ $customer->email }}</a></dd>
                            </div>
                            <div>
                                <dt class="text-[10px] uppercase tracking-widest text-gray-500 font-bold">Address</dt>
                                <dd class="mt-1 text-gray-200">{{ $customer->address ?: 'Not provided' }}</dd>
                            </div>
                            <div>
                                <dt class="text-[10px] uppercase tracking-widest text-gray-500 font-bold">Emergency contact</dt>
                                <dd class="mt-1">
                                    @if($customer->emergency_contact_name || $customer->emergency_contact_phone)
                                        <p class="text-gray-200">{{ $customer->emergency_contact_name ?: 'Name not given' }}</p>
                                        @if($customer->emergency_contact_phone)
                                            <a href="tel:{{ \App\Models\User::cleanPhone($customer->emergency_contact_phone) }}" class="text-orange-400 hover:text-orange-300 font-bold">{{ $customer->emergency_contact_phone }}</a>
                                        @endif
                                    @else
                                        <span class="text-gray-500">Not provided</span>
                                    @endif
                                </dd>
                            </div>
                        </dl>

                        <div class="grid grid-cols-2 gap-3 mt-5 pt-5 border-t border-gray-800 text-center">
                            <div class="bg-[#222] rounded-xl py-3"><p class="text-2xl font-black">{{ $customerStats['total'] }}</p><p class="text-[10px] uppercase tracking-widest text-gray-500 font-bold">Bookings</p></div>
                            <div class="bg-[#222] rounded-xl py-3"><p class="text-2xl font-black text-green-400">{{ $customerStats['completed'] }}</p><p class="text-[10px] uppercase tracking-widest text-gray-500 font-bold">Completed</p></div>
                        </div>
                    </div>

                    @if(!$isPending)
                        <div class="bg-[#1a1a1a] border border-gray-800 rounded-2xl p-6 text-sm space-y-2">
                            <h3 class="font-bold mb-3 text-base">Booking Details</h3>
                            <div class="flex justify-between"><span class="text-gray-400">Item</span><span class="font-bold text-right">{{ $booking->itemTitle() }}</span></div>
                            <div class="flex justify-between"><span class="text-gray-400">Type</span><span>{{ $booking->isCar() ? 'Car' : 'House' }}</span></div>
                            <div class="flex justify-between"><span class="text-gray-400">Start</span><span>{{ $booking->start_date->format('M d, Y') }}</span></div>
                            <div class="flex justify-between"><span class="text-gray-400">End</span><span>{{ $booking->end_date->format('M d, Y') }}</span></div>
                            <div class="flex justify-between"><span class="text-gray-400">Total</span><span class="text-orange-500 font-bold">₱{{ number_format($booking->total_price, 2) }}</span></div>
                            @if($booking->handler)
                                <div class="flex justify-between"><span class="text-gray-400">Handled by</span><span>{{ $booking->handler->name }}</span></div>
                            @endif
                            @if($u = $booking->urgencyLabel())
                                <p class="mt-3 text-xs font-bold text-red-500 bg-red-500/10 border border-red-500/20 rounded-lg px-3 py-2 text-center uppercase">{{ $u }}: finish preparing</p>
                            @endif
                        </div>

                        <div class="bg-[#1a1a1a] border border-gray-800 rounded-2xl p-6">
                            <h3 class="font-bold mb-3">Staff Notes</h3>
                            <form method="POST" action="{{ route('staff.booking.notes', $booking->id) }}">
                                @csrf
                                <textarea name="staff_notes" rows="4" maxlength="1000" placeholder="Existing scratches, special requests, deposit details..."
                                    class="w-full bg-[#2a2a2a] border border-gray-700 rounded-lg px-3 py-2 text-sm text-white focus:outline-none focus:border-orange-500">{{ old('staff_notes', $booking->staff_notes) }}</textarea>
                                <button type="submit" class="mt-3 w-full bg-white hover:bg-gray-200 text-black font-bold py-2 rounded-lg text-sm transition">Save Notes</button>
                            </form>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </main>
</body>
</html>
