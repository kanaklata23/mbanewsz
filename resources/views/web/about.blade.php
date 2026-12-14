@include('web.common.header')
<main class="container inner">
  <div class="crumb"><a href="{{ url('/') }}">Home</a> / About Us</div>
  <section class="inner-heading">
    <div class="eyebrow">MBA NEWSZ / EXPLORE</div>
    <h1>About Us</h1>
  </section>
  <section class="section row g-4">
  @if (!empty($aboutDetails->image))
    <div class="col-md-5">
      <img alt="{{ $aboutDetails->title ?? 'About MBA Newsz' }}" class="img-fluid" src="{{ url('storage/app/uploads/about/' . $aboutDetails->image) }}"/>
    </div>
  @endif
    <div class="{{ !empty($aboutDetails->image) ? 'col-md-7' : 'col-12' }}">
      <h2>{{ $aboutDetails->title ?? 'Welcome to - MBA NEWS' }}</h2>
      @if (!empty($aboutDetails->description))
        <div class="about-page-copy">{!! $aboutDetails->description !!}</div>
      @else
        <p>MBA Newsz brings news, magazine journalism and digital conversations together on one platform. Published by MBAnewsz Media Limited, it connects readers, listeners and viewers with stories and perspectives in Hindi and English.</p>
        <p>Our editorial approach values accuracy, clarity, fair representation and a clear distinction between reporting, opinion and promotional content.</p>
      @endif
      <a class="btn red" href="{{ url('contact-us') }}">Contact us</a>
    </div>
  </section>
</main>
@include('web.common.footer')
@include('web.common.end')