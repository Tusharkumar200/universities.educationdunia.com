@php
    $gdpr = getThemeOption('gdpr', getActiveTheme()->id);
@endphp
@if (isset($gdpr['gdpr_status']) && $gdpr['gdpr_status'] == 1)
    <div class="gdpr-box position-{{ $gdpr['gdpr_position_class'] ?? 'left' }}" role="region" aria-label="{{ front_translate('Cookie notice') }}">
        <div>{!! $gdpr['gdpr_message'] ?? '' !!}</div>
        <button type="button" class="ud-btn ud-btn--ink accept-cookie">{{ $gdpr['gdpr_btn_label'] ?? front_translate('Accept cookies') }}</button>
    </div>
@endif
