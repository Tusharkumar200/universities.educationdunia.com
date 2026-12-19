@php
    // Single blog options (same as before)
    $active_theme = getActiveTheme();
    $single_blog_page = getThemeOption('single_blog_page', $active_theme->id);
    $rtl = getActiveFrontLangRTL();

    $single_blog_page_layout = 'single_blog_page_layout3';
    $is_author = true;
    $is_date = true;
    $is_reading_time = true;
    $is_category = true;
    $is_tags = true;
    $is_comments = true;
    $is_blog_share = true;
    $is_biography = true;
    $is_related = true;
    $related_title = front_translate('Related guides');
    $related_count = 3;

    if (isset($single_blog_page['custom_single_blog_style']) && $single_blog_page['custom_single_blog_style'] == 1) {
        if (!empty($single_blog_page['single_blog_page_layout'])) {
            $single_blog_page_layout = $single_blog_page['single_blog_page_layout'];
        }
        if (isset($single_blog_page['related_blogs']) && $single_blog_page['related_blogs'] == 1) {
            $related_title = !empty($single_blog_page['section_title']) ? front_translate($single_blog_page['section_title']) : $related_title;
            $related_count = !empty($single_blog_page['blog_count']) ? $single_blog_page['blog_count'] : 3;
        } else {
            $is_related = false;
        }
        $is_author = isset($single_blog_page['author']) && $single_blog_page['author'] == 1;
        $is_date = isset($single_blog_page['date']) && $single_blog_page['date'] == 1;
        $is_reading_time = isset($single_blog_page['reading_time']) && $single_blog_page['reading_time'] == 1;
        $is_category = isset($single_blog_page['category']) && $single_blog_page['category'] == 1;
        $is_tags = isset($single_blog_page['tags']) && $single_blog_page['tags'] == 1;
        $is_comments = isset($single_blog_page['comments']) && $single_blog_page['comments'] == 1;
        $is_blog_share = isset($single_blog_page['blog_share']) && $single_blog_page['blog_share'] == 1;
        $is_biography = isset($single_blog_page['biography_info']) && $single_blog_page['biography_info'] == 1;
    }

    $page_options = themeOptionToCss('page', $active_theme->id);
    $is_breadcrumb = true;
    if (isset($page_options['condition']['custom_page_c']) && $page_options['condition']['custom_page_c'] == '1') {
        $is_breadcrumb = isset($page_options['condition']['breadcrumb_hide_show_c']) && $page_options['condition']['breadcrumb_hide_show_c'] == '1';
    }

    $blog_name = $blog->name;
    $blog_content = $blog->content;

    // Author box data
    $social_options = getThemeOption('social', $active_theme->id);
    $socials = !empty($social_options['social_field']) ? json_decode($social_options['social_field']) : null;
    $author = \Core\Models\User::with('info:*')->where('id', $blog->user_id)->first();
    $author_name = $author->name ?? '';
    $author_image = $author->image ?? null;
    $author_short_desc = $author->info->bio ?? '';
    $socials = isset($author->info->custom_social) && $author->info->custom_social != 0 && isset($author->info->social)
        ? json_decode($author->info->social)
        : $socials;
    $author_slug = str_replace(' ', '-', strtolower($author_name));

    $layout_class = $single_blog_page_layout == 'single_blog_page_layout1' ? 'ud-layout--full' : ($single_blog_page_layout == 'single_blog_page_layout2' ? 'ud-layout--left' : '');
    $first_cat = count($blog->blog_category) ? $blog->blog_category[0] : null;
@endphp
@extends('theme/default::frontend.layout.master')

@section('seo')
    <title>{{ $blog_name }}</title>
    <meta name="title" content="{{ $blog->meta_title }}">
    <meta name="description" content="{{ $blog->meta_description }}">
    <meta name="keywords" content="{{ getGeneralSetting('site_meta_keywords') }}">
    <meta property="og:type" content="article">
    <meta property="og:title" content="{{ $blog->meta_title }}">
    <meta property="og:description" content="{{ $blog->meta_description }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $blog->meta_title }}">
    <meta name="twitter:description" content="{{ $blog->meta_description }}">
    <meta name="twitter:image" content="{{ $blog->meta_image ? getFilePath($blog->meta_image) : '' }}">
    <meta property="og:image" content="{{ $blog->meta_image ? getFilePath($blog->meta_image) : '' }}">
    <meta property="og:image:width" content="1200">
    <script type="application/ld+json">
        {!! json_encode([
            '@context' => 'https://schema.org',
            '@type' => 'Article',
            'headline' => $blog_name,
            'description' => $blog->meta_description,
            'datePublished' => getFormatedDateTime($blog->publish_at, 'c'),
            'author' => ['@type' => 'Person', 'name' => $author_name],
            'image' => $blog->image ? getFilePath($blog->image) : null,
            'mainEntityOfPage' => url()->current(),
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
    </script>
@endsection

@section('custom-css')
    @if ($blog->formate === 'video')
        <link href="https://vjs.zencdn.net/8.0.4/video-js.css" rel="stylesheet" />
    @endif
@endsection

@section('content')
    <div class="ud-main" style="padding-top:32px">
        <div class="ud-wrap ud-layout {{ $layout_class }}">
            <article class="ud-article post-details-cover @if ($blog->formate === 'gallery') post-has-slide-thumb @endif">
                <header class="ud-article__head">
                    @if ($is_breadcrumb)
                        <nav aria-label="{{ front_translate('Breadcrumb') }}">
                            <ol class="ud-crumbs">
                                <li><a href="{{ route('theme.default.home') }}">{{ front_translate('Home') }}</a></li>
                                <li><a href="{{ route('theme.default.allBlog') }}">{{ front_translate('Guides') }}</a></li>
                                @if ($first_cat)
                                    <li><a href="{{ route('theme.default.blogByCategory', $first_cat->permalink) }}">{{ $first_cat->name }}</a></li>
                                @endif
                            </ol>
                        </nav>
                    @endif

                    @if ($is_category)
                        <div class="ud-article__cats">
                            @if ($blog->is_featured == 1)
                                <a class="ud-chip ud-chip--featured" href="{{ route('theme.default.blogByFeatured') }}">{{ front_translate('Featured') }}</a>
                            @endif
                            @foreach ($blog->blog_category as $cat)
                                <a class="ud-chip" href="{{ route('theme.default.blogByCategory', $cat->permalink) }}">{{ $cat->name }}</a>
                            @endforeach
                        </div>
                    @endif

                    <h1 class="ud-article__title">{{ $blog_name }}</h1>

                    <ul class="ud-meta">
                        @if ($is_author && $author_name)
                            <li class="ud-meta__author">
                                @if ($author_image)
                                    <img src="{{ getImageVariation($author_image, 'small') }}" alt="" width="28" height="28">
                                @endif
                                <a href="{{ route('theme.default.blogByAuthor', $author_slug) }}">{{ $author_name }}</a>
                            </li>
                        @endif
                        @if ($is_date)
                            <li>
                                <a href="{{ route('theme.default.blogByDate', getFormatedDateTime($blog->publish_at, 'Y/m/d')) }}">
                                    {{ front_translate('Updated') }}
                                    <time datetime="{{ getFormatedDateTime($blog->publish_at, 'Y-m-d') }}">{{ getFormatedDateTime($blog->publish_at, 'd M Y') }}</time>
                                </a>
                            </li>
                        @endif
                        @if ($is_reading_time && $blog->reading_time)
                            <li>{{ $blog->reading_time }}</li>
                        @endif
                        @if ($is_comments)
                            <li>
                                <a href="#comments">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M21 12a8 8 0 0 1-11.6 7.1L4 20l1-4.6A8 8 0 1 1 21 12z"/></svg><span id="meta_comment_count">{{ $blog->allblog_comment_count }}</span>
                                    <span class="ud-visually-hidden">{{ front_translate('comments') }}</span>
                                </a>
                            </li>
                        @endif
                    </ul>
                </header>

                {{-- Media by post format --}}
                @if ($blog->formate === 'standard' && $blog->image != null)
                    <figure class="ud-article__media post-thumb">
                        <img src="{{ getFilePath($blog->image) }}" alt="{{ $blog_name }}" fetchpriority="high">
                    </figure>
                @endif
                @if ($blog->formate === 'gallery' && $blog->gallery_images != null)
                    @php
                        $images = explode(',', $blog->gallery_images);
                        if ($blog->image != null) {
                            $images[] = $blog->image;
                        }
                    @endphp
                    <div class="ud-article__media post-thumb owl-carousel" style="position:relative">
                        @foreach (array_reverse($images) as $value)
                            <img src="{{ getFilePath($value) }}" alt="{{ $blog_name }}" loading="lazy">
                        @endforeach
                    </div>
                @endif
                @if ($blog->formate === 'audio')
                    @if ($blog->audio_file_type == 'sound_cloud')
                        <div class="ud-article__media">{!! $blog->audio_file !!}</div>
                    @endif
                    @if ($blog->audio_file_type == 'file' && $blog->audio_file != null)
                        <div class="ud-article__media ud-player" style="background-image:url({{ getFilePath($blog->image) }})">
                            <audio controls>
                                <source src="{{ getFilePath($blog->audio_file) }}" type="audio/mpeg">
                            </audio>
                        </div>
                    @endif
                @endif
                @if ($blog->formate === 'video')
                    <div class="ud-article__media">
                        <video id="youtube-player" class="video-js vjs-default-skin vjs-big-play-centered" controls height="360"
                            data-setup='{"fluid": true, "techOrder": ["youtube"], "sources": [{ "src": "{{ $blog->video_link }}", "type": "video/youtube" }], "youtube": {"iv_load_policy": 3, "modestbranding": 1, "rel": 0, "showinfo": 0}}'
                            poster="{{ getFilePath($blog->image) }}"></video>
                    </div>
                @endif

                {{-- Admission enquiry form. Without JS it sits here; with JS it moves below the guide's introduction. --}}
                @include('theme/default::frontend.includes.lead-form', [
                    'title' => $first_cat && stripos($first_cat->name, 'result') !== false
                        ? front_translate('Planning your next admission? Get free guidance')
                        : front_translate('Get free guidance for this admission'),
                ])

                @if ($blog->visibility == 'password')
                    <section class="ud-gate" id="password_box">
                        <h3>{{ front_translate('This guide is password protected. Enter the password to read it.') }}</h3>
                        <form action="javascript:void(0)" id="blog_password_form">
                            <input type="hidden" name="permalink" value="{{ $blog->permalink }}">
                            <label for="password" class="ud-visually-hidden">{{ front_translate('Guide password') }}</label>
                            <input type="password" class="ud-input" id="password" name="password"
                                placeholder="{{ front_translate('Enter password and press Enter') }}">
                        </form>
                        <span class="text-danger" id="password_message"></span>
                    </section>
                    <div class="ud-prose post-content-cover" id="blog_content"></div>
                @else
                    <div class="ud-prose post-content-cover" id="blog_content">
                        {!! xss_clean($blog_content) !!}
                    </div>
                @endif

                @if ($is_tags && isset($blog->tag))
                    @php
                        $tag_ids = array_filter(explode(',', $blog->tag));
                        $blog_tags = Core\Models\TlBlogTag::whereIn('id', $tag_ids)->where('is_publish', 1)->get();
                    @endphp
                    @if (count($blog_tags))
                        <div class="ud-tags post-all-tags">
                            <span class="ud-tags__label">{{ front_translate('Tags') }}</span>
                            @foreach ($blog_tags as $tag)
                                <a class="ud-chip" href="{{ route('theme.default.blogByTag', $tag->permalink) }}">{{ $tag->translation('name', getFrontLocale()) }}</a>
                            @endforeach
                        </div>
                    @endif
                @endif

                @if ($is_blog_share)
                    @include('theme/default::frontend.includes.blog-share', ['blog_shares' => $blog_shares])
                @endif

                @if ($is_biography && $author_name)
                    <div class="ud-author post-about-author-box">
                        @if ($author_image)
                            <img src="{{ getFilePath($author_image) }}" alt="" loading="lazy" width="84" height="84">
                        @endif
                        <div>
                            <h2 class="ud-author__name"><a href="{{ route('theme.default.blogByAuthor', $author_slug) }}">{{ $author_name }}</a></h2>
                            @if ($author_short_desc)
                                <p>{{ front_translate($author_short_desc) }}</p>
                            @endif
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
                        </div>
                    </div>
                @endif

                <div class="ud-cta-strip">
                    <p>{{ front_translate('Still unsure about eligibility, fees or the last date?') }}</p>
                    <a class="ud-btn ud-btn--marigold" href="#enquiry">{{ front_translate('Ask a counsellor') }}</a>
                </div>

                {{-- Comments (loaded over AJAX) --}}
                <section id="comments" class="ud-comments" aria-label="{{ front_translate('Comments') }}">
                    <div class="comments_section">
                        <div id="blog_comment"></div>
                        @php
                            $comment_setting = commentFormSettings();
                            $comment_close = commentClose($blog->publish_at);
                        @endphp
                        @if ($comment_setting['default_comment_status'] == '1')
                            @if ($comment_setting['close_comments_for_old_blogs'] == '1' && $comment_close == true)
                                <p class="ud-note">{{ front_translate('Comments are closed for this guide.') }}</p>
                            @elseif ($comment_setting['comment_registration'] == '1' && !Auth::user())
                                <div class="ud-comment-form" id="comment-form">
                                    <p style="margin:0">{{ front_translate('Log in to leave a comment.') }}
                                        <a href="{{ route('core.login') }}" style="font-weight:600">{{ front_translate('Log in') }}</a>
                                    </p>
                                </div>
                            @else
                                <div class="ud-comment-form ud-form" id="comment-box">
                                    <h3 id="comment-form-title">{{ front_translate('Ask a question or leave a comment') }}</h3>
                                    <a href="javascript:void(0)" id="cancel_comment" class="d-none">{{ front_translate('Cancel reply') }}</a>
                                    <form action="javascript:void(0)" class="comment-form">
                                        <input type="hidden" name="blog_permalink" id="blog_permalink" value="{{ $blog->permalink }}">
                                        <input type="hidden" name="parent" id="parent_comment" value="">
                                        @if (Auth::user())
                                            <input type="hidden" name="user_id" value="{{ Auth::user()->id }}">
                                        @else
                                            <div class="ud-form__row">
                                                <div>
                                                    <label for="user_name">{{ front_translate('Name') }}</label>
                                                    <input type="text" name="user_name" id="user_name" autocomplete="name">
                                                </div>
                                                <div>
                                                    <label for="user_email">{{ front_translate('Email') }}</label>
                                                    <input type="email" name="user_email" id="user_email" autocomplete="email">
                                                </div>
                                            </div>
                                            <label for="user_website">{{ front_translate('Website (optional)') }}</label>
                                            <input type="text" name="user_website" id="user_website" autocomplete="url">
                                        @endif
                                        <label for="comment">{{ front_translate('Your comment') }}</label>
                                        <textarea name="comment" id="comment"></textarea>
                                        <button type="button" class="ud-btn ud-btn--ink" id="comment_submit">{{ front_translate('Post comment') }}</button>
                                    </form>
                                </div>
                            @endif
                        @endif
                    </div>
                </section>

                @if ($is_related)
                    @php $related_blogs = getRelatedBlogs($blog->permalink, $related_count); @endphp
                    @if (count($related_blogs))
                        <section class="ud-related ud-section" id="related-blogs" aria-labelledby="ud-related-title">
                            <div class="ud-section__head">
                                <h2 class="ud-section__title" id="ud-related-title">{{ $related_title }}</h2>
                            </div>
                            <div class="ud-grid ud-grid--3">
                                @foreach ($related_blogs as $related_blog)
                                    <article class="ud-card">
                                        @if (!empty($related_blog->image))
                                            <a class="ud-thumb" href="{{ route('theme.default.blog_details', $related_blog->permalink) }}" tabindex="-1" aria-hidden="true">
                                                <img src="{{ $related_blog->image }}" alt="" loading="lazy">
                                            </a>
                                        @endif
                                        <h3 class="ud-post-title"><a href="{{ route('theme.default.blog_details', $related_blog->permalink) }}">{{ $related_blog->name }}</a></h3>
                                    </article>
                                @endforeach
                            </div>
                        </section>
                    @endif
                @endif
            </article>

            @if ($single_blog_page_layout != 'single_blog_page_layout1')
                <aside class="ud-aside" aria-label="{{ front_translate('Sidebar') }}">
                    @includeIf('theme/default::frontend.includes.sidebar.sidebar', ['type' => 'blog_sidebar'])
                </aside>
            @endif
        </div>
    </div>
@endsection

@section('custom-js')
    @if ($blog->formate === 'video')
        <script src="https://vjs.zencdn.net/8.0.4/video.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/videojs-youtube/dist/Youtube.min.js"></script>
    @endif

    <script>
        (function($) {
            'use strict';
            let comment_section = '';
            let page = '{{ request()->page }}' || '';
            const permalink = @json($blog->permalink);
            const isProtected = @json($blog->visibility == 'password');

            // Move the enquiry form below the guide's introduction (before the 2nd heading)
            (function placeEnquiry() {
                const lead = document.getElementById('enquiry');
                const prose = document.getElementById('blog_content');
                if (!lead || !prose || isProtected) return;
                const heads = prose.querySelectorAll(':scope > h2, :scope > h3');
                const target = heads.length > 1 ? heads[1] : null;
                if (target) {
                    target.parentNode.insertBefore(lead, target);
                    lead.style.margin = '2em 0';
                }
            })();

            $(document).ready(function() {
                if (window.location.hash === '#comment') {
                    document.getElementById('comments').scrollIntoView({ behavior: 'smooth' });
                }

                commentLoad(page);

                if (isProtected) {
                    $('#blog_content').hide();
                    comment_section = $('.comments_section').detach();
                }

                let cookie_data = null;
                if (Cookies.get(permalink)) {
                    try { cookie_data = JSON.parse(Cookies.get(permalink)); } catch (e) {}
                }
                if (cookie_data != null && cookie_data.blog == permalink) {
                    let formData = $('#blog_password_form').serializeArray();
                    formData.push({ name: 'is_authenticate', value: 'true' });
                    getBlogContent(formData, comment_section);
                }

                // Gallery format
                $('.post-has-slide-thumb .owl-carousel').owlCarousel({
                    rtl: {{ $rtl ? 'true' : 'false' }},
                    items: 1,
                    autoplay: true,
                    loop: true,
                    nav: true,
                    navText: ['<span aria-hidden="true">&lsaquo;</span>', '<span aria-hidden="true">&rsaquo;</span>'],
                    dots: false,
                    mouseDrag: true
                });
            });

            $('#password').on('keypress', function(e) {
                if (e.which === 13) {
                    e.preventDefault();
                    let formData = $('#blog_password_form').serializeArray();
                    formData.push({ name: 'is_authenticate', value: 'false' });
                    getBlogContent(formData, comment_section);
                }
            });

            function commentLoad(page) {
                $.ajax({
                    type: 'post',
                    url: "{{ route('theme.default.comment.load') }}" + '?permalink=' + encodeURIComponent(permalink) + '&page=' + page,
                    success: function(res) {
                        if (res.success) {
                            $('#blog_comment').html(res.view);
                            if (page !== '') {
                                document.getElementById('comments').scrollIntoView({ behavior: 'smooth' });
                            }
                        } else {
                            toastr.error(res.error, "{{ front_translate('Error') }}");
                        }
                    },
                    error: function() {
                        toastr.error("{{ front_translate('Comments could not be loaded. Refresh the page to try again.') }}", "{{ front_translate('Error') }}");
                    }
                });
            }

            $(document).on('click', '#comment_submit', function() {
                let btn = $(this);
                btn.prop('disabled', true);
                createComment($('.comment-form').serializeArray(), $('#parent_comment').val(), page, btn);
            });

            function getBlogContent(formData, comment_section) {
                $.ajax({
                    type: 'post',
                    url: '{{ route('theme.default.password.load') }}',
                    data: formData,
                    success: function(res) {
                        if (res.success) {
                            $('#blog_content').show().html(res.content);
                            $('#password_box').remove();
                            if (comment_section != '') {
                                $('#comments').append(comment_section);
                                commentLoad(page);
                            }
                            Cookies.set(permalink, JSON.stringify({ blog: permalink }), {
                                expires: 1,
                                path: '{{ env('APP_URL') }}'
                            });
                        } else {
                            toastr.error(res.error, "{{ front_translate('Wrong password') }}");
                        }
                    },
                    error: function() {
                        toastr.error("{{ front_translate('Could not check the password. Try again.') }}", "{{ front_translate('Error') }}");
                    }
                });
            }

            function resetCommentForm() {
                $('#user_name, #user_email, #user_website, #comment').val('');
            }

            function createComment(formData, parent, page, btn) {
                $.ajax({
                    type: 'post',
                    url: '{{ route('theme.default.comment.create') }}',
                    data: formData,
                    success: function(res) {
                        if (res.success) {
                            toastr.success(res.success, "{{ front_translate('Comment posted') }}");
                            window.location = "{{ route('theme.default.blog_details', $blog->permalink) }}" + '?page=' + (parent === '' ? 1 : page);
                            return;
                        }
                        if (res.warning) {
                            resetCommentForm();
                            toastr.warning(res.warning, "{{ front_translate('Warning') }}");
                        }
                        if (res.pending) {
                            resetCommentForm();
                            toastr.info(res.pending, "{{ front_translate('Awaiting approval') }}");
                        }
                        if (res.error) {
                            toastr.error(res.error, "{{ front_translate('Comment not posted') }}");
                        }
                        btn.prop('disabled', false);
                    },
                    error: function() {
                        toastr.error("{{ front_translate('Comment not posted. Check the form and try again.') }}", "{{ front_translate('Error') }}");
                        btn.prop('disabled', false);
                    }
                });
            }

            $(document).on('click', '.reply-btn', function() {
                $('#comment-form-title').text("{{ front_translate('Reply to') }} " + $(this).data('username'));
                $('#cancel_comment').removeClass('d-none');
                $('#parent_comment').val($(this).data('id'));
                document.getElementById('comment-box').scrollIntoView({ behavior: 'smooth' });
                $('#comment').trigger('focus');
            });

            $(document).on('click', '#cancel_comment', function() {
                $('#comment-form-title').text("{{ front_translate('Ask a question or leave a comment') }}");
                $(this).addClass('d-none');
                $('#parent_comment').val('');
            });
        })(jQuery);
    </script>
@endsection
