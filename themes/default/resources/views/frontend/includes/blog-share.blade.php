@php
    $share_icons = Core\Models\BlogShareOption::where('status', config('settings.general_status.active'))->get()->toArray();
@endphp
@if (count($share_icons))
    <div class="ud-share">
        <span class="ud-share__label">{{ front_translate('Share this guide') }}</span>
        @foreach ($share_icons as $value)
            @isset($blog_shares[$value['network']])
                <a href="{{ $blog_shares[$value['network']] }}" target="_blank" rel="noopener"
                    aria-label="{{ front_translate('Share on') }} {{ $value['network_name'] }}">{!! $value['icon'] !!}</a>
            @endisset
        @endforeach
    </div>
@endif
