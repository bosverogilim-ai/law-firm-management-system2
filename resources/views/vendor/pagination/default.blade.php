@if ($paginator->hasPages())
    <nav class="vc-pagination" style="display:flex;gap:6px;flex-wrap:wrap;justify-content:center;margin:24px 0;list-style:none;padding:0">
        @php
            $base = 'display:inline-block;padding:8px 13px;border:1px solid #e1e4ec;border-radius:6px;font-size:13px;color:#33384a;background:#fff;text-decoration:none;';
            $active = 'display:inline-block;padding:8px 13px;border:1px solid #111111;border-radius:6px;font-size:13px;color:#fff;background:#111111;';
            $disabled = $base.'opacity:.45;cursor:not-allowed;';
        @endphp

        @if ($paginator->onFirstPage())
            <span style="{{ $disabled }}">&laquo;</span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" style="{{ $base }}">&laquo;</a>
        @endif

        @foreach ($elements as $element)
            @if (is_string($element))
                <span style="{{ $disabled }}">{{ $element }}</span>
            @endif
            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <span style="{{ $active }}">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}" style="{{ $base }}">{{ $page }}</a>
                    @endif
                @endforeach
            @endif
        @endforeach

        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" style="{{ $base }}">&raquo;</a>
        @else
            <span style="{{ $disabled }}">&raquo;</span>
        @endif
    </nav>
@endif
