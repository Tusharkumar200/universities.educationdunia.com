{{-- Returned by BlogController@loadBlogComment over AJAX --}}
@if (count($blog_comments) > 0)
    @php $comment_close = commentClose($blog->publish_at); @endphp

    <h2 class="ud-comments__title">{{ front_translate('Comments') }} (<span id="comment_count">{{ count($blog->allblogComment) }}</span>)</h2>
    <button class="ud-comments__toggle btn-comment" type="button" data-bs-toggle="collapse" data-bs-target="#commentToggle"
        aria-expanded="true" aria-controls="commentToggle">{{ front_translate('Show or hide comments') }}</button>

    <div class="collapse show" id="commentToggle">
        <ul class="ud-comment-list post-all-comments">
            @foreach ($blog_comments as $comment)
                @php
                    $author_image = $comment->user_type == 'admin' ? $comment->admin_user_image : null;
                    $author_name = $comment->user_type == 'admin' ? $comment->admin_user_name : $comment->user_name;
                    $count_child = count($comment->childs);
                    $avatar = isset($author_image)
                        ? getFilePath($author_image)
                        : ($comment_setting['show_avatars'] == 1 ? asset('/public/comment-author-image/' . $comment_setting['avatar_default'] . '.png') : null);
                @endphp
                <li id="comment-{{ $comment->id }}">
                    <div class="ud-comment">
                        @if ($avatar)
                            <img class="ud-comment__avatar" src="{{ $avatar }}" alt="" loading="lazy" width="44" height="44">
                        @else
                            <span class="ud-comment__avatar" aria-hidden="true"></span>
                        @endif
                        <div>
                            <h3 class="ud-comment__name">{{ $author_name }}</h3>
                            <span class="ud-comment__date">{{ getFormatedDateTime($comment->comment_date, 'j M Y, g:i a') }}</span>
                            <p>{{ $comment->comment }}</p>
                            <div class="ud-comment__actions">
                                @if (!($comment_setting['close_comments_for_old_blogs'] == '1' && $comment_close == true))
                                    <a href="javascript:void(0)" class="reply-btn" data-id="{{ $comment->id }}" data-username="{{ $author_name }}">{{ front_translate('Reply') }}</a>
                                @endif
                                @if ($count_child > 0)
                                    <a class="collapsed more_comment_btn" href="javascript:void(0)" data-bs-toggle="collapse"
                                        data-bs-target="#replyToggle{{ $comment->id }}" aria-expanded="false" aria-controls="replyToggle{{ $comment->id }}">
                                        {{ front_translate('Replies') }} ({{ $count_child }})
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                    @if ($count_child > 0)
                        <div class="collapse" id="replyToggle{{ $comment->id }}">
                            @include('theme/default::frontend.includes.child_comment', [
                                'comment_setting' => $comment_setting,
                                'child_comment' => $comment->childs,
                                'label' => 1,
                            ])
                        </div>
                    @endif
                </li>
            @endforeach
        </ul>
    </div>

    @if ($comment_setting['page_comments'] == 1 && $blog_comments->lastPage() > 1)
        @include('theme/default::frontend.includes.pagination', [
            'paginator' => $blog_comments,
            'route' => route('theme.default.blog_details', $blog->permalink),
            'alignment' => 'center',
            'type' => 'number',
        ])
    @endif
@endif
