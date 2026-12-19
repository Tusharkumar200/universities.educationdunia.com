@php
    $tlpage = Core\Models\TlPage::where('id', $page->id)->first();
    $active_theme = getActiveTheme();
    $page_options = themeOptionToCss('page', $active_theme->id);
    $page_title_tag = 'h1';
    $is_title = true;
    $is_breadcrumb = true;
    $page_layout = 'no_sidebar';
    $page_sidebar = 'page_sidebar';
    if (isset($page_options['condition']['custom_page_c']) && $page_options['condition']['custom_page_c'] == '1') {
        $page_title_tag = $page_options['static']['page_title_tag_s'] ?? 'h1';
        $is_breadcrumb = isset($page_options['condition']['breadcrumb_hide_show_c']) && $page_options['condition']['breadcrumb_hide_show_c'] == '1';
        $is_title = isset($page_options['condition']['page_title_c']) && $page_options['condition']['page_title_c'] == '1';
        $page_layout = !empty($page_options['condition']['page_layout_c']) ? $page_options['condition']['page_layout_c'] : 'no_sidebar';
        $page_sidebar = !empty($page_options['condition']['page_sidebar_setting_c']) ? $page_options['condition']['page_sidebar_setting_c'] : 'page_sidebar';
    }
    $page_title = $tlpage->translation('title', getFrontLocale());
    $is_builder = isActivePluging('pagebuilder') && $page->page_type == 'builder';

    $crumbs = [[front_translate('Home'), route('theme.default.home')]];
    if (!$is_builder) {
        $parentUrl = getParentUrl($tlpage);
        $parents = preg_split('#/#', $parentUrl, -1, PREG_SPLIT_NO_EMPTY);
        foreach ($parents as $p) {
            $parent = Core\Models\TlPage::where('permalink', $p)->first();
            if ($parent) {
                $crumbs[] = [$parent->translation('title', getFrontLocale()), route('theme.default.viewPage', ['permalink' => getParentUrl($parent) . $parent->permalink])];
            }
        }
    }
    $crumbs[] = [$page_title, null];
    $layout_class = $page_layout == 'no_sidebar' ? 'ud-layout--full' : ($page_layout == 'left_sidebar' ? 'ud-layout--left' : '');
@endphp
@extends('theme/default::frontend.layout.master')

@section('seo')
    <title>{{ $page_title }}</title>
    <meta name="title" content="{{ $tlpage->meta_title }}">
    <meta name="description" content="{{ $tlpage->meta_description }}">
    <meta name="keywords" content="{{ getGeneralSetting('site_meta_keywords') }}">
    <meta property="og:type" content="website">
    <meta property="og:title" content="{{ $tlpage->meta_title }}">
    <meta property="og:description" content="{{ $tlpage->meta_description }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $tlpage->meta_title }}">
    <meta name="twitter:description" content="{{ $tlpage->meta_description }}">
    <meta name="twitter:image" content="{{ $tlpage->meta_image ? getFilePath($tlpage->meta_image) : '' }}">
    <meta property="og:image" content="{{ $tlpage->meta_image ? getFilePath($tlpage->meta_image) : '' }}">
    <meta property="og:image:width" content="1200">
@endsection

@section('custom-css')
    @php
        $builder_css_file = base_path("themes/{$active_theme->location}/public/builder-assets/css/{$page->permalink}.css");
        $builder_css_path = asset("themes/{$active_theme->location}/public/builder-assets/css/{$page->permalink}.css");
    @endphp
    @if ($is_builder && file_exists($builder_css_file))
        <link rel="stylesheet" href="{{ $builder_css_path . '?v=' . time() }}">
    @endif
@endsection

@section('content')
    @if ($is_builder)
        @includeIf('plugin/pagebuilder::builders.builder-section', ['page_sections' => $page_sections])
    @else
        @include('theme/default::frontend.includes.page-header', [
            'title' => $page_title,
            'crumbs' => $crumbs,
            'is_title' => $is_title,
            'is_breadcrumb' => $is_breadcrumb,
            'tag' => $page_title_tag,
        ])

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
                            <figure class="ud-article__media"><img src="{{ getFilePath($page->page_image) }}" alt=""></figure>
                        @endif
                        <div class="ud-prose page_content">
                            {!! xss_clean(fix_image_urls($tlpage->translation('content', getLocale()))) !!}
                        </div>
                    </div>
                </div>

                @if ($page_layout != 'no_sidebar')
                    <aside class="ud-aside" aria-label="{{ front_translate('Sidebar') }}">
                        @includeIf('theme/default::frontend.includes.sidebar.sidebar', ['type' => $page_sidebar])
                    </aside>
                @endif
            </div>
        </div>
    @endif
@endsection

@section('custom-js')
    @if ($page->visibility == 'password')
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
