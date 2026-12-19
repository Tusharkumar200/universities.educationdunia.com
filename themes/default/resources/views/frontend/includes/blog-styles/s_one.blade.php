{{-- Style one: register row (text + thumbnail) --}}
@php $fmt = in_array($blog->formate ?? '', ['video', 'audio']) ? 'ud-format' : ''; @endphp
<article class="ud-row">
    <div>
        @include('theme/default::frontend.includes.post-cats', ['blog' => $blog])
        <h3 class="ud-post-title"><a href="{{ route('theme.default.blog_details', $blog->permalink) }}">{{ $blog->name }}</a></h3>
        @include('theme/default::frontend.includes.post-meta', ['blog' => $blog, 'with_comments' => true])
        @if (($blog->visibility ?? '') == 'password')
            <span class="ud-lock">{{ front_translate('Password protected') }}</span>
        @endif
        @if (!empty($blog->short_description))
            <p class="ud-excerpt">{{ \Illuminate\Support\Str::limit($blog->short_description, $blog_excerpt ?? 140) }}</p>
        @endif
        <a href="{{ route('theme.default.blog_details', $blog->permalink) }}" class="ud-row__more read_more_button">{{ $read_more ?? front_translate('Read the guide') }}<span class="ud-visually-hidden">: {{ $blog->name }}</span></a>
    </div>
    @if (!empty($blog->image))
        <a class="ud-thumb {{ $fmt }}" href="{{ route('theme.default.blog_details', $blog->permalink) }}" tabindex="-1" aria-hidden="true">
            <img src="{{ getImageVariation($blog->image, 'medium') }}" alt="" loading="lazy">
        </a>
    @endif
</article>
