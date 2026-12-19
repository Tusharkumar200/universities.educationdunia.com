@php
    $pm_author = str_replace(' ', '-', strtolower($blog->user_name ?? ''));
    $pm_avatar = !empty($blog->user_image) ? getImageVariation($blog->user_image, 'small') : null;
@endphp
<ul class="ud-meta">
    @if (!empty($blog->user_name))
        <li class="ud-meta__author">
            @if (($with_avatar ?? true) && $pm_avatar)
                <img src="{{ $pm_avatar }}" alt="" loading="lazy" width="28" height="28">
            @endif
            <a href="{{ route('theme.default.blogByAuthor', $pm_author) }}">{{ $blog->user_name }}</a>
        </li>
    @endif
    @if (!empty($blog->publish_at))
        <li>
            <a href="{{ route('theme.default.blogByDate', getFormatedDateTime($blog->publish_at, 'Y/m/d')) }}">
                <time datetime="{{ getFormatedDateTime($blog->publish_at, 'Y-m-d') }}">{{ getFormatedDateTime($blog->publish_at, 'd M Y') }}</time>
            </a>
        </li>
    @endif
    @if (($with_comments ?? false) && isset($blog->allblog_comment_count))
        <li>
            <a href="{{ route('theme.default.blog_details', $blog->permalink) . '#comments' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M21 12a8 8 0 0 1-11.6 7.1L4 20l1-4.6A8 8 0 1 1 21 12z"/></svg>{{ $blog->allblog_comment_count }}<span class="ud-visually-hidden"> {{ front_translate('comments') }}</span>
            </a>
        </li>
    @endif
</ul>
