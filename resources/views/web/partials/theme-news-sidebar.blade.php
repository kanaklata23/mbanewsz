@php
    $activeCategorySlug = request('category', '');
    $activeTagSlug = request('tag', '');
@endphp
<div class="side">
  <h3>Categories</h3>
  <ul class="side-category-list">
    @foreach (categoryList() as $parentCat)
      <li>
        <a href="{{ url('news?category=' . $parentCat->slug) }}"
            @if ($activeCategorySlug === $parentCat->slug) class="is-active" @endif>{{ $parentCat->category_name }}</a>
      </li>
      @foreach ($parentCat->children as $childCat)
        <li class="side-category-sub">
          <a href="{{ url('news?category=' . $childCat->slug) }}"
              @if ($activeCategorySlug === $childCat->slug) class="is-active" @endif>→ {{ $childCat->category_name }}</a>
        </li>
      @endforeach
    @endforeach
  </ul>
</div>
@if (!empty($tags))
  <div class="side mt-4">
    <h3>Labels</h3>
    <div class="tags sidebar-labels">
      @foreach ($tags as $t_val)
        @if (!empty($t_val['tags']['slug']))
          <a href="{{ url('news?tag=' . $t_val['tags']['slug']) }}"
              @if ($activeTagSlug === $t_val['tags']['slug']) class="is-active" @endif>{{ $t_val['tags']['tag_name'] }} [{{ $t_val['count'] }}]</a>
        @endif
      @endforeach
    </div>
  </div>
@endif
<div class="side mt-4">
  <h3>Popular posts</h3>
  <div id="inner-popular">
    @if (!empty($popular_post))
      @foreach ($popular_post as $pp_key => $pp_val)
        <div class="rank">
          <b>{{ $pp_key + 1 }}</b>
          <a href="{{ url('news-detail/' . ($pp_val['slug'] ?? $pp_val->slug ?? '')) }}">{{ $pp_val['title'] ?? $pp_val->title ?? '' }}</a>
        </div>
      @endforeach
    @endif
  </div>
</div>
@php $sidebarAd = side_panel_advertisement_script(); @endphp
@if (!empty($sidebarAd) && !empty($sidebarAd->content))
  <div class="side mt-4 sidebar-ad">{!! $sidebarAd->content !!}</div>
@endif