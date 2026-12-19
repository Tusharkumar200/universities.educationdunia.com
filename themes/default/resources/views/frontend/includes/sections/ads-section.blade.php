@php
    $content = explode('_', $properties['content']);
    $type = $properties['layout'];
    $option_settings = getThemeOption('google_adsense', getActiveTheme()->id);
    $adsense_list = !empty($option_settings['adsense_list']) ? json_decode($option_settings['adsense_list'], true) : null;
@endphp
<div class="ud-ad" id="{{ $type . '_' . $id }}">
    @foreach ($content as $key => $value)
        @php
            $img = $key + 1 . '_' . $value . '_image';
            $url = $key + 1 . '_' . $value . '_url';
            $adsense = $key + 1 . '_' . $value . '_google_adsense';
        @endphp
        <div style="grid-column: span {{ (int) $value ?: 12 }}">
            @if (!empty($properties[$adsense]) && isset($adsense_list) && findAdsense($properties[$adsense], $adsense_list))
                {!! findAdsense($properties[$adsense], $adsense_list) !!}
            @elseif (!empty($properties[$img]))
                <a href="{{ $properties[$url] ?? '#' }}" aria-label="{{ front_translate('Advertisement') }}">
                    <img src="{{ getFilePath($properties[$img]) }}" alt="{{ front_translate('Advertisement') }}" loading="lazy">
                </a>
            @endif
        </div>
    @endforeach
</div>
