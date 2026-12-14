<?php

use App\Models\ContactDetail;
use App\Models\Page;
use App\Models\Post;
use Illuminate\Support\Facades\Config;

function schema_publisher_id(): string
{
    return rtrim(url('/'), '/') . '#publisher';
}

function schema_website_id(): string
{
    return rtrim(url('/'), '/') . '#website';
}

function schema_site_name(): string
{
    return (string) (config('app.name') ?: 'MBA News');
}

function schema_logo_url(): string
{
    return url('public/web_theme/images/logo_dark1.png');
}

/**
 * Reset and seed the JSON-LD graph with site-wide NewsMediaOrganization (+ WebSite on applicable pages).
 */
function init_structured_data_graph(bool $includeWebSite = false): void
{
    $graph = [schema_news_media_organization()];

    if ($includeWebSite) {
        $graph[] = schema_website();
    }

    Config::set('global.structured_data', $graph);
}

function add_structured_data(array $node): void
{
    $graph = config('global.structured_data', []);
    $graph[] = $node;
    Config::set('global.structured_data', $graph);
}

function schema_news_media_organization(): array
{
    $contact = ContactDetail::query()->first();
    $sameAs = [];

    if ($contact) {
        foreach ([
            'facebook_link',
            'twitter_link',
            'youtube_link',
            'instagram_link',
            'linkedin_link',
            'pinterest_link',
        ] as $field) {
            $link = trim((string) ($contact->{$field} ?? ''));
            if ($link !== '') {
                $sameAs[] = $link;
            }
        }
    }

    $org = [
        '@type' => 'NewsMediaOrganization',
        '@id' => schema_publisher_id(),
        'name' => schema_site_name(),
        'url' => url('/'),
        'logo' => [
            '@type' => 'ImageObject',
            'url' => schema_logo_url(),
        ],
    ];

    if ($sameAs !== []) {
        $org['sameAs'] = array_values(array_unique($sameAs));
    }

    return $org;
}

function schema_website(): array
{
    return [
        '@type' => 'WebSite',
        '@id' => schema_website_id(),
        'url' => url('/'),
        'name' => schema_site_name(),
        'publisher' => ['@id' => schema_publisher_id()],
        'potentialAction' => [
            '@type' => 'SearchAction',
            'target' => [
                '@type' => 'EntryPoint',
                'urlTemplate' => url('search') . '?search_tag={search_term_string}',
            ],
            'query-input' => 'required name=search_term_string',
        ],
    ];
}

function schema_plain_text(?string $html, int $limit = 500): string
{
    $text = trim(preg_replace('/\s+/', ' ', strip_tags((string) $html)));

    if ($limit > 0 && strlen($text) > $limit) {
        return substr($text, 0, $limit) . '...';
    }

    return $text;
}

function schema_iso_date($value): ?string
{
    if (empty($value)) {
        return null;
    }

    try {
        return \Carbon\Carbon::parse($value)->toIso8601String();
    } catch (\Throwable) {
        return null;
    }
}

function schema_page_type_for_slug(string $slug): string
{
    return match ($slug) {
        'about-us' => 'AboutPage',
        'contact-us' => 'ContactPage',
        default => 'WebPage',
    };
}

function schema_resolve_page_type(Page $page): string
{
    $custom = trim((string) ($page->schema_type ?? ''));
    if ($custom !== '' && $custom !== 'auto') {
        return $custom;
    }

    return schema_page_type_for_slug(cms_page_slug($page->page_name));
}

/**
 * Apply JSON-LD for static/CMS pages backed by the pages table.
 */
function apply_structured_data_for_cms_page(Page $page, ?string $canonicalUrl = null): void
{
    $slug = cms_page_slug($page->page_name);
    $url = $canonicalUrl ?: url($slug === 'home' ? '/' : $slug);

    init_structured_data_graph($slug === 'home');

    $title = trim((string) config('global.seo_title'));
    if ($title === '') {
        $title = trim((string) ($page->seo_title ?: $page->title ?: $page->page_name));
    }

    $description = trim((string) config('global.seo_description'));
    if ($description === '') {
        $description = schema_plain_text($page->seo_description ?: $page->description, 300);
    }

    $webPage = [
        '@type' => schema_resolve_page_type($page),
        '@id' => $url . '#webpage',
        'url' => $url,
        'name' => $title,
        'isPartOf' => ['@id' => schema_website_id()],
        'about' => ['@id' => schema_publisher_id()],
        'publisher' => ['@id' => schema_publisher_id()],
    ];

    if ($description !== '') {
        $webPage['description'] = $description;
    }

    if (!empty($page->updated_at)) {
        $modified = schema_iso_date($page->updated_at);
        if ($modified) {
            $webPage['dateModified'] = $modified;
        }
    }

    add_structured_data($webPage);

    $customJson = trim((string) ($page->schema_json ?? ''));
    if ($customJson !== '') {
        $decoded = json_decode($customJson, true);
        if (is_array($decoded)) {
            if (isset($decoded['@graph']) && is_array($decoded['@graph'])) {
                foreach ($decoded['@graph'] as $node) {
                    if (is_array($node)) {
                        add_structured_data($node);
                    }
                }
            } else {
                add_structured_data($decoded);
            }
        }
    }
}

function apply_structured_data_for_contact_page(): void
{
    init_structured_data_graph();

    $url = url('contact-us');
    $title = trim((string) config('global.seo_title'));
    $description = trim((string) config('global.seo_description'));

    $page = [
        '@type' => 'ContactPage',
        '@id' => $url . '#webpage',
        'url' => $url,
        'name' => $title !== '' ? $title : 'Contact Us',
        'isPartOf' => ['@id' => schema_website_id()],
        'publisher' => ['@id' => schema_publisher_id()],
    ];

    if ($description !== '') {
        $page['description'] = $description;
    }

    add_structured_data($page);
}

function apply_structured_data_for_home(): void
{
    $homePage = find_cms_page('home');
    if ($homePage) {
        apply_structured_data_for_cms_page($homePage, url('/'));
    } else {
        init_structured_data_graph(true);
        add_structured_data([
            '@type' => 'WebPage',
            '@id' => url('/') . '#webpage',
            'url' => url('/'),
            'name' => schema_site_name(),
            'isPartOf' => ['@id' => schema_website_id()],
            'publisher' => ['@id' => schema_publisher_id()],
        ]);
    }

    $recent = Post::query()
        ->where('is_active', 1)
        ->orderByDesc('id')
        ->limit(8)
        ->get(['title', 'slug', 'post_date']);

    if ($recent->isEmpty()) {
        return;
    }

    $items = [];
    foreach ($recent as $index => $post) {
        $items[] = [
            '@type' => 'ListItem',
            'position' => $index + 1,
            'url' => url('news-detail/' . $post->slug),
            'name' => (string) $post->title,
        ];
    }

    add_structured_data([
        '@type' => 'ItemList',
        '@id' => url('/') . '#highlighted-news',
        'name' => 'Latest news',
        'itemListElement' => $items,
    ]);
}

function apply_structured_data_for_news_index(?string $categoryName, ?string $pageUrl = null): void
{
    init_structured_data_graph();

    $url = $pageUrl ?: url('news' . (request()->category ? '?category=' . request()->category : ''));
    $title = trim((string) config('global.seo_title'));
    $description = trim((string) config('global.seo_description'));

    $collection = [
        '@type' => 'CollectionPage',
        '@id' => $url . '#webpage',
        'url' => $url,
        'name' => $title !== '' ? $title : ($categoryName ? $categoryName . ' News' : 'News'),
        'isPartOf' => ['@id' => schema_website_id()],
        'publisher' => ['@id' => schema_publisher_id()],
    ];

    if ($description !== '') {
        $collection['description'] = $description;
    }

    add_structured_data($collection);
}

function schema_authors_from_post_array(array $postDetail): array
{
    $authors = [];
    $mappings = $postDetail['author_mapping'] ?? [];

    foreach ($mappings as $mapping) {
        $name = trim((string) ($mapping['authors']['name'] ?? ''));
        if ($name === '') {
            continue;
        }
        $authors[] = [
            '@type' => 'Person',
            'name' => $name,
        ];
    }

    if ($authors === []) {
        $authors[] = [
            '@type' => 'Organization',
            'name' => schema_site_name(),
        ];
    }

    return $authors;
}

function apply_structured_data_for_news_article(array $postDetail): void
{
    init_structured_data_graph();

    $slug = (string) ($postDetail['slug'] ?? '');
    $articleUrl = url('news-detail/' . $slug);
    $headline = trim((string) ($postDetail['seo_title'] ?? $postDetail['title'] ?? ''));
    $description = schema_plain_text(
        $postDetail['seo_description'] ?? $postDetail['description'] ?? '',
        300
    );

    $imageFile = $postDetail['image'] ?? $postDetail['thumbnail_image'] ?? '';
    $images = [];
    if ($imageFile !== '') {
        $images[] = url('storage/app/uploads/post/' . $imageFile);
    }

    $published = schema_iso_date($postDetail['post_date'] ?? null);
    $modified = schema_iso_date($postDetail['updated_at'] ?? $postDetail['post_date'] ?? null);

    $article = [
        '@type' => 'NewsArticle',
        '@id' => $articleUrl . '#article',
        'mainEntityOfPage' => [
            '@type' => 'WebPage',
            '@id' => $articleUrl . '#webpage',
        ],
        'url' => $articleUrl,
        'headline' => $headline,
        'publisher' => ['@id' => schema_publisher_id()],
        'author' => schema_authors_from_post_array($postDetail),
        'isAccessibleForFree' => true,
    ];

    if ($description !== '') {
        $article['description'] = $description;
    }
    if ($images !== []) {
        $article['image'] = count($images) === 1 ? $images[0] : $images;
    }
    if ($published) {
        $article['datePublished'] = $published;
    }
    if ($modified) {
        $article['dateModified'] = $modified;
    }

    $keywords = trim((string) ($postDetail['seo_keywords'] ?? ''));
    if ($keywords !== '') {
        $article['keywords'] = $keywords;
    }

    add_structured_data($article);

    add_structured_data([
        '@type' => 'BreadcrumbList',
        '@id' => $articleUrl . '#breadcrumb',
        'itemListElement' => [
            [
                '@type' => 'ListItem',
                'position' => 1,
                'name' => 'Home',
                'item' => url('/'),
            ],
            [
                '@type' => 'ListItem',
                'position' => 2,
                'name' => 'News',
                'item' => url('news'),
            ],
            [
                '@type' => 'ListItem',
                'position' => 3,
                'name' => $headline,
                'item' => $articleUrl,
            ],
        ],
    ]);
}

function apply_structured_data_for_magazine(string $pageUrl, string $pageName): void
{
    $magazinePage = find_cms_page('magazine');
    if ($magazinePage) {
        apply_structured_data_for_cms_page($magazinePage, $pageUrl);

        return;
    }

    init_structured_data_graph();

    add_structured_data([
        '@type' => 'CollectionPage',
        '@id' => $pageUrl . '#webpage',
        'url' => $pageUrl,
        'name' => $pageName,
        'isPartOf' => ['@id' => schema_website_id()],
        'publisher' => ['@id' => schema_publisher_id()],
    ]);
}

/**
 * Render @graph JSON-LD script payload (without script tags).
 */
function structured_data_graph(): array
{
    $nodes = config('global.structured_data', []);

    if (!is_array($nodes) || $nodes === []) {
        return [];
    }

    return [
        '@context' => 'https://schema.org',
        '@graph' => array_values($nodes),
    ];
}