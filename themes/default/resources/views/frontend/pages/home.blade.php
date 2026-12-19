@php
    $active_theme = getActiveTheme();
    $homepage = getThemeOption('home_page', $active_theme->id);
    $layout = $homepage['homepage_layout'] ?? 'right_sidebar_layout';
    $generalSettings = getGeneralSettingsDetails();

    $title = $generalSettings['system_name'];
    $motto = $generalSettings['site_moto'];
    $rtl = getActiveFrontLangRTL();

    $layout_class = $layout == 'full_layout' ? 'ud-layout--full' : ($layout == 'left_sidebar_layout' ? 'ud-layout--left' : '');
    $hero_categories = frontendSidebarCategories()->take(6);
@endphp
@extends('theme/default::frontend.layout.master')

@section('seo')
    <title>{{ $title . ' | ' . $motto }}</title>
    <meta name="title" content="{{ $generalSettings['site_meta_title'] ? $generalSettings['site_meta_title'] : $title }}">
    <meta name="description" content="{{ $generalSettings['site_meta_description'] }}">
    <meta name="keywords" content="{{ $generalSettings['site_meta_keywords'] }}">
    <meta property="og:type" content="website">
    <meta property="og:title" content="{{ $generalSettings['site_meta_title'] }}">
    <meta property="og:description" content="{{ $generalSettings['site_meta_description'] }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $generalSettings['site_meta_title'] }}">
    <meta name="twitter:description" content="{{ $generalSettings['site_meta_description'] }}">
    <meta name="twitter:image" content="{{ getFilePath($generalSettings['site_meta_image']) }}">
    <meta property="og:image" content="{{ getFilePath($generalSettings['site_meta_image']) }}">
@endsection

@section('custom-css')
    @if (isActivePluging('pagebuilder') && isset($page) && $page->page_type == 'builder')
        @php
            $builder_css_file = base_path("themes/{$active_theme->location}/public/builder-assets/css/{$page->permalink}.css");
            $builder_css_path = asset("themes/{$active_theme->location}/public/builder-assets/css/{$page->permalink}.css");
        @endphp
        @if (file_exists($builder_css_file))
            <link rel="stylesheet" href="{{ $builder_css_path . '?v=' . time() }}">
        @endif
    @elseif (isset($sections))
        {!! homePageCss($sections) !!}
    @endif
@endsection

@section('content')
    @if (isset($page))
        {{-- A page has been set as the home page (Page Builder plugin) --}}
        @if (isActivePluging('pagebuilder') && $page->page_type == 'builder')
            @includeIf('plugin/pagebuilder::builders.builder-section', ['page_sections' => $page_sections])
        @else
            <div class="ud-main">
                <div class="ud-wrap ud-layout {{ $layout_class }}">
                    <div id="page_section">
                        @if ($page->visibility == 'password')
                            <section class="ud-gate" id="password_box">
                                <h3>{{ front_translate('This page is password protected. Enter the password to view it.') }}</h3>
                                <form action="javascript:void(0)" id="page_password_form">
                                    <input type="hidden" name="permalink" value="{{ $page->permalink }}">
                                    <label for="page_password" class="ud-visually-hidden">{{ front_translate('Page password') }}</label>
                                    <input type="password" class="ud-input" id="page_password" name="password"
                                        placeholder="{{ front_translate('Enter page password and press Enter') }}">
                                </form>
                                <span class="text-danger" id="password_message"></span>
                            </section>
                        @endif
                        <div id="page_details">
                            @if (isset($page->page_image))
                                <div class="ud-article__media"><img src="{{ getFilePath($page->page_image) }}" alt=""></div>
                            @endif
                            <div class="ud-prose page_content">
                                {!! xss_clean(fix_image_urls($page->translation('content', getLocale()))) !!}
                            </div>
                        </div>
                    </div>
                    @if ($layout != 'full_layout')
                        <aside class="ud-aside">
                            @includeIf('theme/default::frontend.includes.sidebar.sidebar', ['type' => 'home_page_sidebar'])
                        </aside>
                    @endif
                </div>
            </div>
        @endif
    @else
        {{-- Hero: search + admissions notice board --}}
        <section class="ud-hero" aria-labelledby="ud-hero-title">
            <div class="ud-wrap ud-hero__grid">
                <div>
                    <h1 class="ud-hero__title" id="ud-hero-title">{{ front_translate('Admission dates, fees and results for Indian universities') }}</h1>
                    <p class="ud-hero__lede">
                        {{ front_translate('Clear guides to application forms, eligibility, courses, last dates and results, updated through every admission season.') }}
                    </p>
                    <form data-ud-search="{{ route('theme.default.blogBySearch', 'searchText') }}" role="search">
                        <label for="ud-hero-search" class="ud-visually-hidden">{{ front_translate('Search a university, college, course or result') }}</label>
                        <div class="ud-searchfield">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
                            <input type="search" id="ud-hero-search" autocomplete="off"
                                placeholder="{{ front_translate('Search a university or college') }}">
                            <button type="submit" class="ud-btn ud-btn--ink">{{ front_translate('Search') }}</button>
                        </div>
                    </form>
                    @if (count($hero_categories))
                        <div class="ud-hero__chips">
                            <span class="ud-hero__chips-label">{{ front_translate('Browse:') }}</span>
                            @foreach ($hero_categories as $cat)
                                <a class="ud-chip" href="{{ route('theme.default.blogByCategory', $cat->permalink) }}">{{ $cat->name }}</a>
                            @endforeach
                        </div>
                    @endif
                </div>

                @if ($slider_id && isset($sections[$slider_id]))
                    @include('theme/default::frontend.includes.sections.slider-section', [
                        'properties' => $sections[$slider_id],
                        'id' => $slider_id,
                    ])
                @else
                    @include('theme/default::frontend.includes.sections.slider-section', [
                        'properties' => ['content' => 'latest', 'layout' => 'slider'],
                        'id' => 0,
                    ])
                @endif
            </div>
        </section>

        <div class="ud-main">
            <div class="ud-wrap ud-layout {{ $layout_class }}">
                <div id="homepage_section">
                    @foreach ($sections as $key => $properties)
                        @if ($properties['layout'] !== 'slider')
                            @if ($properties['layout'] == 'ads')
                                @include('theme/default::frontend.includes.sections.ads-section', [
                                    'properties' => $properties,
                                    'id' => $key,
                                ])
                            @else
                                @include('theme/default::frontend.includes.sections.blog-section', [
                                    'properties' => $properties,
                                    'id' => $key,
                                ])
                            @endif
                        @endif
                    @endforeach
                </div>

                @if ($layout != 'full_layout')
                    <aside class="ud-aside" aria-label="{{ front_translate('Sidebar') }}">
                        @includeIf('theme/default::frontend.includes.sidebar.sidebar', ['type' => 'home_page_sidebar'])
                    </aside>
                @endif
            </div>
        </div>
    @endif
@endsection

@section('custom-js')
    @if (isset($page) && $page->visibility == 'password')
        <script>
            (function($) {
                'use strict';
                const permalink = @json($page->permalink);
                const page_details = $('#page_details').detach();

                if (Cookies.get(permalink)) {
                    $('#password_box').remove();
                    $('#page_section').append(page_details);
                }

                $('#page_password').on('keypress', function(e) {
                    if (e.which !== 13) return;
                    e.preventDefault();
                    $.ajax({
                        type: 'post',
                        url: '{{ route('theme.default.page.password.load') }}',
                        data: $('#page_password_form').serializeArray(),
                        success: function(res) {
                            if (res.success) {
                                $('#password_box').remove();
                                $('#page_section').append(page_details);
                                Cookies.set(permalink, JSON.stringify({ page: permalink }), {
                                    expires: 1,
                                    path: '{{ env('APP_URL') }}'
                                });
                            } else {
                                toastr.error(res.error, "{{ front_translate('Wrong password') }}");
                            }
                        },
                        error: function() {
                            toastr.error("{{ front_translate('Could not check the password. Try again.') }}", "{{ front_translate('Error') }}");
                        }
                    });
                });
            })(jQuery);
        </script>
    @endif
@endsection
