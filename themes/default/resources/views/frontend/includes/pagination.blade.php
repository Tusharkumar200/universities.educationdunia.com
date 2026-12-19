{{-- Numbered pagination: $paginator, $route (base URL), $alignment (start|center|end), $type (number|link) --}}
@php
    $last_page = $paginator->lastPage();
    $current_page = max(1, (int) (request()->input('page') ?: 1));
    $pg = function ($n) use ($route) {
        return $route . '?page=' . $n;
    };
    $window = [];
    if (($type ?? 'number') == 'number') {
        for ($n = max(1, $current_page - 2); $n <= min($last_page, $current_page + 2); $n++) {
            $window[] = $n;
        }
    }
@endphp
@if ($last_page > 1)
    <nav class="ud-pager ud-pager--{{ $alignment ?? 'center' }} post-pagination" aria-label="{{ front_translate('Pages') }}">
        @if ($current_page > 1)
            <a href="{{ $pg($current_page - 1) }}" rel="prev" aria-label="{{ front_translate('Previous page') }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true"><path d="m15 18-6-6 6-6"/></svg></a>
        @else
            <span class="is-disabled" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><path d="m15 18-6-6 6-6"/></svg></span>
        @endif

        @if (count($window))
            @if ($window[0] > 1)
                <a href="{{ $pg(1) }}">1</a>
                @if ($window[0] > 2)<span class="is-gap" aria-hidden="true">…</span>@endif
            @endif
            @foreach ($window as $n)
                @if ($n == $current_page)
                    <span class="is-current" aria-current="page">{{ $n }}</span>
                @else
                    <a href="{{ $pg($n) }}">{{ $n }}</a>
                @endif
            @endforeach
            @if (end($window) < $last_page)
                @if (end($window) < $last_page - 1)<span class="is-gap" aria-hidden="true">…</span>@endif
                <a href="{{ $pg($last_page) }}">{{ $last_page }}</a>
            @endif
        @endif

        @if ($current_page < $last_page)
            <a href="{{ $pg($current_page + 1) }}" rel="next" aria-label="{{ front_translate('Next page') }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true"><path d="m9 18 6-6-6-6"/></svg></a>
        @else
            <span class="is-disabled" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><path d="m9 18 6-6-6-6"/></svg></span>
        @endif
    </nav>
@endif
