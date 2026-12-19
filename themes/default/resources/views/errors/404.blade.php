@php
    $generalSettings = getGeneralSettingsDetails();
    $active_theme = getActiveTheme();
    $header = getThemeOption('header', $active_theme->id);
    $contact = getThemeOption('contact', $active_theme->id);

    $page_404 = getThemeOption('page_404', $active_theme->id);
    $title = front_translate("We couldn't find that page");
    $subtitle = front_translate('The guide may have moved to a new address after the admission season was updated. Search for the university instead.');
    $before_button = front_translate('Go to the home page');

    if (isset($page_404['custom_404_page_c']) && $page_404['custom_404_page_c'] == 1) {
        $title = $page_404['page_404_subtitle_s'] ?: $title;
        $subtitle = $page_404['page_404_button_before_text_s'] ?: $subtitle;
        $before_button = $page_404['page_404_button_text_s'] ?: $before_button;
    }

    $mood = session()->has('frontend-mood') ? session()->get('frontend-mood') : 'light';
    $rtl = getActiveFrontLangRTL();
@endphp
<!DOCTYPE html>
<html lang="en" @if ($rtl) dir="rtl" @endif>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="_token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex">
    <title>404 | {{ $generalSettings['system_name'] ?? '' }}</title>
    <link rel="shortcut icon" type="image/png" href="{{ $generalSettings['favicon'] ?? '' }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Anybody:wdth,wght@50..150,500..900&family=Public+Sans:ital,wght@0,400..700;1,400&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('themes/default/public/assets/css/ud.css') }}?v=1.0.0">
</head>

<body class="@if ($mood == 'dark') dark @endif @if ($rtl) rtl-mode @endif">
    @includeIf('theme/default::frontend.includes.nav-search')

    @includeIf('theme/default::frontend.layout.header', [
        'header' => $header,
        'logo_details' => $generalSettings,
        'contact' => $contact,
        'mood' => $mood,
    ])

    <main class="ud-404" id="section_404">
        <div class="ud-wrap">
            <p class="ud-404__code" aria-hidden="true">4<span>0</span>4</p>
            <h1>{{ front_translate($title) }}</h1>
            <p>{{ front_translate($subtitle) }}</p>
            <form data-ud-search="{{ route('theme.default.blogBySearch', 'searchText') }}" role="search">
                <label for="ud-404-search" class="ud-visually-hidden">{{ front_translate('Search guides') }}</label>
                <div class="ud-searchfield">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
                    <input type="search" id="ud-404-search" placeholder="{{ front_translate('Search a university') }}">
                    <button type="submit" class="ud-btn ud-btn--ink">{{ front_translate('Search') }}</button>
                </div>
            </form>
            <a class="ud-btn ud-btn--ghost" href="{{ route('theme.default.home') }}">{{ front_translate($before_button) }}</a>
        </div>
    </main>

    <script src="{{ asset('themes/default/public/assets/js/jquery.min.js') }}"></script>
    <script src="{{ asset('themes/default/public/assets/js/ud.js') }}?v=1.0.0"></script>
    <script>
        $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': $('meta[name="_token"]').attr('content') } });
        $('.darklooks-mode-changer').on('click', function(e) {
            e.preventDefault();
            $.post('{{ route('theme.default.mood.change') }}', {}, function() {
                window.location.reload();
            });
        });
    </script>
</body>

</html>
