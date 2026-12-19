@php
    $label = $label + 1;
    $comment_close = commentClose($blog->publish_at);
    $nested_level = $comment_setting['thread_comments'] == 1 ? $comment_setting['thread_comments_level'] : 6;
@endphp
<ul class="ud-comment-children child-comment-list">
    @foreach ($child_comment as $child)
        @php
            $author_image = $child->user_type == 'admin' ? ($child->user->image ?? null) : null;
            $author_name = $child->user_type == 'admin' ? ($child->user->name ?? $child->user_name) : $child->user_name;
            $count_child = count($child->childs);
            $avatar = isset($author_image)
                ? getFilePath($author_image)
                : ($comment_setting['show_avatars'] == 1 ? asset('/public/comment-author-image/' . $comment_setting['avatar_default'] . '.png') : null);
        @endphp
        <li id="comment-{{ $child->id }}">
            <div class="ud-comment">
                @if ($avatar)
                    <img class="ud-comment__avatar" src="{{ $avatar }}" alt="" loading="lazy" width="44" height="44">
                @else
                    <span class="ud-comment__avatar" aria-hidden="true"></span>
                @endif
                <div>
                    <h3 class="ud-comment__name">{{ $author_name }}</h3>
                    <span class="ud-comment__date">{{ getFormatedDateTime($child->comment_date, 'j M Y, g:i a') }}</span>
                    <p>{{ $child->comment }}</p>
                    <div class="ud-comment__actions">
                        @if (!($comment_setting['close_comments_for_old_blogs'] == '1' && $comment_close == true))
                            <a href="javascript:void(0)" class="reply-btn" data-id="{{ $child->id }}" data-username="{{ $author_name }}">{{ front_translate('Reply') }}</a>
                        @endif
                        @if ($count_child > 0)
                            <a class="collapsed more_comment_btn" href="javascript:void(0)" data-bs-toggle="collapse"
                                data-bs-target="#replyToggle{{ $child->id }}" aria-expanded="false" aria-controls="replyToggle{{ $child->id }}">
                                {{ front_translate('Replies') }} ({{ $count_child }})
                            </a>
                        @endif
                    </div>
                </div>
            </div>
            @if ($count_child > 0)
                <div class="collapse" id="replyToggle{{ $child->id }}">
                    @include('theme/default::frontend.includes.child_comment', [
                        'comment_setting' => $comment_setting,
                        'child_comment' => $child->childs,
                        'label' => $label,
                    ])
                </div>
            @endif
        </li>
    @endforeach
</ul>
