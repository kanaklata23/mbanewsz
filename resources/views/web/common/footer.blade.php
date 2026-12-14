@php $contactDetails = contactDetails(); @endphp
<footer>
  <div class="container">
    <div class="footer-columns">
      <div class="footer-about">
        <h5>About us</h5>
        <p>MBA Newsz brings news, magazine journalism and digital conversations together on one platform. Published by MBAnewsz Media Limited, it connects readers, listeners and viewers with stories and perspectives in Hindi and English.</p>
      </div>
      <div class="footer-explore padding-left">
        <h5>Explore</h5>
        <div id="footlinks">
          @php $footMagYears = magazineYears(); @endphp
          <a href="{{ !empty($footMagYears) ? route('magazine.index', ['year' => $footMagYears[0]]) : route('magazine.index') }}">Magazine</a>
          <a href="{{ url('news?category=daily-news') }}">Daily News</a>
          <a href="{{ url('news?category=interviews') }}">Interviews</a>
          <a href="{{ url('news?category=blogs-articles') }}">Blogs &amp; Articles</a>
          <a href="{{ url('contact-us') }}">Contact</a>
        </div>
      </div>
      <div class="footer-quick-links padding-left-2">
        <h5>Quick Links</h5>
        <div>
          @foreach (cms_footer_pages() as $cmsPage)
            <a href="{{ $cmsPage['url'] }}">{{ $cmsPage['label'] }}</a>
          @endforeach
        </div>
      </div>
      <div class="footer-contact">
        <h5>Contact us</h5>
        @if (!empty($contactDetails->phone))
          <a href="tel:{{ preg_replace('/\s+/', '', $contactDetails->phone) }}">{{ $contactDetails->phone }}</a>
        @else
          <a href="tel:+919152512355">+91-9152512355</a>
        @endif
        @if (!empty($contactDetails->email))
          <a href="mailto:{{ $contactDetails->email }}">{{ $contactDetails->email }}</a>
        @else
          <a href="mailto:info@mbanewsz.com">info@mbanewsz.com</a>
        @endif
        @if (!empty($contactDetails->address))
          <p>{{ $contactDetails->address }}</p>
        @else
          <p>MBANewsz Media Limited S-59 Zoom Plaza, 2nd Floor, Gorai-1 Borivali West Mumbai 400092 MH</p>
        @endif
        <a href="{{ url('contact-us') }}">Send enquiry ↗</a>
      </div>
    </div>
    <div class="copyright">Copyright © {{ date('Y') }} MBAnewsz Media Limited. Design by <a href="https://www.digiinterface.com">Digiinterface</a></div>
  </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script defer src="{{ url('public/web_theme/js/scroll-progress.js') }}"></script>
<script defer src="{{ url('public/web_theme/js/navigation.js') }}"></script>
<script defer src="{{ url('public/web_theme/js/interactions.js') }}"></script>
<script defer src="{{ url('public/web_theme/js/scroll-reveal.js') }}"></script>
<script defer src="{{ url('public/web_theme/js/hindi-topics.js') }}"></script>
<script src="https://code.jquery.com/jquery-2.2.4.min.js"></script>
<script>
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });
    $(document).on('click', 'a.magazine-year-nav, a.magazine-month-nav', function(e) {
        e.stopPropagation();
        var href = $(this).attr('href');
        if (href) {
            window.location.href = href;
        }
    });
</script>