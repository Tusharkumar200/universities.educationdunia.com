{{-- Style four: wide feature --}}
@php $fmt = in_array($blog->formate ?? '', ['video', 'audio']) ? 'ud-format' : ''; @endphp
<article class="ud-feature">
    @if (!empty($blog->image))
        <a class="ud-thumb {{ $fmt }}" href="{{ route('theme.default.blog_details', $blog->permalink) }}" tabindex="-1" aria-hidden="true">
            <img src="{{ getImageVariation($blog->image, 'large') }}" alt="" loading="lazy">
        </a>
    @endif
    <div class="ud-feature__body">
        @include('theme/default::frontend.includes.post-cats', ['blog' => $blog])
        <h3 class="ud-post-title"><a href="{{ route('theme.default.blog_details', $blog->permalink) }}">{{ $blog->name }}</a></h3>
    </div>
</article>
