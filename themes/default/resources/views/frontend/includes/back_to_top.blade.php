@if (isset($back_to_top['back_to_top_button']) && $back_to_top['back_to_top_button'] == 1)
    <button type="button" class="back-to-top" aria-label="{{ front_translate('Back to top') }}">
        @if (isset($back_to_top['custom_back_to_top_button']) && $back_to_top['custom_back_to_top_button'] == 1 && !empty($back_to_top['custom_back_to_top_button_icon']))
            <i class="fa {{ $back_to_top['custom_back_to_top_button_icon'] }}" aria-hidden="true"></i>
        @else
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 19V5M5 12l7-7 7 7"/></svg>
        @endif
    </button>
@endif
