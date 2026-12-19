@php
    // Theme Options and Settings (same sources as the previous theme — backend unchanged)
    $generalSettings = getGeneralSettingsDetails();
    $active_theme = getActiveTheme();
    $back_to_top = getThemeOption('back_to_top', $active_theme->id);
    $preloader = getThemeOption('preloader', $active_theme->id);
    $header = getThemeOption('header', $active_theme->id);
    $subscribe = getThemeOption('subscribe', $active_theme->id);
    $footer = getThemeOption('footer', $active_theme->id);
    $contact = getThemeOption('contact', $active_theme->id);
    $custom_scripts = getThemeOption('custom_scripts', $active_theme->id);

    $mood = 'light';
    if (session()->has('frontend-mood')) {
        $mood = session()->get('frontend-mood');
    }
    $rtl = getActiveFrontLangRTL();
    $ud_asset_v = '1.0.0';
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', getFrontLocale() ?? 'en') }}" @if ($rtl) dir="rtl" @endif>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="_token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="{{ $mood == 'dark' ? '#0d1231' : '#172463' }}">

    <!-- Document SEO and Title -->
    @yield('seo')
    <link rel="canonical" href="{{ url()->current() }}">

    <!-- Favicon -->
    <link rel="shortcut icon" type="image/png"
        href="{{ isset($generalSettings['favicon']) ? $generalSettings['favicon'] : '' }}">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Anybody:wdth,wght@50..150,500..900&family=Public+Sans:ital,wght@0,400..700;1,400&display=swap"
        rel="stylesheet">

    <!-- Core CSS -->
    <link rel="stylesheet" href="{{ asset('themes/default/public/assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('themes/default/public/assets/css/ud.css') }}?v={{ $ud_asset_v }}">

    @yield('custom-css')

    <!-- Custom Scripts Header (managed from admin > Theme Options) -->
    {!! isset($custom_scripts['header_custom_js_code']) ? $custom_scripts['header_custom_js_code'] : '' !!}
    <!-- Custom Scripts Header End -->
</head>

<body class="@if ($mood == 'dark') dark @endif @if ($rtl) rtl-mode @endif">
    <a class="ud-skip" href="#ud-content">{{ front_translate('Skip to content') }}</a>

    @includeIf('theme/default::frontend.includes.preloader', ['preloader' => $preloader])

    @includeIf('theme/default::frontend.includes.nav-search')

    @includeIf('theme/default::frontend.layout.header', [
        'header' => $header,
        'logo_details' => $generalSettings,
        'contact' => $contact,
        'mood' => $mood,
    ])

    <main id="ud-content" tabindex="-1">
        @yield('content')
    </main>

    @includeIf('theme/default::frontend.includes.back_to_top', ['back_to_top' => $back_to_top])

    @includeIf('theme/default::frontend.layout.footer_subscribe_form', [
        'subscribe' => $subscribe,
    ])

    @includeIf('theme/default::frontend.layout.footer', [
        'white_logo' => isset($generalSettings['white_background_logo'])
            ? $generalSettings['white_background_logo']
            : null,
        'dark_logo' => isset($generalSettings['black_background_logo'])
            ? $generalSettings['black_background_logo']
            : null,
        'text_logo' => isset($generalSettings['system_name']) ? $generalSettings['system_name'] : '',
        'site_moto' => isset($generalSettings['site_moto']) ? $generalSettings['site_moto'] : '',
        'copyright_text' => isset($generalSettings['copyright_text']) ? $generalSettings['copyright_text'] : '',
        'footer' => $footer,
        'mood' => $mood,
        'rtl' => $rtl,
    ])

    @includeIf('theme/default::frontend.includes.gdrp-cookie')

    @includeIf('theme/default::frontend.includes.website_popup', ['subscribe' => $subscribe])

    <!-- Non critical CSS -->
    <link rel="stylesheet" href="{{ asset('themes/default/public/assets/css/font-awesome.min.css') }}">
    <link rel="stylesheet" href="{{ asset('themes/default/public/assets/plugins/owl-carousel/owl.carousel.min.css') }}">
    <link rel="stylesheet" href="{{ asset('/public/backend/assets/css/toaster.min.css') }}">

    <!-- JS -->
    <script src="{{ asset('themes/default/public/assets/js/jquery.min.js') }}"></script>
    <script src="{{ asset('themes/default/public/assets/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('themes/default/public/assets/plugins/owl-carousel/owl.carousel.min.js') }}"></script>
    <script src="{{ asset('/public/backend/assets/plugins/js-cookie/js.cookie.min.js') }}"></script>
    <script src="{{ asset('themes/default/public/assets/js/ud.js') }}?v={{ $ud_asset_v }}" defer></script>

    <script src="{{ asset('/public/backend/assets/js/toaster.min.js') }}"></script>
    {!! Toastr::message() !!}

    <!-- Custom Scripts Footer (managed from admin > Theme Options) -->
    {!! isset($custom_scripts['footer_custom_js_code']) ? $custom_scripts['footer_custom_js_code'] : '' !!}
    <!-- Custom Scripts Footer End -->

    <script>
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="_token"]').attr('content')
            }
        });
        (function($) {
            'use strict';

            $(document).ready(function() {

                // Cookie consent
                if (Cookies.get('acceptCookies')) {
                    $('.gdpr-box').addClass('d-none');
                }
                $(document).on('click', '.accept-cookie', function() {
                    Cookies.set('acceptCookies', 1, {
                        expires: 1,
                        path: '{{ env('APP_URL') }}'
                    });
                    $('.gdpr-box').addClass('d-none');
                });

                // Website popup — re-appears 15 seconds after each close (same behaviour as before).
                let popupEl = document.getElementById('popupModal');
                if (popupEl && window.bootstrap) {
                    const POPUP_INTERVAL = 15000;
                    const POPUP_STORAGE_KEY = 'website_popup_closed_at';
                    let popupTimer = null;
                    let popupModal = bootstrap.Modal.getOrCreateInstance(popupEl);

                    let getPopupClosedAt = function() {
                        try {
                            return parseInt(window.localStorage.getItem(POPUP_STORAGE_KEY), 10) || 0;
                        } catch (e) {
                            return 0;
                        }
                    };
                    let setPopupClosedAt = function(time) {
                        try {
                            window.localStorage.setItem(POPUP_STORAGE_KEY, time);
                        } catch (e) {}
                    };
                    let showPopup = function() {
                        popupEl.classList.remove('d-none');
                        popupModal.show();
                    };
                    let schedulePopup = function(delay) {
                        if (popupTimer) clearTimeout(popupTimer);
                        popupTimer = setTimeout(showPopup, delay);
                    };

                    let sinceLastClose = Date.now() - getPopupClosedAt();
                    if (sinceLastClose >= POPUP_INTERVAL) {
                        showPopup();
                    } else {
                        schedulePopup(POPUP_INTERVAL - sinceLastClose);
                    }
                    popupEl.addEventListener('hidden.bs.modal', function() {
                        setPopupClosedAt(Date.now());
                        schedulePopup(POPUP_INTERVAL);
                    });
                }

                // Newsletter: Enter key inside the email field submits through the form handler
                $('.newsletter input[name="email"]').on('keypress', function(e) {
                    if (e.which === 13) {
                        e.preventDefault();
                        $(this).closest('form').trigger('submit');
                    }
                });

                // Privacy-policy checkbox gates every newsletter form independently
                $('.newsletter .newsletterForm').each(function() {
                    let form = $(this);
                    let checkbox = form.find('.checkbox-cover input[type="checkbox"]');
                    let button = form.find('button[type="submit"]');
                    if (checkbox.length) {
                        button.prop('disabled', true);
                        checkbox.on('change', function() {
                            button.prop('disabled', !checkbox.is(':checked'));
                        });
                    }
                });

                $('.newsletterForm').on('submit', function(e) {
                    e.preventDefault();
                    let input = $(this).find('input[name="email"]');
                    let email = input.val();
                    if (!email) {
                        input.trigger('focus');
                        return;
                    }
                    newsletterStore(email);
                    input.val('');
                });

                // Language change
                $('#language-change').on('change', function() {
                    let value = $('#language-change option:selected').val();
                    if (value) {
                        $.post('{{ route('theme.default.language.change') }}', {
                            lang: value
                        }, function() {
                            location.reload();
                        });
                    }
                });

                // Dark / light mode (stored in session by the backend)
                $('.darklooks-mode-changer').on('click', function(e) {
                    e.preventDefault();
                    $.post('{{ route('theme.default.mood.change') }}', {}, function() {
                        window.location.href = window.location.href;
                    });
                });

                // Category select (sidebar widget) navigates to the category page
                $(document).on('change', '#category_field', function() {
                    let value = $('#category_field option:selected').val();
                    if (value) {
                        let url = '{{ route('theme.default.blogByCategory', 'permalink') }}';
                        window.location.href = url.replace('permalink', value);
                    }
                });
            });

            function newsletterStore(email) {
                $.ajax({
                    type: 'post',
                    url: '{{ route('theme.default.newsletter.store') }}',
                    data: {
                        email: email
                    },
                    success: function(res) {
                        if (res.success) {
                            toastr.success(res.message, "{{ front_translate('Subscribed') }}");
                        } else {
                            toastr.error(res.message, "{{ front_translate('Could not subscribe') }}");
                        }
                    },
                    error: function() {
                        toastr.error("{{ front_translate('Subscription failed. Check your email address and try again.') }}",
                            "{{ front_translate('Could not subscribe') }}");
                    }
                });
            }

            // Most commented blog carousel (if that widget is enabled)
            let RTL = {{ $rtl ? 'true' : 'false' }};
            $(".widget-most-commented-post .owl-carousel").each(function() {
                let $t = $(this);
                $t.owlCarousel({
                    rtl: RTL,
                    items: 1,
                    margin: $t.data('owl-margin') || 0,
                    loop: true,
                    dots: true,
                    nav: false,
                    mouseDrag: true
                });
            });
        })(jQuery);
    </script>

    @yield('custom-js')
</body>

</html>
