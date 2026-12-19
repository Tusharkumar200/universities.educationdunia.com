{{-- Style two: card --}}
@php $fmt = in_array($blog->formate ?? '', ['video', 'audio']) ? 'ud-format' : ''; @endphp
<article class="ud-card">
    @if (!empty($blog->image))
        <a class="ud-thumb {{ $fmt }}" href="{{ route('theme.default.blog_details', $blog->permalink) }}" tabindex="-1" aria-hidden="true">
            <img src="{{ getImageVariation($blog->image, 'medium') }}" alt="" loading="lazy">
        </a>
    @endif
    @include('theme/default::frontend.includes.post-cats', ['blog' => $blog])
    <h3 class="ud-post-title"><a href="{{ route('theme.default.blog_details', $blog->permalink) }}">{{ $blog->name }}</a></h3>
    @if (!empty($blog->short_description))
        <p class="ud-excerpt">{{ \Illuminate\Support\Str::limit($blog->short_description, $blog_excerpt ?? 110) }}</p>
    @endif
</article>
