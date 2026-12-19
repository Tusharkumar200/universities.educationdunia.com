{{-- Admission enquiry form (lead capture, served by form.distanceeducationportal.com — unchanged from the old site) --}}
@php
    $lead_variant = $variant ?? 'article';
    $lead_title = $title ?? front_translate('Get free admission guidance');
    $lead_sub = $sub ?? front_translate('Share your details and a counsellor will call you about eligibility, fees and the application process.');
    $lead_src = 'https://form.distanceeducationportal.com/?source=' . rawurlencode('Education Dunia')
        . '&UTM_source=EDlaststparagraph&title=EDlaststparagraph&referer_link=' . urlencode(request()->fullUrl());
@endphp
<section class="ud-lead {{ $lead_variant == 'aside' ? 'ud-lead--aside' : '' }}" id="{{ $lead_variant == 'aside' ? 'enquiry-aside' : 'enquiry' }}" aria-label="{{ $lead_title }}">
    <div class="ud-lead__head">
        <span class="ud-lead__icon" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 10 12 5 2 10l10 5 10-5z"/><path d="M6 12v5c3 2 9 2 12 0v-5"/></svg>
        </span>
        <div>
            <h2 class="ud-lead__title">{{ $lead_title }}</h2>
            @if ($lead_variant != 'aside')
                <p class="ud-lead__sub">{{ $lead_sub }}</p>
            @endif
        </div>
    </div>
    <iframe src="{{ $lead_src }}" title="{{ $lead_title }}" loading="{{ $lead_variant == 'aside' ? 'lazy' : 'eager' }}" scrolling="no"></iframe>
</section>
