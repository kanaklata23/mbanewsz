@if (isset($postData) && !empty($postData))
    @foreach ($postData as $p_val)
        @include('web.partials.theme-news-card', ['post' => $p_val])
    @endforeach
@endif