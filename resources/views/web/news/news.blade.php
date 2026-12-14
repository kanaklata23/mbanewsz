@include('web.common.header')
@php
    $pageTitle = 'Latest News';
    if (!empty($category)) {
        $pageTitle = $category->category_name;
    }
    $listingDataCategory = ($category->slug ?? '') === 'daily-news' ? 'All' : $pageTitle;
@endphp
<input type="hidden" id="limit" value="5">
<input type="hidden" id="tag" value="{{ isset($_GET['tag']) ? $_GET['tag'] : '' }}">
<input type="hidden" id="category" value="{{ isset($_GET['category']) ? $_GET['category'] : '' }}">
<main class="container inner">
  <div class="crumb"><a href="{{ url('/') }}">Home</a> / {{ $pageTitle }}</div>
  <section class="inner-heading">
    <div class="eyebrow">MBA NEWSZ / EXPLORE</div>
    <h1>{{ $pageTitle }}</h1>
  </section>
  @if (!empty($category?->description))
    <section class="section pt-0">
      <div class="cms-page-copy">{!! $category->description !!}</div>
    </section>
  @endif
  <section class="section row g-4">
    <div class="col-lg-8">
      <input aria-label="Search stories" class="form-control mb-4" id="inner-search" placeholder="Search stories"/>
      <div class="news-grid" data-category="{{ $listingDataCategory }}" id="listing"></div>
      <p hidden id="no-results">No matching stories.</p>
      <div class="text-center mt-4" id="load-more-button">
        <button class="outline" type="button">Load more stories +</button>
      </div>
    </div>
    <aside class="col-lg-4">
      @include('web.partials.theme-news-sidebar')
    </aside>
  </section>
</main>
@include('web.common.footer')
<script>
    $(document).ready(function() {
        var offset = 0;
        var check = true;

        function search_post() {
            var limit = $('#limit').val();
            var tag = $('#tag').val();
            var category = $('#category').val();
            if (check) {
                check = false;
                url = "{{ url('load-more-data') }}";
                $.get(url, {
                    'offset': offset,
                    'tag': tag,
                    'category': category
                }, function(res) {
                    check = true;
                    $('#listing').append(res.data);
                    offset += parseInt(limit);
                    if (res.status == 0) {
                        $('#load-more-button').attr('style', 'display: none !important');
                    }
                }, 'json');
            }
        }

        search_post();

        $(document).on('click', '#load-more-button button', function(e) {
            e.preventDefault();
            search_post();
        });
    });
</script>
@include('web.common.end')