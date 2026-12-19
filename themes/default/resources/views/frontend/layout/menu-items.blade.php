@foreach ($items as $i => $item)
    @php $subId = 'ud-sub-' . $prefix . '-' . $i; @endphp
    <li class="ud-nav__item">
        <a class="ud-nav__link {{ $item['active'] ? 'is-active' : '' }}" href="{{ $item['href'] }}"
            @if ($item['active'] && empty($item['children'])) aria-current="page" @endif>
            {{ $item['title'] }}
            @if (!empty($item['children']))
                <svg class="ud-nav__caret" viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    @if ($depth == 0)<path d="m2.5 4.5 3.5 3.5 3.5-3.5"/>@else<path d="m4.5 2.5 3.5 3.5-3.5 3.5"/>@endif
                </svg>
            @endif
        </a>
        @if (!empty($item['children']))
            <button type="button" class="ud-nav__toggle" aria-expanded="false" aria-controls="{{ $subId }}"
                aria-label="{{ front_translate('Show') }} {{ $item['title'] }}">
                <svg width="12" height="12" viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="m2.5 4.5 3.5 3.5 3.5-3.5"/></svg>
            </button>
            <ul class="ud-nav__sub" id="{{ $subId }}">
                @include('theme/default::frontend.layout.menu-items', [
                    'items' => $item['children'],
                    'depth' => $depth + 1,
                    'prefix' => $prefix . '-' . $i,
                ])
            </ul>
        @endif
    </li>
@endforeach
