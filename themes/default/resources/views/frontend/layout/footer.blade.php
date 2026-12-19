@php
    $active_theme = getActiveTheme();
    $social_options = getThemeOption('social', $active_theme->id);
    $all_socials = isset($social_options['social_field']) ? json_decode($social_options['social_field']) : null;

    $is_social = true;
    $is_logo = true;
    $is_text = true;
    if (isset($footer['custom_footer_style']) && $footer['custom_footer_style'] == 1) {
        $is_social = isset($footer['footer_social_enable']) && $footer['footer_social_enable'] == 1;
        $is_logo = isset($footer['footer_logo_enable']) && $footer['footer_logo_enable'] == 1;
        $is_text = isset($footer['footer_text_enable']) && $footer['footer_text_enable'] == 1;
    }
    $lang = isset($footer['footer_language_select']) && $footer['footer_language_select'] == 1;
    $languages = $lang ? getAllActiveLanguages() : [];

    $footer_logo = $white_logo ?? null;
    $footer_categories = frontendSidebarCategories()->take(8);
@endphp

<footer class="ud-footer">
    <div class="ud-wrap">
        <div class="ud-footer__grid">
            <div class="ud-footer__brand">
                @if ($is_logo)
                    <a href="{{ route('theme.default.home') }}">
                        @if ($footer_logo)
                            <img src="{{ $footer_logo }}" alt="{{ $text_logo }}" loading="lazy">
                        @else
                            <span class="ud-logo__text">{{ $text_logo }}</span>
                        @endif
                    </a>
                @endif
                @if (!empty($site_moto))
                    <p>{{ $site_moto }}</p>
                @endif
                @if ($is_social && !empty($all_socials))
                    <div class="ud-social">
                        @foreach ($all_socials as $social)
                            @if ($social->social_icon != '')
                                @php
                                    $s_url = $social->social_icon_url;
                                    if ($s_url === '' || $s_url === '/') {
                                        $s_url = url('/') . $s_url;
                                    }
                                @endphp
                                <a href="{{ $s_url }}" target="_blank" rel="noopener"
                                    aria-label="{{ ucfirst(str_replace(['fa-', '-square', '-official'], '', $social->social_icon)) }}"><i
                                        class="fa {{ $social->social_icon }}" aria-hidden="true"></i></a>
                            @endif
                        @endforeach
                    </div>
                @endif
            </div>

            @if (count($footer_categories))
                <div>
                    <h2>{{ front_translate('Browse guides') }}</h2>
                    <ul>
                        @foreach ($footer_categories as $cat)
                            <li><a href="{{ route('theme.default.blogByCategory', $cat->permalink) }}">{{ $cat->name }}</a></li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div>
                <h2>{{ front_translate('Site') }}</h2>
                <ul>
                    <li><a href="{{ route('theme.default.home') }}">{{ front_translate('Home') }}</a></li>
                    <li><a href="{{ route('theme.default.allBlog') }}">{{ front_translate('All guides') }}</a></li>
                    <li><a href="{{ route('theme.default.blogByFeatured') }}">{{ front_translate('Featured guides') }}</a></li>
                    <li><a href="{{ url('/contact') }}">{{ front_translate('Contact us') }}</a></li>
                </ul>
            </div>
        </div>

        <div class="ud-footer__bottom">
            @if ($is_text)
                <div>{!! xss_clean($copyright_text) !!}</div>
            @endif
            @if ($lang && count($languages))
                <label>
                    <span class="ud-visually-hidden">{{ front_translate('Language') }}</span>
                    <select id="language-change">
                        @foreach ($languages as $language)
                            <option value="{{ $language->code }}" @selected($language->code == getFrontLocale())>
                                {{ $language->native_name }}</option>
                        @endforeach
                    </select>
                </label>
            @endif
        </div>
    </div>
</footer>
