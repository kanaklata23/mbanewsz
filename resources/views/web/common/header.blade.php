<!DOCTYPE html>
<html lang="en">
<head>
<script src="{{ url('public/web_theme/js/theme.js') }}"></script>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1" name="viewport"/>
<title>{{ config('global.seo_title') }}</title>
<meta name="description" content="{{ config('global.seo_description') }}">
<meta name="keywords" content="{{ config('global.seo_keywords') }}">
<link rel="canonical" href="{{ url()->current() }}" />
<link rel="icon" href="{{ url('public/web_theme/images/favicion.png') }}" type="image/png" />
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&amp;display=swap" rel="stylesheet"/>
<link href="{{ url('public/web_theme/css/style.css') }}" rel="stylesheet"/>
<link href="{{ url('public/web_theme/css/theme.css') }}" rel="stylesheet"/>
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Devanagari:wght@500;600;700&amp;display=swap" rel="stylesheet"/>
<meta name="csrf-token" content="{{ csrf_token() }}" />
<meta property="og:site_name" content="{{ env('APP_NAME') }}" />
<meta property="og:url" content="{{ isset($og_url) ? $og_url : url('/') }}" />
<meta property="og:type" content="article" />
<meta property="og:title" content="{{ isset($og_title) ? $og_title : config('global.seo_title') }}" />
<meta property="og:description" content="{{ isset($og_description) ? $og_description : config('global.seo_description') }}" />
<meta property="twitter:card" content="summary_large_image" />
<meta property="twitter:image" content="{{ isset($og_image) ? $og_image : url('public/web_theme/images/mobile_logo.png') }}" />
@include('web.common.structured_data')
@php $headerScripts = write_header_script(); @endphp
@if(isset($headerScripts) && !empty($headerScripts))
    @foreach($headerScripts as $h_val)
        <?= $h_val['content']?>
    @endforeach
@endif
</head>
<body>
@php $bodyScripts = write_after_body_script(); @endphp
@if(isset($bodyScripts) && !empty($bodyScripts))
    @foreach($bodyScripts as $b_val)
        <?= $b_val['content']?>
    @endforeach
@endif
<div aria-hidden="true" class="scroll-progress">
  <div class="scroll-progress__fill"></div>
</div>
<div class="top">
  <div class="container d-flex justify-content-between"><span>● &nbsp; Real News. Deeper Insights. A Better Tomorrow.</span><span class="d-none d-md-inline">Monthly News Magazine · India &amp; The World</span></div>
</div>
<header>
  <div class="container mast">
    <div class="small date" id="date"></div>
    <a class="brand" href="{{ url('/') }}"><img alt="MBA Newsz" src="{{ url('public/web_theme/images/logo_dark1.webp') }}" width="484" height="100"/></a>
    <a class="btn red" href="{{ url('contact-register') }}">Join Us ↗</a>
  </div>
  <nav class="container navbar navbar-expand-lg">
    <button aria-controls="nav" aria-expanded="false" aria-label="Toggle navigation" class="navbar-toggler" data-bs-target="#nav" data-bs-toggle="collapse"><span class="navbar-toggler-icon"></span></button>
    <div class="collapse navbar-collapse" id="nav">
      <ul class="navbar-nav mx-auto" id="links">
        <li class="nav-item"><a class="nav-link {{ config('global.active_tab') == 'home' ? 'active' : '' }}" href="{{ url('/') }}">Home</a></li>
        @php
            $magazineYears = magazineYears();
            $currentMagazineYear = (int) request()->query('year', 0);
            $currentMagazineMonth = (int) request()->query('month', 0);
            $categoryList = categoryList();
        @endphp
        <li class="nav-item dropdown">
          @if (!empty($magazineYears))
            <a class="nav-link {{ config('global.active_tab') == 'magazine' ? 'active' : '' }}" href="{{ route('magazine.index', ['year' => $magazineYears[0]]) }}">Magazine</a>
            <button aria-expanded="false" aria-label="Open Magazine menu" class="dropdown-toggle navdrop" data-bs-auto-close="outside" data-bs-toggle="dropdown"></button>
            <ul class="dropdown-menu">
              @foreach ($magazineYears as $magYear)
                @php
                    $magYearMonths = magazineMonthsForYear($magYear);
                    $hasMagMonths = !empty($magYearMonths);
                    $submenuId = 'magazine-' . $magYear;
                @endphp
                <li class="submenu">
                  <div class="submenu-row">
                    <a class="dropdown-item magazine-year-nav {{ $currentMagazineYear === (int) $magYear && $currentMagazineMonth < 1 ? 'active' : '' }}" href="{{ route('magazine.index', ['year' => $magYear]) }}">{{ $magYear }}</a>
                    @if ($hasMagMonths)
                      <button aria-controls="{{ $submenuId }}" aria-expanded="false" aria-label="Toggle {{ $magYear }} editions" class="submenu-toggle" type="button"></button>
                    @endif
                  </div>
                  @if ($hasMagMonths)
                    <ul class="dropdown-menu submenu-panel" id="{{ $submenuId }}">
                      @foreach ($magYearMonths as $magMonthNum => $magMonthLabel)
                        <li><a class="dropdown-item magazine-month-nav {{ $currentMagazineYear === (int) $magYear && $currentMagazineMonth === (int) $magMonthNum ? 'active' : '' }}" href="{{ route('magazine.index', ['year' => $magYear, 'month' => $magMonthNum]) }}">{{ $magMonthLabel }}</a></li>
                      @endforeach
                    </ul>
                  @endif
                </li>
              @endforeach
            </ul>
          @else
            <a class="nav-link {{ config('global.active_tab') == 'magazine' ? 'active' : '' }}" href="{{ route('magazine.index') }}">Magazine</a>
          @endif
        </li>
        @if (!empty($categoryList))
            @foreach ($categoryList as $catVal)
                @php
                    $activeCategory = config('global.active_tab');
                    $hasChildren = $catVal->children->isNotEmpty();
                    $isActive = $activeCategory == 'news-' . $catVal->slug
                        || $catVal->children->contains('slug', str_replace('news-', '', $activeCategory));
                @endphp
                <li class="nav-item {{ $hasChildren ? 'dropdown' : '' }}">
                    <a class="nav-link {{ $isActive ? 'active' : '' }}" href="{{ url('news?category=' . $catVal->slug) }}">{{ $catVal->category_name }}</a>
                    @if ($hasChildren)
                        <button aria-label="Open {{ $catVal->category_name }} menu" class="dropdown-toggle navdrop" data-bs-toggle="dropdown"></button>
                        <ul class="dropdown-menu">
                            @foreach ($catVal->children as $subCategory)
                                <li><a class="dropdown-item {{ $activeCategory == 'news-' . $subCategory->slug ? 'active' : '' }}" href="{{ url('news?category=' . $subCategory->slug) }}">{{ $subCategory->category_name }}</a></li>
                            @endforeach
                        </ul>
                    @endif
                </li>
            @endforeach
        @endif
        <li class="nav-item"><a class="nav-link {{ config('global.active_tab') == 'contact' ? 'active' : '' }}" href="{{ url('contact-us') }}">Contact</a></li>
      </ul>
    </div>
    <button aria-label="Search" class="search-toggle" type="button" onclick="document.getElementById('latest').scrollIntoView();document.getElementById('search').focus({preventScroll:true})">⌕</button>
    <button aria-label="Switch to dark mode" aria-pressed="false" class="theme-toggle" title="Switch to dark mode" type="button">
      <svg aria-hidden="true" class="theme-moon" fill="none" height="21" stroke="currentColor" stroke-width="1.8" viewbox="0 0 24 24" width="21">
        <path d="M20.9 13.4A9 9 0 0 1 10.6 3.1 9 9 0 1 0 20.9 13.4Z"></path>
      </svg>
      <svg aria-hidden="true" class="theme-sun" fill="none" height="21" stroke="currentColor" stroke-linecap="round" stroke-width="1.8" viewbox="0 0 24 24" width="21">
        <circle cx="12" cy="12" r="4"></circle>
        <path d="M12 2v2m0 16v2M2 12h2m16 0h2M5 5l1.5 1.5m11 11L19 19M5 19l1.5-1.5m11-11L19 5"></path>
      </svg>
    </button>
  </nav>
</header>