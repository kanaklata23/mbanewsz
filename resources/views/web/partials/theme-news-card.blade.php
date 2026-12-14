@php
    $pCat = postPrimaryCategoryName($post);
    $pCategoryNames = postCategoryNames($post);
    $pCategoryData = implode('|', $pCategoryNames);
    $thumb = $post->thumbnail_image ?? ($post['thumbnail_image'] ?? '');
    $image = $post->image ?? ($post['image'] ?? '');
    $imgFile = $thumb ?: $image;
    $pSlug = $post->slug ?? ($post['slug'] ?? '');
    $pTitle = $post->title ?? ($post['title'] ?? '');
    $pDate = $post->post_date ?? ($post['post_date'] ?? '');
    $pAlt = $post->image_alt_text ?? ($post['image_alt_text'] ?? '');
    $cardClass = $cardClass ?? '';
@endphp
<article class="news-card {{ $cardClass }}" @if ($pCategoryData !== '') data-categories="{{ $pCategoryData }}" @endif>
    <a href="{{ url('news-detail/' . $pSlug) }}">
        @if (!empty($imgFile))
            <img alt="{{ $pAlt }}" loading="lazy" src="{{ url('storage/app/uploads/post/' . $imgFile) }}"/>
        @else
            <div class="placeholder-art">{{ $pCat }}</div>
        @endif
        <div class="eyebrow">{{ $pCat }}</div>
        <h3>{{ $pTitle }}</h3>
        <div class="meta">{{ $pDate ? date('F d, Y', strtotime($pDate)) : '' }}</div>
    </a>
</article>