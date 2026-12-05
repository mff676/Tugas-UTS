@if ($paginator->hasPages())
    <nav class="flex items-center justify-between px-6 py-4 border-t border-slate-700/60 text-sm">
        <p class="text-slate-400">
            Menampilkan {{ $paginator->firstItem() }}–{{ $paginator->lastItem() }} dari {{ $paginator->total() }} data
        </p>
        <div class="flex gap-2">
            @if ($paginator->onFirstPage())
                <span class="px-3 py-1.5 rounded-lg bg-slate-900 text-slate-600">‹ Sebelumnya</span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" class="px-3 py-1.5 rounded-lg bg-slate-700 hover:bg-slate-600">‹ Sebelumnya</a>
            @endif

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" class="px-3 py-1.5 rounded-lg bg-slate-700 hover:bg-slate-600">Berikutnya ›</a>
            @else
                <span class="px-3 py-1.5 rounded-lg bg-slate-900 text-slate-600">Berikutnya ›</span>
            @endif
        </div>
    </nav>
@endif
