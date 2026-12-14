@include('web.common.header')
@php
    $heroPosts = collect([
        $first_post ?? null,
        $second_post ?? null,
        $third_post ?? null,
    ])->filter();

    $homeMagYears = magazineYears();
    $homeMagYear = $homeMagYears[0] ?? (int) date('Y');
    $homeMagMonths = magazineMonthsForYear($homeMagYear);
    $topicCategories = isset($daily_news_subcategories) ? $daily_news_subcategories : dailyNewsHomeSubcategories();
    $interviewPosts = isset($interview_posts) ? $interview_posts : collect();
    $blogPosts = isset($blog_posts) ? $blog_posts : collect();
    $homeCms = $home_page ?? null;
@endphp
<main class="container">
  @if ($topicCategories->isNotEmpty())
    <nav class="hindi-topics" aria-label="Daily News topics" lang="en">
      <button class="topic-arrow" type="button" data-topic-direction="-1" aria-label="Previous topics">‹</button>
      <div class="topic-track" tabindex="0" aria-label="Daily News subcategories">
        @foreach ($topicCategories as $subCat)
          <a href="{{ url('news?category=' . $subCat->slug) }}">{{ $subCat->category_name }}</a>
        @endforeach
      </div>
      <button class="topic-arrow" type="button" data-topic-direction="1" aria-label="Next topics">›</button>
    </nav>
  @endif
  <section class="hero">
    <div class="section-label">THE EDITORIAL DESK <span>01 / FEATURED STORIES</span></div>
    <div class="hero-grid" id="hero">
      @foreach ($heroPosts as $fp)
        @php
            $fpCat = postPrimaryCategoryName($fp);
            $fpThumb = $fp->thumbnail_image ?? ($fp['thumbnail_image'] ?? '');
            $fpMain = $fp->image ?? ($fp['image'] ?? '');
            $fpImg = $fpThumb ?: $fpMain;
            $fpSlug = $fp->slug ?? ($fp['slug'] ?? '');
            $fpTitle = $fp->title ?? ($fp['title'] ?? '');
            $fpDate = $fp->post_date ?? ($fp['post_date'] ?? '');
            $fpAlt = $fp->image_alt_text ?? ($fp['image_alt_text'] ?? '');
        @endphp
        <a class="feature" href="{{ url('news-detail/' . $fpSlug) }}">
          @if (!empty($fpImg))
            <img alt="{{ $fpAlt }}" loading="lazy" src="{{ url('storage/app/uploads/post/' . $fpImg) }}"/>
          @else
            <div class="placeholder-art">{{ $fpCat }}</div>
          @endif
          <div class="feature-copy">
            <span class="pill">{{ $fpCat }}</span>
            <h2>{{ $fpTitle }}</h2>
            <div class="meta">{{ $fpDate ? date('F d, Y', strtotime($fpDate)) : '' }} &nbsp; · &nbsp; Read story ↗</div>
          </div>
        </a>
      @endforeach
    </div>
  </section>
  <section class="welcome">
    <div>
      <div class="eyebrow">ABOUT MBA NEWSZ</div>
      <h2>Welcome to<br/>{{ !empty($homeCms?->title) ? $homeCms->title : 'MBA Newsz' }}<span>.</span></h2>
    </div>
    <div>
      @if (!empty($homeCms?->description))
        <div class="welcome-cms">{!! $homeCms->description !!}</div>
      @else
        <p>MBA Newsz is a news and editorial platform from MBAnewsz Media Limited. We bring together news, perspectives and conversations to help readers understand developments, discover ideas and engage with issues that matter.</p>
        <p>Our platform is designed for readers who want both information and context. We aim to explain what has happened, why it matters and how it connects with wider changes in society, business and everyday life.</p>
        <p>Alongside reporting, MBA Newsz provides space for personal experiences, professional insights and considered debate. We welcome different perspectives while keeping factual reporting, individual opinion and promotional material clearly distinguishable.</p>
        <p>Our content covers current affairs, business, the economy, education, technology, sports, entertainment, culture and public awareness.</p>
      @endif
    </div>
  </section>
  <section class="section" id="latest">
    <div class="section-head">
      <h2>Latest Posts</h2>
      <a href="{{ url('news') }}">All news ↗</a>
    </div>
    <div class="filters" id="filters">
      <button class="active" type="button">All</button>
      @foreach ($topicCategories as $filterCat)
        <button type="button">{{ $filterCat->category_name }}</button>
      @endforeach
    </div>
    <div class="row g-4">
      <div class="col-lg-8">
        <input aria-label="Search news and articles" class="form-control mb-4" id="search" placeholder="Search news and articles"/>
        <div class="news-grid" id="news">
          @if (isset($post) && $post->isNotEmpty())
            @foreach ($post as $p_key => $p_val)
              @include('web.partials.theme-news-card', [
                  'post' => $p_val,
                  'cardClass' => $p_key >= 8 ? 'extra-story' : '',
              ])
            @endforeach
          @endif
        </div>
        <p hidden id="no-results">No matching stories.</p>
        @if (isset($post) && $post->count() > 8)
          <button class="outline mt-4" id="more" type="button">Load more stories +</button>
        @endif
      </div>
      <aside class="col-lg-4">
        @include('web.partials.theme-news-sidebar')
      </aside>
    </div>
  </section>
  @if (!empty($homeMagMonths))
    <section class="magazine section">
      <div class="section-head">
        <h2>Magazine {{ $homeMagYear }}</h2>
        <a href="{{ route('magazine.index', ['year' => $homeMagYear]) }}">View all editions ↗</a>
      </div>
      <div class="issues" id="issues">
        @foreach ($homeMagMonths as $magMonthNum => $magMonthLabel)
          <a class="issue" href="{{ route('magazine.index', ['year' => $homeMagYear, 'month' => $magMonthNum]) }}">
            <small>{{ $homeMagYear }} / {{ str_pad((string) $magMonthNum, 2, '0', STR_PAD_LEFT) }}</small>
            <strong>MBA<br/>NEWSZ</strong>
            <span>{{ $magMonthLabel }} ↗</span>
          </a>
        @endforeach
      </div>
    </section>
  @endif
  <section class="section">
    <div class="section-head">
      <h2>Interviews</h2>
      <a href="{{ url('news?category=interviews') }}">Explore interviews ↗</a>
    </div>
    <div class="interview">
      <div>
        @php
            $leadInterview = $interviewPosts->first();
            $leadInterviewCat = $leadInterview ? postPrimaryCategoryName($leadInterview) : 'INTERVIEWS';
        @endphp
        <div class="eyebrow">{{ strtoupper($leadInterviewCat) }}</div>
        <h2>Meet the People Behind the Stories.</h2>
        <a class="btn red" href="{{ url('news?category=interviews') }}">Read interviews ↗</a>
      </div>
      <div id="questions">
        @forelse ($interviewPosts as $interviewPost)
          <a class="question" href="{{ url('news-detail/' . $interviewPost->slug) }}">{{ $interviewPost->title }}</a>
        @empty
          <a class="question" href="{{ url('news?category=interviews') }}">Explore our latest interviews</a>
        @endforelse
      </div>
    </div>
  </section>
  <section class="section">
    <div class="section-head">
      <h2>Blogs &amp; Articles</h2>
      <a href="{{ url('news?category=blogs-articles') }}">View all ↗</a>
    </div>
    <div class="news-grid three" id="blogs">
      @forelse ($blogPosts as $blogPost)
        @include('web.partials.theme-news-card', ['post' => $blogPost])
      @empty
        <p class="mb-0">No blog posts yet.</p>
      @endforelse
    </div>
  </section>
</main>
@include('web.common.footer')
@include('web.common.end')