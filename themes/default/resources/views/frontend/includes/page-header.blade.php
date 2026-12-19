{{-- Page header: $title (string|null), $crumbs (array of [label, url|null]), $sub (optional), $is_title, $is_breadcrumb, $tag --}}
@php
    $ph_tag = in_array($tag ?? 'h1', ['h1', 'h2', 'h3', 'h4', 'h5', 'h6']) ? ($tag ?? 'h1') : 'h1';
@endphp
<div class="ud-pagehead">
    <div class="ud-wrap">
        @if (($is_breadcrumb ?? true) && !empty($crumbs))
            <nav aria-label="{{ front_translate('Breadcrumb') }}">
                <ol class="ud-crumbs">
                    @foreach ($crumbs as $crumb)
                        @if (!empty($crumb[1]) && !$loop->last)
                            <li><a href="{{ $crumb[1] }}">{{ $crumb[0] }}</a></li>
                        @else
                            <li aria-current="page">{{ $crumb[0] }}</li>
                        @endif
                    @endforeach
                </ol>
            </nav>
        @endif
        @if (($is_title ?? true) && !empty($title))
            <{{ $ph_tag }} class="ud-pagehead__title">{{ $title }}</{{ $ph_tag }}>
        @endif
        @if (!empty($sub))
            <p class="ud-pagehead__sub">{{ $sub }}</p>
        @endif
    </div>
</div>
