{{-- Style five: text only --}}
<article class="ud-text">
    @include('theme/default::frontend.includes.post-cats', ['blog' => $blog])
    <h3 class="ud-post-title"><a href="{{ route('theme.default.blog_details', $blog->permalink) }}">{{ $blog->name }}</a></h3>
    @include('theme/default::frontend.includes.post-meta', ['blog' => $blog, 'with_comments' => true])
    @if (!empty($blog->short_description))
        <p class="ud-excerpt">{{ \Illuminate\Support\Str::limit($blog->short_description, $blog_excerpt ?? 140) }}</p>
    @endif
</article>
