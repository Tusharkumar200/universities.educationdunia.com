@php
    $category_fields = getSidebarWidgetValues($sidebar_has_widget, getFrontLocale());
    $title_placeholder = !empty($category_fields['title_placeholder']) ? $category_fields['title_placeholder'] : front_translate('Choose a category');
    $sidebarCategories = frontendSidebarCategories();
    $current_cat = request()->route('permalink');
@endphp
<div class="ud-widget ud-widget--boxed widget-select-category">
    <h2 class="ud-widget__title"><label for="category_field" style="margin:0">{{ front_translate('Browse by category') }}</label></h2>
    <div class="ud-select">
        <select name="category" id="category_field">
            <option value="">{{ $title_placeholder }}</option>
            @foreach ($sidebarCategories as $category)
                <option value="{{ $category->permalink }}" @selected($current_cat == $category->permalink)>{{ $category->name }}</option>
                @if (count($category->active_childs))
                    @include('theme/default::frontend.includes.blog_child_category', [
                        'child_category' => $category->active_childs,
                        'label' => 1,
                        'parent' => null,
                        'permalink' => true,
                        'active_childs' => true,
                    ])
                @endif
            @endforeach
        </select>
    </div>
</div>
