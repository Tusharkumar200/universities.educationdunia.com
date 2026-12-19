{{-- Home "slider" section, presented as the admissions notice board inside the hero --}}
@php
    $content = $properties['content'] ?? 'latest';
    $nb_limit = 5;
    switch ($content) {
        case 'featured':
            $blogs = frontendSidebarFeaturedBlogs($nb_limit);
            break;
        case 'most_viewed':
            $blogs = mostViewedBlogs($nb_limit);
            break;
        case 'trending':
            $blogs = mostPopularBlogs($nb_limit);
            break;
        case 'category':
            $blogs = blogsByCategory($properties['category'], $nb_limit);
            break;
        default:
            $blogs = frontendSidebarRecentBlogs($nb_limit);
            break;
    }
@endphp
<aside class="ud-notice" id="{{ ($properties['layout'] ?? 'slider') . '_' . ($id ?? 0) }}" aria-labelledby="ud-notice-title">
    <div class="ud-notice__head">
        <h2 class="ud-notice__title" id="ud-notice-title">{{ front_translate('Notice board') }}</h2>
        <a class="ud-notice__all" href="{{ route('theme.default.allBlog') }}">{{ front_translate('All updates') }}</a>
    </div>
    <ul class="ud-notice__list">
        @foreach ($blogs as $blog)
            <li class="ud-notice__item">
                <span class="ud-notice__date" aria-hidden="true">
                    <b>{{ getFormatedDateTime($blog->publish_at, 'd') }}</b>
                    <small>{{ getFormatedDateTime($blog->publish_at, 'M') }}</small>
                </span>
                <div>
                    <a class="ud-notice__link" href="{{ route('theme.default.blog_details', $blog->permalink) }}">{{ $blog->name }}</a>
                    <span class="ud-notice__cat">
                        <span class="ud-visually-hidden">{{ front_translate('Posted') }} {{ getFormatedDateTime($blog->publish_at, 'd M Y') }}.</span>
                        @if (isset($blog->blog_category) && count($blog->blog_category))
                            {{ collect($blog->blog_category)->pluck('name')->implode(', ') }}
                        @endif
                    </span>
                </div>
            </li>
        @endforeach
    </ul>
</aside>
