@if (isset($preloader['preloader_field']) && $preloader['preloader_field'] == 1)
    <div class="preloader" aria-hidden="true">
        @if (isset($preloader['preloader_style_type']) && $preloader['preloader_style_type'] == 'custom')
            @if (isset($preloader['custom_preloader_type']) && $preloader['custom_preloader_type'] == 'image' && isset($preloader['preloader_image']))
                <img src="{{ getFilePath($preloader['preloader_image']) }}" alt="" style="max-width:120px">
            @elseif (isset($preloader['custom_preloader_type']) && $preloader['custom_preloader_type'] == 'text' && isset($preloader['preloader_html']))
                {!! xss_clean($preloader['preloader_html']) !!}
            @else
                <div class="ud-loader"></div>
            @endif
        @else
            <div class="ud-loader"></div>
        @endif
    </div>
@endif
