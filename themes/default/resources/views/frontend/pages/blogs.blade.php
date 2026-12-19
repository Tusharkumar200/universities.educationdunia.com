@include('theme/default::frontend.includes.ud-helpers')
@php
    // Theme Option and Settings (same options as before)
    $generalSettings = getGeneralSettingsDetails();
    $active_theme = getActiveTheme();
    $blog_option = getThemeOption('blog', $active_theme->id);
    $blog_layout = 'right_sidebar_layout';
    $blog_colum = 'col-lg-12';
    $blog_post_style = 's_one';
    $is_blog_title = true;
    $blog_page_title = front_translate('All admission guides');
    $blog_excerpt = 140;
    $read_more = front_translate('Read the guide');
    $pagination_type = 'number';
    $pagination_alignment = 'center';

    if (isset($blog_option['custom_blog_style']) && $blog_option['custom_blog_style'] == 1) {
        if (!empty($blog_option['blog_layout'])) {
            $blog_layout = $blog_option['blog_layout'];
        }
        if (!empty($blog_option['blog_colum'])) {
            $blog_colum = $blog_option['blog_colum'];
        }
        if (!empty($blog_option['blog_post_style'])) {
            $blog_post_style = $blog_option['blog_post_style'];
        }
        $is_blog_title = isset($blog_option['blog_page_title']) && $blog_option['blog_page_title'] == 1;
        if (isset($blog_option['blog_page_title_setting']) && $blog_option['blog_page_title_setting'] == 'custom') {
            $blog_page_title = $blog_option['blog_custom_title'] ?? $blog_page_title;
        }
        if (!empty($blog_option['blog_posts_excerpt'])) {
            $blog_excerpt = (int) $blog_option['blog_posts_excerpt'];
        }
        if (isset($blog_option['read_more_text_setting']) && $blog_option['read_more_text_setting'] == 'custom' && !empty($blog_option['read_more_text'])) {
            $read_more = front_translate($blog_option['read_more_text']);
        }
        if (isset($blog_option['blog_pagination_setting'])) {
            if ($blog_option['blog_pagination_setting'] == 'link') {
                $pagination_type = 'link';
            } elseif (isset($blog_option['blog_pagination_position'])) {
                $pagination_alignment = ['left' => 'start', 'center' => 'center', 'right' => 'end'][$blog_option['blog_pagination_position']] ?? 'center';
            }
        }
    }
    $grid_cols = $blog_post_style == 's_one' ? 1 : udGridCols($blog_colum);

    // Page header options
    $page_options = themeOptionToCss('page', $active_theme->id);
    $page_title_tag = 'h1';
    $is_title = true;
    $is_breadcrumb = true;
    if (isset($page_options['condition']['custom_page_c']) && $page_options['condition']['custom_page_c'] == '1') {
        $is_breadcrumb = isset($page_options['condition']['breadcrumb_hide_show_c']) && $page_options['condition']['breadcrumb_hide_show_c'] == '1';
        $is_title = isset($page_options['condition']['page_title_c']) && $page_options['condition']['page_title_c'] == '1';
    }

    // SEO for category / tag filters
    $filterSeo = false;
    if (isset($filter) && in_array($filter, ['category', 'tag'])) {
        $seoInfo = blogFilterSeo($filter, $permalink);
        $filterSeo = true;
        $seoInfo['site_meta_keywords'] = $generalSettings['site_meta_keywords'];
    } else {
        $seoInfo = $generalSettings;
    }

    // Header title + breadcrumb per filter
    $home = [front_translate('Home'), route('theme.default.home')];
    $all = [front_translate('Guides'), route('theme.default.allBlog')];
    $head_title = $blog_page_title;
    $head_sub = null;
    $crumbs = [$home, [front_translate('Guides'), null]];
    $route = route('theme.default.allBlog');
    $active_category = null;

    if (isset($filter)) {
        switch ($filter) {
            case 'category':
                $filterCategory = Core\Models\TlBlogCategory::where('permalink', $permalink)->first();
                $category_name = isset($filterCategory) ? $filterCategory->translation('name', getFrontLocale()) : front_translate('No category');
                $head_title = $category_name;
                $crumbs = [$home, $all, [$category_name, null]];
                $route = route('theme.default.blogByCategory', $permalink);
                $active_category = $permalink;
                break;
            case 'tag':
                $filterTag = Core\Models\TlBlogTag::where('permalink', $permalink)->first();
                $tag_name = isset($filterTag) ? $filterTag->translation('name', getFrontLocale()) : front_translate('No tag');
                $head_title = front_translate('Tagged') . ': ' . $tag_name;
                $crumbs = [$home, $all, [$tag_name, null]];
                $route = route('theme.default.blogByTag', $permalink);
                break;
            case 'featured':
                $head_title = front_translate('Featured guides');
                $crumbs = [$home, $all, [front_translate('Featured'), null]];
                $route = route('theme.default.blogByFeatured');
                break;
            case 'search':
                $head_title = front_translate('Results for') . ' “' . $text . '”';
                $head_sub = method_exists($blogs, 'total') ? $blogs->total() . ' ' . front_translate('guides found') : null;
                $crumbs = [$home, $all, [front_translate('Search'), null]];
                $route = route('theme.default.blogBySearch', $text);
                break;
            case 'author':
                $head_title = front_translate('Guides by') . ' ' . $author_name;
                $crumbs = [$home, $all, [$author_name, null]];
                $route = route('theme.default.blogByAuthor', $author);
                break;
            case 'date':
                $head_title = front_translate('Published on') . ' ' . getFormatedDateTime($date, 'd M Y');
                $crumbs = [$home, $all, [getFormatedDateTime($date, 'd M Y'), null]];
                $route = route('theme.default.blogByDate', $date);
                break;
        }
    }
    $filter_categories = frontendSidebarCategories();
    $layout_class = $blog_layout == 'full_layout' ? 'ud-layout--full' : ($blog_layout == 'left_sidebar_layout' ? 'ud-layout--left' : '');
@endphp
@extends('theme/default::frontend.layout.master')

@section('seo')
    <title>{{ $filterSeo ? $seoInfo['filter_name'] . ' | ' . front_translate('Guides') : ($head_title . ' | ' . ($generalSettings['system_name'] ?? '')) }}</title>
    <meta name="title" content="{{ $seoInfo['site_meta_title'] ?? 'Blogs' }}">
    <meta name="description" content="{{ $seoInfo['site_meta_description'] }}">
    <meta name="keywords" content="{{ $seoInfo['site_meta_keywords'] }}">
    <meta property="og:type" content="website">
    <meta property="og:title" content="{{ $seoInfo['site_meta_title'] ?? 'Blogs' }}">
    <meta property="og:description" content="{{ $seoInfo['site_meta_description'] }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $seoInfo['site_meta_title'] ?? 'Blogs' }}">
    <meta name="twitter:description" content="{{ $seoInfo['site_meta_description'] }}">
    <meta name="twitter:image" content="{{ !empty($seoInfo['site_meta_image']) ? getFilePath($seoInfo['site_meta_image']) : getFilePath($generalSettings['site_meta_image']) }}">
    <meta property="og:image" content="{{ !empty($seoInfo['site_meta_image']) ? getFilePath($seoInfo['site_meta_image']) : getFilePath($generalSettings['site_meta_image']) }}">
    @if (isset($filter) && $filter == 'search')
        <meta name="robots" content="noindex, follow">
    @endif
@endsection

@section('content')
    @if ($is_blog_title)
        @include('theme/default::frontend.includes.page-header', [
            'title' => $head_title,
            'sub' => $head_sub,
            'crumbs' => $crumbs,
            'is_title' => $is_title,
            'is_breadcrumb' => $is_breadcrumb,
            'tag' => $page_title_tag,
        ])
    @endif

    @if (count($filter_categories))
        <div class="ud-wrap">
            <nav class="ud-filterbar" aria-label="{{ front_translate('Filter by category') }}">
                <a class="ud-chip {{ !isset($filter) ? 'is-active' : '' }}" href="{{ route('theme.default.allBlog') }}"
                    @if (!isset($filter)) aria-current="page" @endif>{{ front_translate('All') }}</a>
                @foreach ($filter_categories as $cat)
                    <a class="ud-chip {{ $active_category == $cat->permalink ? 'is-active' : '' }}"
                        href="{{ route('theme.default.blogByCategory', $cat->permalink) }}"
                        @if ($active_category == $cat->permalink) aria-current="page" @endif>{{ $cat->name }}</a>
                @endforeach
            </nav>
        </div>
    @endif

    <div class="ud-main" style="padding-top:32px">
        <div class="ud-wrap ud-layout {{ $layout_class }}">
            <div class="post-blog-list">
                @if (count($blogs) > 0)
                    <div class="ud-grid ud-grid--{{ $grid_cols }}">
                        @foreach ($blogs as $blog)
                            @includeIf('theme/default::frontend.includes.blog-styles.' . $blog_post_style, [
                                'blog_excerpt' => $blog_excerpt,
                                'read_more' => $read_more,
                                'blog' => $blog,
                            ])
                        @endforeach
                    </div>

                    @if ($blogs->lastPage() == 1)
                        <p class="ud-endnote">{{ front_translate("You've reached the end of this list.") }}</p>
                    @else
                        @include('theme/default::frontend.includes.pagination', [
                            'paginator' => $blogs,
                            'route' => $route,
                            'alignment' => $pagination_alignment,
                            'type' => $pagination_type,
                        ])
                    @endif
                @else
                    <div class="ud-empty">
                        <h2>{{ front_translate('No guides match this yet') }}</h2>
                        <p>{{ front_translate('Try a shorter search, such as just the university name, or browse all guides.') }}</p>
                        <form data-ud-search="{{ route('theme.default.blogBySearch', 'searchText') }}" role="search" style="max-width:520px;margin:0 auto 18px">
                            <label for="ud-empty-search" class="ud-visually-hidden">{{ front_translate('Search guides') }}</label>
                            <div class="ud-searchfield">
                                <input type="search" id="ud-empty-search" value="{{ $text ?? '' }}" placeholder="{{ front_translate('Search a university') }}">
                                <button type="submit" class="ud-btn ud-btn--ink">{{ front_translate('Search') }}</button>
                            </div>
                        </form>
                        <a class="ud-btn ud-btn--ghost" href="{{ route('theme.default.allBlog') }}">{{ front_translate('Browse all guides') }}</a>
                    </div>
                @endif
            </div>

            @if ($blog_layout != 'full_layout')
                <aside class="ud-aside" aria-label="{{ front_translate('Sidebar') }}">
                    @includeIf('theme/default::frontend.includes.sidebar.sidebar', ['type' => 'blog_sidebar'])
                </aside>
            @endif
        </div>
    </div>
@endsection
