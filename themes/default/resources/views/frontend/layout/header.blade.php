@php
    // Logos from General Settings (same keys as before)
    $header_logo = $logo_details['white_background_logo'] ?? null;
    $dark_header_logo = $logo_details['black_background_logo'] ?? null;
    $text_logo = $logo_details['system_name'] ?? null;

    $contact_header = isset($contact['contact_header_menu']) && $contact['contact_header_menu'] == 1;
    $contact_text = isset($contact['contact_header_text']) && $contact['contact_header_text'] != ''
        ? front_translate($contact['contact_header_text'])
        : front_translate('Contact');
    $show_search = !isset($header['header_search_icon']) || $header['header_search_icon'] == 1;

    $mood = $mood ?? (session()->has('frontend-mood') ? session()->get('frontend-mood') : 'light');

    // Admin-managed "Header Menu": flat list with levels -> nested tree
    $menu_position = getMenuPositionId(config('default.menu_position')[0]);
    $flat_menu = getMenuStructure($menu_position);
    $currentUrl = URL::current();

    $ud_menu = [];
    $stack = [];
    foreach ($flat_menu ?? [] as $item) {
        $href = $item->menu_type_id == null ? $item->url : url($item->url);
        $node = [
            'title' => $item->title,
            'href' => $href,
            'active' => url($item->url) == $currentUrl,
            'children' => [],
        ];
        $level = max(1, (int) $item->level);
        while (count($stack) >= $level) {
            array_pop($stack);
        }
        if (empty($stack)) {
            $ud_menu[] = $node;
            $stack[] = &$ud_menu[count($ud_menu) - 1];
        } else {
            $parent = &$stack[count($stack) - 1];
            $parent['children'][] = $node;
            $stack[] = &$parent['children'][count($parent['children']) - 1];
            unset($parent);
        }
    }
    unset($stack);

    // mark parents active when a child matches the current URL
    $udMarkActive = function (&$nodes) use (&$udMarkActive) {
        $any = false;
        foreach ($nodes as &$n) {
            if (!empty($n['children']) && $udMarkActive($n['children'])) {
                $n['active'] = true;
            }
            $any = $any || $n['active'];
        }
        return $any;
    };
    $udMarkActive($ud_menu);
@endphp

<header class="ud-header">
    <div class="ud-wrap ud-header__bar">
        <a class="ud-logo" href="{{ route('theme.default.home') }}" aria-label="{{ $text_logo ?? front_translate('Home') }}">
            @if ($header_logo)
                <img src="{{ $header_logo }}" alt="{{ $text_logo }}" class="ud-logo--light" width="180" height="44">
            @endif
            @if ($dark_header_logo)
                <img src="{{ $dark_header_logo }}" alt="{{ $text_logo }}" class="ud-logo--dark" width="180" height="44">
            @elseif ($header_logo)
                <img src="{{ $header_logo }}" alt="{{ $text_logo }}" class="ud-logo--dark" width="180" height="44">
            @endif
            @if (!$header_logo && !$dark_header_logo && $text_logo)
                <span class="ud-logo__text">{{ $text_logo }}</span>
            @endif
        </a>

        <nav class="ud-nav" id="ud-nav" aria-label="{{ front_translate('Main menu') }}">
            <ul class="ud-nav__list">
                @include('theme/default::frontend.layout.menu-items', ['items' => $ud_menu, 'depth' => 0, 'prefix' => 'm'])
                @if ($contact_header)
                    <li class="ud-nav__item">
                        <a class="ud-nav__link {{ url('/contact') == $currentUrl ? 'is-active' : '' }}"
                            href="{{ url('/contact') }}">{{ $contact_text }}</a>
                    </li>
                @endif
            </ul>
        </nav>

        <div class="ud-header__tools">
            @if ($show_search)
                <button type="button" class="ud-iconbtn" data-ud-search-open aria-label="{{ front_translate('Search guides') }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
                </button>
            @endif
            <button type="button" class="ud-iconbtn ud-darktoggle darklooks-mode-changer"
                aria-label="{{ $mood == 'dark' ? front_translate('Switch to light mode') : front_translate('Switch to dark mode') }}">
                <svg class="ud-moon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8z"/></svg>
                <svg class="ud-sun" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/></svg>
            </button>
            <button type="button" class="ud-iconbtn ud-burger" aria-controls="ud-nav" aria-expanded="false"
                aria-label="{{ front_translate('Open menu') }}"
                data-open-label="{{ front_translate('Open menu') }}" data-close-label="{{ front_translate('Close menu') }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h10"/></svg>
            </button>
        </div>
    </div>
</header>
