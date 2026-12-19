@php
    $subscribe_form = isset($subscribe['footer_subscribe_form']) && $subscribe['footer_subscribe_form'] == 1;
    $form_title = isset($subscribe['subscribe_form_title']) && $subscribe['subscribe_form_title'] != ''
        ? $subscribe['subscribe_form_title']
        : 'Get new admission and result updates by email';
    $placeholder = isset($subscribe['subscribe_form_placeholder']) && $subscribe['subscribe_form_placeholder'] != ''
        ? $subscribe['subscribe_form_placeholder']
        : 'Your email address';
    $button_text = isset($subscribe['subscribe_form_button_text']) && $subscribe['subscribe_form_button_text'] != ''
        ? $subscribe['subscribe_form_button_text']
        : 'Subscribe';
    $is_privacy = isset($subscribe['privacy_policy']) && $subscribe['privacy_policy'] == 1 && isset($subscribe['privacy_policy_page']);
@endphp
@if ($subscribe_form)
    <section class="ud-newsletter" aria-labelledby="ud-newsletter-title">
        <div class="ud-wrap ud-newsletter__grid">
            <h2 class="ud-newsletter__title" id="ud-newsletter-title">{{ front_translate($form_title) }}</h2>
            <div class="newsletter">
                <form action="javascript:void(0);" method="post" class="newsletterForm">
                    @csrf
                    <div class="ud-inline-form">
                        <label for="ud-footer-email" class="ud-visually-hidden">{{ front_translate('Email address') }}</label>
                        <input type="email" id="ud-footer-email" name="email" autocomplete="email"
                            placeholder="{{ front_translate($placeholder) }}" required>
                        <button type="submit" class="ud-btn ud-btn--ink">{{ front_translate($button_text) }}</button>
                    </div>
                    @if ($is_privacy)
                        @include('theme/default::frontend.includes.privacy-check', ['subscribe' => $subscribe])
                    @endif
                </form>
            </div>
        </div>
    </section>
@endif
