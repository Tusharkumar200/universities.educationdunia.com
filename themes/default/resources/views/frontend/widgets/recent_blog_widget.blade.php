@php
    $recent_blog_fields = getSidebarWidgetValues($sidebar_has_widget, getFrontLocale());
    $widget_title = $recent_blog_fields['widget_title'] ?? '';
    $number_of_recent_blog = $recent_blog_fields['number_of_recent_blog'] ?? null;
@endphp
@isset($number_of_recent_blog)
    @php $frontendSidebarRecentBlogs = frontendSidebarRecentBlogs($number_of_recent_blog); @endphp
    <div class="ud-widget widget-recent-post">
        @if ($widget_title)
            <h2 class="ud-widget__title">{{ $widget_title }}</h2>
        @endif
        <ul class="ud-minilist">
            @foreach ($frontendSidebarRecentBlogs as $recent_blog)
                <li class="{{ empty($recent_blog->image) ? 'no-thumb' : '' }}">
                    @if (!empty($recent_blog->image))
                        <a href="{{ route('theme.default.blog_details', $recent_blog->permalink) }}" tabindex="-1" aria-hidden="true">
                            <img src="{{ getImageVariation($recent_blog->image, 'small') }}" alt="" loading="lazy" width="64" height="64">
                        </a>
                    @endif
                    <a class="ud-minilist__title" href="{{ route('theme.default.blog_details', $recent_blog->permalink) }}">{{ $recent_blog->name }}</a>
                </li>
            @endforeach
        </ul>
    </div>
@endisset
