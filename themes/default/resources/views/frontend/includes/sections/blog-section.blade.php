@include('theme/default::frontend.includes.ud-helpers')
@php
    $type = $properties['layout'];
    $limit = $properties['number_of_blogs'] ?? 4;
    switch ($type) {
        case 'new_blog':
            $blogs = frontendSidebarRecentBlogs($limit);
            $more = route('theme.default.allBlog');
            break;
        case 'featured_blog':
            $blogs = frontendSidebarFeaturedBlogs($limit);
            $more = route('theme.default.blogByFeatured');
            break;
        case 'most_viewed_blog':
            $blogs = mostViewedBlogs($limit);
            $more = null;
            break;
        case 'trending_blog':
            $blogs = mostPopularBlogs($limit);
            $more = null;
            break;
        case 'category_wise':
            $blogs = blogsByCategory($properties['category'], $limit);
            $cat_model = Core\Models\TlBlogCategory::find($properties['category']);
            $more = $cat_model ? route('theme.default.blogByCategory', $cat_model->permalink) : null;
            break;
        default:
            $blogs = [];
            $more = null;
            break;
    }
    $style = $properties['post_style'] ?? 's_one';
    $ud_cols = udGridCols($properties['blog_colum'] ?? 'col-12');
@endphp

@if (count($blogs))
    <section class="ud-section" id="{{ $type . '_' . $id }}" aria-labelledby="ud-sec-{{ $id }}">
        <div class="ud-section__head">
            <h2 class="ud-section__title" id="ud-sec-{{ $id }}">{{ front_translate($properties['title'] ?? '') }}</h2>
            @if ($more)
                <a class="ud-section__more" href="{{ $more }}">{{ front_translate('See all') }}</a>
            @endif
        </div>
        <div class="ud-grid ud-grid--{{ $style == 's_one' ? 1 : $ud_cols }}">
            @foreach ($blogs as $blog)
                @includeIf('theme/default::frontend.includes.blog-styles.' . $style, [
                    'blog_excerpt' => 140,
                    'read_more' => isset($properties['btn_title']) ? front_translate($properties['btn_title']) : front_translate('Read the guide'),
                    'blog' => $blog,
                ])
            @endforeach
        </div>
    </section>
@endif
