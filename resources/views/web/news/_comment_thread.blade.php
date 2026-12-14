@if (isset($comment_list) && !empty($comment_list))
    @foreach ($comment_list as $key => $val)
        <div class="comment_box_section comment" id="comment-<?php echo $val['id']; ?>" data-post_id="<?php echo $val['posts_id']; ?>"
            data-parent_id="<?php echo $val['id']; ?>" data-limit="" data-offset="">
            <div class="comment_image_section"></div>
            <div class="comment_image_caption">
                <h5 class="commentr_name">{{ $val['name'] }}</h5>
                <h6 class="date">{{ date('d M Y H:i a', strtotime($val['created_at'])) }}</h6>
            </div>
            <div class="comment_caption">
                <p class="news_paragraph">{{ $val['comment'] }}</p>
                <a href="#respond" class="comment_reply" data-comment_id="<?php echo $val['id']; ?>">Reply</a>
            </div>
            <div class="replies">
                @if ($val['reply_count'] > 0)
                    <div class="comment_caption">
                        <a href="" class="load-more" data-post_id="{{ $val['posts_id'] }}"
                            data-parent_id="{{ $val['id'] }}" data-limit="" data-offset="">Show Replies</a>
                    </div>
                @endif
            </div>
        </div>
    @endforeach
@endif
