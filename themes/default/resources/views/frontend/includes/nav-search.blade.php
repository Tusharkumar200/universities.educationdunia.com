<div class="ud-search" id="ud-search" role="dialog" aria-modal="true" aria-label="{{ front_translate('Search guides') }}" aria-hidden="true">
    <div class="ud-search__panel">
        <form data-ud-search="{{ route('theme.default.blogBySearch', 'searchText') }}" role="search">
            <label class="ud-search__label" for="ud-search-input">{{ front_translate('Search a university, college, course or result') }}</label>
            <div class="ud-searchfield">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
                <input type="search" id="ud-search-input" class="search-text" autocomplete="off"
                    placeholder="{{ front_translate('e.g. Delhi University admission') }}">
                <button type="submit" class="ud-btn ud-btn--ink">{{ front_translate('Search') }}</button>
            </div>
        </form>
        <div style="text-align:right;margin-top:12px">
            <button type="button" class="ud-btn ud-btn--ghost" data-ud-search-close>{{ front_translate('Close') }}</button>
        </div>
    </div>
</div>
