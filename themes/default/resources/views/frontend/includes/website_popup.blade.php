@php
    $website_popup = getThemeOption('website_popup', getActiveTheme()->id);
    $is_privacy = isset($subscribe['privacy_policy']) && $subscribe['privacy_policy'] == 1 && isset($subscribe['privacy_policy_page']);
@endphp
@if (isset($website_popup['website_popup_status']) && $website_popup['website_popup_status'] == 1)
    <div class="modal fade" id="popupModal" tabindex="-1" aria-label="{{ front_translate('Announcement') }}" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content position-relative">
                <button type="button" class="modal-close" data-bs-dismiss="modal" aria-label="{{ front_translate('Close') }}">
                    <span aria-hidden="true">&times;</span>
                </button>
                <div class="modal-body p-0">
                    <div class="ud-prose" style="font-size:16px">
                        {!! $website_popup['website_popup_content'] ?? '' !!}
                    </div>
                    @if (isset($website_popup['website_popup_subscribe_status']) && $website_popup['website_popup_subscribe_status'] == 1)
                        <div class="newsletter" style="margin-top:18px">
                            <form action="javascript:void(0);" class="newsletterForm">
                                <label for="ud-popup-email" class="ud-visually-hidden">{{ front_translate('Email address') }}</label>
                                <input class="ud-input" type="email" id="ud-popup-email" name="email" autocomplete="email"
                                    placeholder="{{ front_translate('Your email address') }}" required>
                                @if ($is_privacy)
                                    @include('theme/default::frontend.includes.privacy-check', ['subscribe' => $subscribe])
                                @endif
                                <button type="submit" class="ud-btn ud-btn--ink" style="width:100%">{{ front_translate('Subscribe') }}</button>
                            </form>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endif
