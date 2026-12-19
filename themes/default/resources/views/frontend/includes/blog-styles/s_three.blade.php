{{-- Style three: image tile with caption --}}
@php $fmt = in_array($blog->formate ?? '', ['video', 'audio']) ? 'ud-format' : ''; @endphp
<article class="ud-tile {{ $fmt }}">
    @if (!empty($blog->image))
        <span class="ud-thumb" aria-hidden="true"><img src="{{ getImageVariation($blog->image, 'large') }}" alt="" loading="lazy"></span>
    @endif
    <div class="ud-tile__body">
        @include('theme/default::frontend.includes.post-cats', ['blog' => $blog])
        <h3 class="ud-post-title"><a href="{{ route('theme.default.blog_details', $blog->permalink) }}">{{ $blog->name }}</a></h3>
        @include('theme/default::frontend.includes.post-meta', ['blog' => $blog, 'with_avatar' => false])
    </div>
</article>
