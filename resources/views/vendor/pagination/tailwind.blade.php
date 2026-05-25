@if ($paginator->hasPages())
<nav style="display:flex;align-items:center;justify-content:between;gap:8px;" aria-label="Pagination">
    <div style="font-size:13px;color:#64748B;">
        Menampilkan <strong>{{ $paginator->firstItem() }}</strong>–<strong>{{ $paginator->lastItem() }}</strong>
        dari <strong>{{ $paginator->total() }}</strong> data
    </div>

    <div style="display:flex;gap:4px;margin-left:auto;">
        {{-- Previous --}}
        @if ($paginator->onFirstPage())
            <span style="padding:7px 12px;border-radius:8px;background:#F1F5F9;color:#CBD5E1;font-size:13px;cursor:not-allowed;">←</span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}"
               style="padding:7px 12px;border-radius:8px;background:#F1F5F9;color:#475569;font-size:13px;text-decoration:none;transition:all .15s;"
               onmouseover="this.style.background='#E2E8F0'"
               onmouseout="this.style.background='#F1F5F9'">←</a>
        @endif

        {{-- Page numbers --}}
        @foreach ($elements as $element)
            @if (is_string($element))
                <span style="padding:7px 10px;font-size:13px;color:#94A3B8;">{{ $element }}</span>
            @endif

            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <span style="padding:7px 12px;border-radius:8px;background:#3B82F6;color:white;font-size:13px;font-weight:700;">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}"
                           style="padding:7px 12px;border-radius:8px;background:#F1F5F9;color:#475569;font-size:13px;text-decoration:none;transition:all .15s;"
                           onmouseover="this.style.background='#E2E8F0'"
                           onmouseout="this.style.background='#F1F5F9'">{{ $page }}</a>
                    @endif
                @endforeach
            @endif
        @endforeach

        {{-- Next --}}
        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}"
               style="padding:7px 12px;border-radius:8px;background:#F1F5F9;color:#475569;font-size:13px;text-decoration:none;transition:all .15s;"
               onmouseover="this.style.background='#E2E8F0'"
               onmouseout="this.style.background='#F1F5F9'">→</a>
        @else
            <span style="padding:7px 12px;border-radius:8px;background:#F1F5F9;color:#CBD5E1;font-size:13px;cursor:not-allowed;">→</span>
        @endif
    </div>
</nav>
@endif
