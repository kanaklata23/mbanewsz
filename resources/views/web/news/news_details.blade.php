@include('web.common.header')
@php
    $articleCategory = postPrimaryCategoryName($postDetail);
    $postDateFormatted = !empty($postDetail['post_date'])
        ? date('F d, Y', strtotime($postDetail['post_date']))
        : '';
    $relatedPosts = collect($popular_post ?? [])->filter(function ($p) use ($postDetail) {
        return ($p['id'] ?? null) != ($postDetail['id'] ?? null);
    })->take(6);
@endphp
<main class="container inner">
  <div class="crumb"><a href="{{ url('/') }}">Home</a> / {{ $postDetail['title'] }}</div>
  <section class="inner-heading">
    <div class="eyebrow">MBA NEWSZ / EXPLORE</div>
    <h1>{{ $postDetail['title'] }}</h1>
  </section>
  <section class="section row g-4">
    <article class="col-lg-8" id="article">
      <div class="eyebrow">{{ $articleCategory }}</div>
      <p class="meta">{{ $postDateFormatted }}</p>
      @if (isset($postDetail['author_mapping']) && !empty($postDetail['author_mapping']))
        <p class="meta mb-3">
          @foreach ($postDetail['author_mapping'] as $authorVal)
            <span>{{ $authorVal['authors']['name'] }}</span>@if (!$loop->last), @endif
          @endforeach
          · {{ ($postDetail['views'] + $postDetail['new_views']) }} views
        </p>
      @endif
      <div class="mb-3"><?= detail_page_advertisement_script() ?></div>
      <div class="social_main_news_section mb-3">
        <ul>
          <li><a class="share" href="https://www.facebook.com/sharer.php?u=<?php echo $og_url; ?>"
              onclick="javascript:window.open(this.href, '', 'menubar=no,toolbar=no,resizable=yes,scrollbars=yes,height=600,width=600'); return false;"><i
                  class="fa fa-facebook-square" aria-hidden="true" style="color: #3b5998;"></i></a></li>
          <li><a class="share"
              href="https://twitter.com/intent/tweet?url=<?php echo $og_url; ?>&via=<?php echo env('APP_NAME'); ?>&text=<?php echo $og_title; ?>&hashtags=<?php echo env('APP_NAME'); ?>"
              onclick="javascript:window.open(this.href, '', 'menubar=no,toolbar=no,resizable=yes,scrollbars=yes,height=600,width=600'); return false;"><i
                  class="fa fa-twitter-square" aria-hidden="true" style="color: #55acee;"></i></a></li>
          <li><a class="share"
              href="https://pinterest.com/pin/create/link/?url=<?php echo $og_url; ?>&amp;media=<?php echo $og_image; ?>&amp;description="
              onclick="javascript:window.open(this.href, '', 'menubar=no,toolbar=no,resizable=yes,scrollbars=yes,height=600,width=600');return false;"><i
                  class="fa fa-pinterest-square" aria-hidden="true" style="color: #cb2027;"></i></a></li>
          <li><a class="share"
              href="https://www.linkedin.com/shareArticle?mini=true&url=<?php echo $og_url; ?>&title=<?php echo $og_title; ?>&summary=<?php echo $og_description; ?>&source=<?php echo env('APP_NAME'); ?>"
              onclick="javascript:window.open(this.href, '', 'menubar=no,toolbar=no,resizable=yes,scrollbars=yes,height=600,width=600'); return false;"><i
                  class="fa fa-linkedin-square" aria-hidden="true" style="color: #2554bf;"></i></a></li>
          <li><a class="share" target="_blank" href="https://api.whatsapp.com/send?text=<?php echo $og_url; ?>"
              data-action="share/whatsapp/share"><i class="fa fa-whatsapp" aria-hidden="true"
                  style="color: #25d366;"></i></a></li>
          <li><a class="share" href="https://telegram.me/share/url?url=<?php echo $og_url; ?>&text=<?php echo $og_title; ?>"><i
                  class="fa fa-telegram" aria-hidden="true" style="color: #0088cc;"></i></a></li>
        </ul>
      </div>
      @if (!empty($postDetail['image']))
        <img alt="{{ $postDetail['image_alt_text'] ?? '' }}" loading="lazy"
            src="{{ url('storage/app/uploads/post/' . $postDetail['image']) }}"/>
      @endif
      <div class="cms-page-copy news_paragraph mt-4"><?= $postDetail['description'] ?></div>
      @if (isset($postDetail['author_mapping']) && !empty($postDetail['author_mapping']))
        @foreach ($postDetail['author_mapping'] as $am_val)
          <div class="profile_section_box mt-4">
            <div class="profile_square_image_section">
              <img src="{{ url('storage/app/uploads/author/' . $am_val['authors']['image']) }}" alt=""
                  class="img-fluid">
            </div>
            <div class="profile_caption_right">
              <h4>{{ $am_val['authors']['name'] }}
                <div class="social_main_news_section">
                  <ul>
                    @if (!empty($am_val['authors']['facebook_url']))
                      <li><a target="_blank" href="{{ $am_val['authors']['facebook_url'] }}"><i
                              class="fa fa-facebook-square" aria-hidden="true" style="color: #3b5998;"></i></a></li>
                    @endif
                    @if (!empty($am_val['authors']['twitter_url']))
                      <li><a target="_blank" href="{{ $am_val['authors']['twitter_url'] }}"><i
                              class="fa fa-twitter-square" aria-hidden="true" style="color: #55acee;"></i></a></li>
                    @endif
                    @if (!empty($am_val['authors']['linkedin_url']))
                      <li><a target="_blank" href="{{ $am_val['authors']['linkedin_url'] }}"><i
                              class="fa fa-linkedin-square" aria-hidden="true" style="color: #2554bf;"></i></a></li>
                    @endif
                  </ul>
                </div>
              </h4>
              <p class="news_paragraph">{{ $am_val['authors']['description'] }}</p>
            </div>
          </div>
        @endforeach
      @endif
      <div class="next_pre_btn_section mt-4">
        @if ($prevPost)
          <a href="{{ url('news-detail/' . $prevPost->slug) }}"><i class="fa fa-chevron-left" aria-hidden="true"></i> Previous Post</a>
        @else
          <a></a>
        @endif
        @if ($nextPost)
          <a href="{{ url('news-detail/' . $nextPost->slug) }}">Next Post <i class="fa fa-chevron-right" aria-hidden="true"></i></a>
        @else
          <a></a>
        @endif
      </div>
      <h2 class="mt-5">Related stories</h2>
      <div class="news-grid">
        @foreach ($relatedPosts as $p_val)
          @include('web.partials.theme-news-card', ['post' => $p_val])
        @endforeach
      </div>
    </article>
    <aside class="col-lg-4">
      @include('web.partials.theme-news-sidebar')
    </aside>
  </section>
</main>
@include('web.common.footer')
<script>
    $(document).ready(function() {
        $(document).on('click', '.share', function() {
            var postId = '{{ $postDetail['id'] }}';
            var url = '{{ url('news/update_post_share') }}';
            $.get(url, {
                'postId': postId
            }, function(res) {

            }, 'json');
        });

        $(document).on('click', '.comment_reply', function() {
            var comment_id = $(this).data('comment_id');
            $('.comment_id').val(comment_id);
        });

        $(document).on('submit', '#commentform', function(e) {
            e.preventDefault();
            var err = '';
            if (err != '') {
                $('.comment-msg').css('color', 'red').html(err);
                return false;
            } else {
                $.post("{{ url('news-comment') }}", $(this).serializeArray(), function(res) {
                    $('.ajax-error').html('');
                    if (res['status'] == 1) {
                        $('.comment-msg').css('color', 'green').html(res['msg']);
                        setTimeout(function() {
                            $('.comment-msg').html('');
                            $("#commentform")[0].reset();
                            location.reload();
                        }, 2500);
                    } else {
                        if (res['error_array']) {
                            Object.keys(res['error_array']).map(function(key) {
                                $('[name="' + key + '"]').closest('.ajax-field').find(
                                    '.ajax-error').html(res['error_array'][key]);
                            });
                        }
                        $('.comment-msg').css('color', 'red').html(res['error']);
                    }
                }, 'json');
            }
        });

    });
</script>
<script>
    var post_id = "{{ $postDetail['id'] }}";
    var offset = 0;
    var limit = 5;
    var parent_id = 0;

    function load_comments(post_id = '', parent_id = '', limit = '', offset = '', selector = '', is_more_comment =
        false, show_hide_replies_btn = false) {
        $.get("{{ url('news-comment-section') }}", {
            post_id: post_id,
            offset: offset,
            limit: limit,
            parent_id: parent_id
        }, function(res) {
            if (is_more_comment == true) {
                $(selector).append(res['view']);
                if (res['view'] == '') {
                    $('.load-more-comments').remove();
                }
            } else {
                $(selector).html(res['view']);
            }
            if (show_hide_replies_btn) {
                $(selector).prepend(
                    '<div class="comment_caption"><a href="javascript:;" class="hide-replies">Hide replies</a></div>'
                );
            }
        }, 'json');
    }
    $(document).ready(function() {
        load_comments(post_id, parent_id, limit, offset, $('.comment-thread'), true);
        offset += 5;
    });
    $(document).on('click', '.load-more', function(e) {
        e.preventDefault();
        var post_id = $(this).data('post_id');
        var offset = $(this).data('offset');
        var limit = $(this).data('limit');
        var parent_id = $(this).data('parent_id');
        load_comments(post_id, parent_id, limit, offset, $(this).closest('.replies'), '', true);
    });
    $(document).on('click', '.load-more-comments', function(e) {
        e.preventDefault();
        load_comments(post_id, parent_id, limit, offset, $('.comment-thread'), true);
        offset += 5;
    });
    $(document).on('click', '.hide-replies', function() {
        var comment = $(this).closest('.comment');
        var post_id = comment.data('post_id');
        var parent_id = comment.data('parent_id');
        $(this).closest('.replies').html(
            '<div class="comment_caption"><a href="" class="load-more" data-post_id="' + post_id +
            '" data-parent_id="' + parent_id + '" data-limit="" data-offset="">Show replies</a></div>');
    });
</script>
@include('web.common.end')
<style>
    .news_paragraph {
        text-align: justify;
    }

    .ajax-error {
        color: red;
    }

    #article img {
        max-width: 100%;
        height: auto;
        border-radius: 12px;
        margin-bottom: 1rem;
    }
</style>