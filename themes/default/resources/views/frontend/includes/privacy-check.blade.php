@php
    $tlpage = Core\Models\TlPage::where('id', $subscribe['privacy_policy_page'])
        ->select(['id', 'permalink', 'title'])
        ->first();
    $parentUrl = isset($tlpage) ? getParentUrl($tlpage) : '';
@endphp
<p class="checkbox-cover">
    <label class="ud-check">
        <input type="checkbox">
        <span>{{ front_translate("I've read and accept the") }}
            @if (isset($tlpage))
                <a href="{{ route('theme.default.viewPage', ['permalink' => $parentUrl . $tlpage->permalink]) }}">{{ $tlpage->translation('title', getFrontLocale()) }}</a>
            @endif
        </span>
    </label>
</p>
