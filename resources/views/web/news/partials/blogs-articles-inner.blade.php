@php
    $pageTitle = 'Blogs & Articles';
    if (!empty($category)) {
        $pageTitle = $category->category_name;
    }
@endphp
<input type="hidden" id="limit" value="5">
<input type="hidden" id="tag" value="{{ request('tag', '') }}">
<input type="hidden" id="category" value="{{ request('category', 'blogs-articles') }}">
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
      <div class="news-grid" data-category="{{ $pageTitle }}" id="listing"></div>
      <p hidden id="no-results">No matching stories.</p>
      <div class="text-center mt-4" id="load-more-button">
        <button class="outline" type="button">Load more stories +</button>
      </div>
    </div>
    <aside class="col-lg-4">
      <div class="side">
        <h3>Categories</h3>
        <div class="tags">
          @foreach (dailyNewsHomeSubcategories() as $subCat)
            <a href="{{ url('news?category=' . $subCat->slug) }}">{{ $subCat->category_name }}</a>
          @endforeach
        </div>
      </div>
      <div class="side mt-4">
        <h3>Popular posts</h3>
        <div id="inner-popular">
          @if (!empty($popular_post))
            @foreach ($popular_post as $pp_key => $pp_val)
              <div class="rank">
                <b>{{ $pp_key + 1 }}</b>
                <a href="{{ url('news-detail/' . $pp_val['slug']) }}">{{ $pp_val['title'] }}</a>
              </div>
            @endforeach
          @endif
        </div>
      </div>
    </aside>
  </section>
</main>