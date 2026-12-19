@php
    $featured_blog_fields = getSidebarWidgetValues($sidebar_has_widget, getFrontLocale());
    $widget_title = $featured_blog_fields['widget_title'] ?? '';
    $number_of_featured_blog = $featured_blog_fields['number_of_featured_blog'] ?? null;
@endphp

{{-- Sidebar admission enquiry form (was embedded in this widget on the old site) --}}
@include('theme/default::frontend.includes.lead-form', [
    'variant' => 'aside',
    'title' => front_translate('Need help with admission?'),
])

@isset($number_of_featured_blog)
    @php $frontendSidebarFeaturedBlogs = frontendSidebarFeaturedBlogs($number_of_featured_blog); @endphp
    @if (count($frontendSidebarFeaturedBlogs))
        <div class="ud-widget widget-featured-post">
            @if ($widget_title)
                <h2 class="ud-widget__title">{{ $widget_title }}</h2>
            @endif
            <ul class="ud-minilist">
                @foreach ($frontendSidebarFeaturedBlogs as $featured_blog)
                    <li class="{{ empty($featured_blog->image) ? 'no-thumb' : '' }}">
                        @if (!empty($featured_blog->image))
                            <a href="{{ route('theme.default.blog_details', $featured_blog->permalink) }}" tabindex="-1" aria-hidden="true">
                                <img src="{{ getImageVariation($featured_blog->image, 'small') }}" alt="" loading="lazy" width="64" height="64">
                            </a>
                        @endif
                        <a class="ud-minilist__title" href="{{ route('theme.default.blog_details', $featured_blog->permalink) }}">{{ $featured_blog->name }}</a>
                    </li>
                @endforeach
            </ul>
        </div>
    @endif
@endisset
