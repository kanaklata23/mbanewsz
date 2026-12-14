@include('web.common.header')
@php
    $magYearLabel = !empty($year) ? $year : '';
    if (!empty($empty_archive)) {
        $pageHeading = 'Magazine';
        $crumbTrail = 'Magazine';
    } elseif (!empty($month_label)) {
        $pageHeading = 'Magazine ' . $magYearLabel . ' - ' . $month_label;
        $crumbTrail = $pageHeading;
    } else {
        $pageHeading = 'Magazine ' . $magYearLabel;
        $crumbTrail = $pageHeading;
    }
@endphp
<main class="container inner">
  <div class="crumb"><a href="{{ url('/') }}">Home</a> / {{ $crumbTrail }}</div>
  <section class="inner-heading">
    <div class="eyebrow">MBA NEWSZ / EXPLORE</div>
    <h1>{{ $pageHeading }}</h1>
  </section>
  <section class="section">
    @if (!empty($empty_archive))
      <p class="mb-0">No magazine available.</p>
    @elseif (empty($archive))
      <p class="mb-0">
        @if (!empty($month_label))
          No magazines found for {{ $month_label }} {{ $year }}.
        @else
          No magazines found for this year.
        @endif
      </p>
    @elseif (empty($month))
      <div class="issues">
        @foreach (magazineMonthsForYear((int) $year) as $magMonthNum => $magMonthLabel)
          <a class="issue" href="{{ route('magazine.index', ['year' => $year, 'month' => $magMonthNum]) }}">
            <small>{{ $year }} / {{ str_pad((string) $magMonthNum, 2, '0', STR_PAD_LEFT) }}</small>
            <strong>MBA<br/>NEWSZ</strong>
            <span>{{ $magMonthLabel }} ↗</span>
          </a>
        @endforeach
      </div>
    @else
      @foreach ($archive as $monthGroup)
        @foreach ($monthGroup['issues'] as $issue)
          <div class="row g-4 {{ !$loop->parent->last || !$loop->last ? 'mb-4' : '' }}">
            <div class="col-md-4">
              <div class="issue">
                <small>{{ $year }}</small>
                <strong>MBA<br/>NEWSZ</strong>
                <span>{{ $monthGroup['label'] }}</span>
              </div>
            </div>
            <div class="col-md-8">
              <h2>{{ $issue['title'] }}</h2>
              <a class="btn red" href="{{ $issue['pdf_url'] }}" download title="Download {{ $issue['title'] }}">Read original edition ↗</a>
            </div>
          </div>
        @endforeach
      @endforeach
    @endif
  </section>
</main>
@include('web.common.footer')
@include('web.common.end')