@php
    $trackerLabels = ['confirmed' => 'Confirmed', 'preparing' => 'Preparing', 'ready' => 'Ready', 'handed_over' => 'Handed Over', 'completed' => 'Completed'];
    $trackerKeys = array_keys($trackerLabels);
    $cur = array_search($b->service_stage, $trackerKeys);
    if ($cur === false) $cur = 0;
    $allDone = $b->service_stage === 'completed';
@endphp
<div class="flex items-start">
    @foreach($trackerLabels as $key => $label)
        @php
            $i = $loop->index;
            $done = $allDone || $i < $cur;
            $current = !$allDone && $i === $cur;
        @endphp
        <div class="flex-1 relative flex flex-col items-center text-center">
            @if(!$loop->first)
                <div class="absolute top-3.5 right-1/2 w-full h-0.5 {{ ($i <= $cur || $allDone) ? 'bg-orange-500' : 'bg-gray-800' }}"></div>
            @endif
            <div class="relative z-10 w-7 h-7 rounded-full flex items-center justify-center text-[11px] font-black border-2
                {{ $done ? 'bg-orange-500 border-orange-500 text-black' : ($current ? 'bg-[#141414] border-orange-500 text-orange-500' : 'bg-[#141414] border-gray-700 text-gray-600') }}">
                @if($current)
                    <span class="absolute inline-flex h-full w-full rounded-full bg-orange-500/40 animate-ping"></span>
                @endif
                <span class="relative">{{ $done ? '✓' : $i + 1 }}</span>
            </div>
            <p class="text-[10px] sm:text-[11px] font-bold mt-2 leading-tight {{ $done || $current ? 'text-white' : 'text-gray-600' }}">{{ $label }}</p>
        </div>
    @endforeach
</div>
