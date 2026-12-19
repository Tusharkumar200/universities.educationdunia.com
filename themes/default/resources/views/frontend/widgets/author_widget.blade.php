@php
    $social_options = getThemeOption('social', getActiveTheme()->id);
    $socials = !empty($social_options['social_field']) ? json_decode($social_options['social_field']) : null;
    $author_fields = getSidebarWidgetValues($sidebar_has_widget, getFrontLocale());
    $author_id = $author_fields['author_id'] ?? null;
    $author = \Core\Models\User::with('info:*')->where('id', $author_id)->first();
    $author_name = $author->name ?? '';
    $author_image = $author->image ?? null;
    $author_short_desc = $author->info->bio ?? '';
    $socials = isset($author->info->custom_social) && $author->info->custom_social != 0 && isset($author->info->social)
        ? json_decode($author->info->social)
        : $socials;
@endphp
<div class="ud-widget ud-widget--boxed ud-about widget-about">
    @if ($author_image)
        <img src="{{ getFilePath($author_image) }}" alt="" loading="lazy" width="96" height="96">
    @endif
    <span class="ud-about__name">{{ $author_name }}</span>
    @if (!empty($socials))
        <div class="ud-social">
            @foreach ($socials as $social)
                @if ($social->social_icon != '')
                    @php
                        $s_url = $social->social_icon_url;
                        if ($s_url === '' || $s_url === '/') { $s_url = url('/') . $s_url; }
                    @endphp
                    <a href="{{ $s_url }}" target="_blank" rel="noopener" aria-label="{{ ucfirst(str_replace('fa-', '', $social->social_icon)) }}"><i class="fa {{ $social->social_icon }}" aria-hidden="true"></i></a>
                @endif
            @endforeach
        </div>
    @endif
    @if ($author_short_desc)
        <p>{{ front_translate($author_short_desc) }}</p>
    @endif
</div>
