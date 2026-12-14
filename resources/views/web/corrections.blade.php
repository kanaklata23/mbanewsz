@include('web.common.header')
<main class="container inner">
  <div class="crumb"><a href="{{ url('/') }}">Home</a> / Corrections</div>
  <section class="inner-heading">
    <div class="eyebrow">MBA NEWSZ / EXPLORE</div>
    <h1>Corrections</h1>
  </section>
  <section class="section">
    <div class="side">
      <h2>{{ $pageDetails->title ?? 'Corrections' }}</h2>
      @if (!empty($pageDetails->description))
        <div class="cms-page-copy">{!! $pageDetails->description !!}</div>
      @else
        <p>MBAnewsz Media Limited</p>
        <p>View the original published page for the authoritative content.</p>
        <a class="btn red" href="{{ url('corrections') }}">Read original page ↗</a>
      @endif
    </div>
  </section>
</main>
@include('web.common.footer')
@include('web.common.end')