@include('web.common.header')
<main class="container inner">
  <div class="crumb"><a href="{{ url('/') }}">Home</a> / Editorial Policy</div>
  <section class="inner-heading">
    <div class="eyebrow">MBA NEWSZ / EXPLORE</div>
    <h1>Editorial Policy</h1>
  </section>
  <section class="section">
    <div class="side">
      <h2>{{ $pageDetails->title ?? 'Editorial Policy' }}</h2>
      @if (!empty($pageDetails->description))
        <div class="cms-page-copy">{!! $pageDetails->description !!}</div>
      @else
        <p>MBAnewsz Media Limited</p>
        <p>View the original published page for the authoritative content.</p>
        <a class="btn red" href="{{ url('editorial-policy') }}">Read original page ↗</a>
      @endif
    </div>
  </section>
</main>
@include('web.common.footer')
@include('web.common.end')