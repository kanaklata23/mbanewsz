@include('web.common.header')
<div class="primary_section_main news_inner_primary magazine-page">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="breadcrub_section">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
                            @if (!empty($empty_archive))
                                <li class="breadcrumb-item active" aria-current="page">Magazine</li>
                            @else
                                <li class="breadcrumb-item"><a href="{{ route('magazine.index', ['year' => $year]) }}">Magazine</a></li>
                                <li class="breadcrumb-item active" aria-current="page">{{ $year }}</li>
                            @endif
                        </ol>
                    </nav>
                </div>

                <div class="main_news_section about_news magazine-empty-state">
                    @if (!empty($empty_archive))
                        <h2 class="main_news_title">Magazine</h2>
                        <p class="news_paragraph mb-0">No magazine available.</p>
                    @else
                        <h2 class="main_news_title">Magazine {{ $year }}</h2>

                        @if (empty($archive))
                            <p class="news_paragraph">No magazines found for this year.</p>
                        @else
                            <div class="magazine-cards-grid">
                                @foreach ($archive as $monthGroup)
                                    @foreach ($monthGroup['issues'] as $issue)
                                        <article class="magazine-item-card">
                                            <h3 class="magazine-month-title magazine-card-month-heading">{{ $monthGroup['label'] }}</h3>
                                            <a href="{{ $issue['pdf_url'] }}" download
                                                title="Download {{ $issue['title'] }}"
                                                class="magazine-pdf-hitarea">
                                                <div class="magazine-preview-square">
                                                    <iframe src="{{ $issue['pdf_url'] }}"
                                                        title="{{ $issue['title'] }} preview"
                                                        class="magazine-preview-iframe" loading="lazy"
                                                        tabindex="-1"></iframe>
                                                </div>
                                            </a>
                                            <h4 class="magazine-item-title">
                                                <a href="{{ $issue['pdf_url'] }}" download
                                                    title="Download {{ $issue['title'] }}">{{ $issue['title'] }}</a>
                                            </h4>
                                        </article>
                                    @endforeach
                                @endforeach
                            </div>
                        @endif
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
<style>
    .magazine-empty-state {
        padding-bottom: 2rem;
    }

    .magazine-cards-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 1.5rem;
        align-items: start;
    }

    @media (min-width: 576px) {
        .magazine-cards-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (min-width: 992px) {
        .magazine-cards-grid {
            grid-template-columns: repeat(4, minmax(0, 1fr));
        }
    }

    .magazine-card-month-heading {
        font-size: 1.1rem;
        text-align: center;
        border-bottom: none;
        margin-bottom: 0.75rem;
        padding-bottom: 0;
    }

    .magazine-month-title {
        font-size: 1.25rem;
        font-weight: 600;
        margin-bottom: 1rem;
        padding-bottom: 0.35rem;
        border-bottom: 1px solid rgba(0, 0, 0, 0.08);
    }

    .magazine-item-card {
        height: 100%;
    }

    .magazine-pdf-hitarea {
        display: block;
        text-decoration: none;
        color: inherit;
        cursor: pointer;
    }

    .magazine-preview-square {
        width: 100%;
        aspect-ratio: 1 / 1;
        background: #f4f6f8;
        border: 1px solid #e8ecef;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 4px 14px rgba(0, 0, 0, 0.06);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .magazine-pdf-hitarea:hover .magazine-preview-square {
        transform: translateY(-3px);
        box-shadow: 0 10px 22px rgba(0, 0, 0, 0.1);
    }

    .magazine-preview-iframe {
        display: block;
        width: 100%;
        height: 100%;
        border: 0;
        pointer-events: none;
    }

    .magazine-item-title {
        font-size: 1rem;
        font-weight: 600;
        margin: 0.75rem 0 0;
        line-height: 1.35;
    }

    .magazine-item-title a {
        color: #2c3e50;
        text-decoration: none;
    }

    .magazine-item-title a:hover {
        color: #005faf;
    }
</style>
@include('web.common.footer')
@include('web.common.end')
