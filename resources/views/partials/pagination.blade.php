{{-- Dark-theme pager: $items->links('partials.pagination') --}}
@if ($paginator->hasPages())
    <nav class="flex flex-col sm:flex-row items-center justify-between gap-3 mt-6 text-sm" aria-label="Pagination">
        <p class="text-gray-500">
            Showing <span class="font-bold text-gray-300">{{ $paginator->firstItem() }}</span>
            to <span class="font-bold text-gray-300">{{ $paginator->lastItem() }}</span>
            of <span class="font-bold text-gray-300">{{ $paginator->total() }}</span>
        </p>
        <div class="flex items-center gap-2">
            @if ($paginator->onFirstPage())
                <span class="px-4 py-2 rounded-lg border border-gray-800 text-gray-600 font-bold cursor-not-allowed">← Prev</span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" class="px-4 py-2 rounded-lg border border-gray-700 text-gray-300 hover:border-orange-500 hover:text-orange-500 font-bold transition">← Prev</a>
            @endif

            <span class="px-3 text-gray-400 font-bold">Page {{ $paginator->currentPage() }} of {{ $paginator->lastPage() }}</span>

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" class="px-4 py-2 rounded-lg border border-gray-700 text-gray-300 hover:border-orange-500 hover:text-orange-500 font-bold transition">Next →</a>
            @else
                <span class="px-4 py-2 rounded-lg border border-gray-800 text-gray-600 font-bold cursor-not-allowed">Next →</span>
            @endif
        </div>
    </nav>
@endif
