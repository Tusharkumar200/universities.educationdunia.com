@php
    $newsletter_fields = getSidebarWidgetValues($sidebar_has_widget, getFrontLocale());
    $widget_title = $newsletter_fields['widget_title'] ?? '';
    $newsletter_short_desc = $newsletter_fields['newsletter_short_desc'] ?? '';
    $email_placeholder = !empty($newsletter_fields['email_placeholder']) ? $newsletter_fields['email_placeholder'] : front_translate('Your email address');
    $button_text = !empty($newsletter_fields['button_text']) ? $newsletter_fields['button_text'] : front_translate('Subscribe');
    $subscribe = getThemeOption('subscribe', getActiveTheme()->id);
    $is_privacy = isset($subscribe['privacy_policy']) && $subscribe['privacy_policy'] == 1 && isset($subscribe['privacy_policy_page']);
    $nl_id = 'ud-nl-' . $sidebar_has_widget;
@endphp
<div class="ud-widget ud-widget--boxed widget-newsletter">
    @if ($widget_title)
        <h2 class="ud-widget__title">{{ $widget_title }}</h2>
    @endif
    @if ($newsletter_short_desc)
        <p style="color:var(--muted);font-size:15px">{{ $newsletter_short_desc }}</p>
    @endif
    <div class="newsletter">
        <form action="javascript:void(0);" method="post" class="newsletterForm">
            @csrf
            <label for="{{ $nl_id }}" class="ud-visually-hidden">{{ front_translate('Email address') }}</label>
            <input type="email" class="ud-input" id="{{ $nl_id }}" name="email" autocomplete="email" placeholder="{{ $email_placeholder }}" required>
            @if ($is_privacy)
                @include('theme/default::frontend.includes.privacy-check', ['subscribe' => $subscribe])
            @endif
            <button type="submit" class="ud-btn ud-btn--ink" style="width:100%">{{ $button_text }}</button>
        </form>
    </div>
</div>
