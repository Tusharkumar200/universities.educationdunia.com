@php
    $option_settings = getThemeOption('google_adsense', getActiveTheme()->id);
    $adsense_list = !empty($option_settings['adsense_list']) ? json_decode($option_settings['adsense_list'], true) : null;
    $widget_content = getSidebarWidgetValues($sidebar_has_widget, getFrontLocale());
    $ads_url = $widget_content['ads_url'] ?? '/';
    $ads_image = $widget_content['ads_image'] ?? '';
@endphp
@if (isset($widget_content['ad_id']))
    @php $selected_ad = Core\Models\CustomAd::find($widget_content['ad_id']); @endphp
    @if ($selected_ad != null && $selected_ad->isActive())
        @php
            $size_array = explode('x', $selected_ad->size);
            $width = $size_array[0] ?? 300;
            $height = $size_array[1] ?? 250;
        @endphp
        <div class="ud-widget ud-widget-ad ad-widget">
            @if ($selected_ad->type == 'iframe')
                <iframe src="{{ $selected_ad->content }}" title="{{ front_translate('Advertisement') }}"
                    style="width:100%;max-width:{{ $width }}px;height:{{ $height }}px;border:none;"
                    class="ads-sense-ad ad-clicker" data-id="{{ $selected_ad->id }}" allowfullscreen loading="lazy"></iframe>
            @endif
            @if ($selected_ad->type == 'image')
                <a href="{{ $selected_ad->url }}" class="ads-sense-ad ad-clicker" data-id="{{ $selected_ad->id }}" target="_blank" rel="noopener sponsored">
                    <img src="{{ getFilePath($selected_ad->content) }}" alt="{{ front_translate('Advertisement') }}" loading="lazy">
                </a>
            @endif
            @if ($selected_ad->type == 'adsense')
                <div class="ads-sense-ad ad-clicker" data-id="{{ $selected_ad->id }}">{!! $selected_ad->content !!}</div>
            @endif
        </div>
    @endif
@else
    <div class="ud-widget ud-widget-ad widget-ad">
        @if (!empty($get_ads_fields['google_adsence_sidebar']) && isset($adsense_list) && findAdsense($get_ads_fields['google_adsence_sidebar'], $adsense_list))
            {!! findAdsense($get_ads_fields['google_adsence_sidebar'], $adsense_list) !!}
        @elseif ($ads_image)
            <a href="{{ $ads_url }}" aria-label="{{ front_translate('Advertisement') }}"><img src="{{ getFilePath($ads_image) }}" alt="{{ front_translate('Advertisement') }}" loading="lazy"></a>
        @endif
    </div>
@endif
