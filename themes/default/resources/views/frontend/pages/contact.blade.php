@php
    $generalSettings = getGeneralSettingsDetails();
    $active_theme = getActiveTheme();
    $contact_option = getThemeOption('contact', $active_theme->id);
    $breadcrumb_title = front_translate('Contact');
    $title = front_translate('Contact us');
    $subtitle = front_translate('Spotted outdated information, or have a question about a university we cover? Send us a message and we will reply by email.');
    $name_placeholder = front_translate('Your name');
    $email_placeholder = front_translate('Your email');
    $subject_placeholder = front_translate('Subject');
    $message_placeholder = front_translate('Your message');
    $btn_text = front_translate('Send message');
    $image_path = false;

    if (isset($contact_option['custom_contact_style']) && $contact_option['custom_contact_style'] == 1) {
        $title = !empty($contact_option['contact_title']) ? front_translate($contact_option['contact_title']) : $title;
        $subtitle = !empty($contact_option['contact_subtitle']) ? front_translate($contact_option['contact_subtitle']) : $subtitle;
        $name_placeholder = !empty($contact_option['contact_name_placeholder']) ? front_translate($contact_option['contact_name_placeholder']) : $name_placeholder;
        $email_placeholder = !empty($contact_option['contact_email_placeholder']) ? front_translate($contact_option['contact_email_placeholder']) : $email_placeholder;
        $subject_placeholder = !empty($contact_option['contact_subject_placeholder']) ? front_translate($contact_option['contact_subject_placeholder']) : $subject_placeholder;
        $message_placeholder = !empty($contact_option['contact_message_placeholder']) ? front_translate($contact_option['contact_message_placeholder']) : $message_placeholder;
        $btn_text = !empty($contact_option['contact_button_text']) ? front_translate($contact_option['contact_button_text']) : $btn_text;
        if (isset($contact_option['contact_image_show']) && $contact_option['contact_image_show'] == 1 && !empty($contact_option['custom_contact_image'])) {
            $image_path = getFilePath($contact_option['custom_contact_image']);
        }
    }

    $page_options = themeOptionToCss('page', $active_theme->id);
    $is_breadcrumb = true;
    if (isset($page_options['condition']['custom_page_c']) && $page_options['condition']['custom_page_c'] == '1') {
        $is_breadcrumb = isset($page_options['condition']['breadcrumb_hide_show_c']) && $page_options['condition']['breadcrumb_hide_show_c'] == '1';
    }
@endphp
@extends('theme/default::frontend.layout.master')

@section('seo')
    <title>{{ $breadcrumb_title }} | {{ $generalSettings['system_name'] ?? '' }}</title>
    <meta name="title" content="{{ front_translate('Contact') }}">
    <meta name="description" content="{{ $generalSettings['site_meta_description'] }}">
    <meta name="keywords" content="{{ $generalSettings['site_meta_keywords'] }}">
    <meta property="og:type" content="website">
    <meta property="og:title" content="{{ $breadcrumb_title }}">
    <meta property="og:description" content="{{ $generalSettings['site_meta_description'] }}">
    <meta name="twitter:card" content="summary">
    <meta name="twitter:title" content="{{ $breadcrumb_title }}">
    <meta name="twitter:description" content="{{ $generalSettings['site_meta_description'] }}">
    <meta name="twitter:image" content="{{ getFilePath($generalSettings['site_meta_image']) }}">
    <meta property="og:image" content="{{ getFilePath($generalSettings['site_meta_image']) }}">
@endsection

@section('content')
    @include('theme/default::frontend.includes.page-header', [
        'title' => $title,
        'sub' => $subtitle,
        'crumbs' => [[front_translate('Home'), route('theme.default.home')], [$breadcrumb_title, null]],
        'is_breadcrumb' => $is_breadcrumb,
    ])

    <div class="ud-main">
        <div class="ud-wrap ud-layout">
            <div>
                @if ($image_path)
                    <figure class="ud-article__media"><img src="{{ $image_path }}" alt=""></figure>
                @endif
                <form class="ud-form my-contact-form" action="{{ route('theme.default.send.message') }}" method="post" novalidate>
                    @csrf
                    <div class="ud-form__row">
                        <div>
                            <label for="c-name">{{ $name_placeholder }}</label>
                            <input type="text" id="c-name" name="name" value="{{ old('name') }}" autocomplete="name" required
                                @if ($errors->has('name')) aria-invalid="true" aria-describedby="c-name-err" @endif>
                            @if ($errors->has('name'))
                                <p class="ud-field-error" id="c-name-err">{{ $errors->first('name') }}</p>
                            @endif
                        </div>
                        <div>
                            <label for="c-email">{{ $email_placeholder }}</label>
                            <input type="email" id="c-email" name="email" value="{{ old('email') }}" autocomplete="email" required
                                @if ($errors->has('email')) aria-invalid="true" aria-describedby="c-email-err" @endif>
                            @if ($errors->has('email'))
                                <p class="ud-field-error" id="c-email-err">{{ $errors->first('email') }}</p>
                            @endif
                        </div>
                    </div>
                    <label for="c-subject">{{ $subject_placeholder }}</label>
                    <input type="text" id="c-subject" name="subject" value="{{ old('subject') }}" required
                        @if ($errors->has('subject')) aria-invalid="true" aria-describedby="c-subject-err" @endif>
                    @if ($errors->has('subject'))
                        <p class="ud-field-error" id="c-subject-err">{{ $errors->first('subject') }}</p>
                    @endif
                    <label for="c-message">{{ $message_placeholder }}</label>
                    <textarea id="c-message" name="message" required
                        @if ($errors->has('message')) aria-invalid="true" aria-describedby="c-message-err" @endif>{{ old('message') }}</textarea>
                    @if ($errors->has('message'))
                        <p class="ud-field-error" id="c-message-err">{{ $errors->first('message') }}</p>
                    @endif
                    <button type="submit" class="ud-btn ud-btn--ink">{{ $btn_text }}</button>
                </form>
            </div>
            <aside class="ud-aside">
                @include('theme/default::frontend.includes.lead-form', [
                    'variant' => 'aside',
                    'title' => front_translate('Looking for admission help instead?'),
                ])
            </aside>
        </div>
    </div>
@endsection
