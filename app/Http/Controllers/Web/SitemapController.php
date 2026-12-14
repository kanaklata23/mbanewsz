<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Magazine;
use App\Models\Page;
use App\Models\Post;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function index(): Response
    {
        $urls = [];

        $staticPages = [
            ['loc' => url('/'), 'changefreq' => 'daily', 'priority' => '1.0'],
            ['loc' => url('news'), 'changefreq' => 'daily', 'priority' => '0.9'],
            ['loc' => url('magazine'), 'changefreq' => 'weekly', 'priority' => '0.9'],
            ['loc' => url('contact-us'), 'changefreq' => 'monthly', 'priority' => '0.7'],
        ];

        foreach ($staticPages as $page) {
            $urls[] = array_merge($page, ['lastmod' => now()->toAtomString()]);
        }

        foreach (Page::orderBy('id')->get(['page_name', 'updated_at']) as $cmsPage) {
            $slug = cms_page_slug($cmsPage->page_name);
            if (in_array($slug, ['home', 'magazine'], true) || $slug === '') {
                continue;
            }
            $urls[] = [
                'loc' => url($slug),
                'lastmod' => optional($cmsPage->updated_at)->toAtomString() ?? now()->toAtomString(),
                'changefreq' => 'monthly',
                'priority' => '0.6',
            ];
        }

        $categories = Category::where('status', 1)->orderBy('sequence')->get(['slug', 'updated_at']);
        foreach ($categories as $category) {
            $urls[] = [
                'loc' => url('news') . '?category=' . urlencode($category->slug),
                'lastmod' => optional($category->updated_at)->toAtomString() ?? now()->toAtomString(),
                'changefreq' => 'daily',
                'priority' => '0.8',
            ];
        }

        $posts = Post::where('is_active', 1)
            ->orderByDesc('id')
            ->get(['slug', 'updated_at']);

        foreach ($posts as $post) {
            if (empty($post->slug)) {
                continue;
            }
            $urls[] = [
                'loc' => url('news-detail/' . $post->slug),
                'lastmod' => optional($post->updated_at)->toAtomString() ?? now()->toAtomString(),
                'changefreq' => 'weekly',
                'priority' => '0.8',
            ];
        }

        foreach (magazineYears() as $year) {
            $lastMagazine = Magazine::where('is_active', 1)
                ->whereYear('magazine_date', $year)
                ->orderByDesc('magazine_date')
                ->first(['updated_at', 'magazine_date']);

            $urls[] = [
                'loc' => url('magazine') . '?year=' . $year,
                'lastmod' => optional($lastMagazine?->updated_at)->toAtomString()
                    ?? optional($lastMagazine?->magazine_date)->toAtomString()
                    ?? now()->toAtomString(),
                'changefreq' => 'monthly',
                'priority' => '0.7',
            ];

            foreach (array_keys(magazineMonthsForYear($year)) as $month) {
                $urls[] = [
                    'loc' => url('magazine') . '?year=' . $year . '&month=' . $month,
                    'lastmod' => optional($lastMagazine?->updated_at)->toAtomString()
                        ?? optional($lastMagazine?->magazine_date)->toAtomString()
                        ?? now()->toAtomString(),
                    'changefreq' => 'monthly',
                    'priority' => '0.6',
                ];
            }
        }

        $content = view('web.sitemap', ['urls' => $urls])->render();

        return response($content, 200)
            ->header('Content-Type', 'application/xml; charset=UTF-8');
    }
}
