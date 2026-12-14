<?php

use App\Models\Category;
use App\Models\ContactDetail;
use App\Models\Magazine;
use App\Models\Page;
use App\Models\Post;
use App\Models\Script;
use Carbon\Carbon;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Writable upload root — must be the same tree the site serves at /storage/app/.
 */
function uploads_disk_root(): string
{
    $configured = env('UPLOADS_DISK_ROOT');
    if (is_string($configured) && $configured !== '') {
        return rtrim($configured, '/\\');
    }

    $candidates = array_unique([
        public_path('storage/app'),
        base_path('storage/app'),
        
        storage_path('app'),
    ]);

    foreach ($candidates as $candidate) {
        if (!file_exists($candidate)) {
            continue;
        }

        $resolved = is_link($candidate) ? realpath($candidate) : realpath($candidate);
        if ($resolved && is_dir($resolved . '/uploads/post')) {
            return $resolved;
        }
    }

    ensure_public_storage_symlink();

    foreach ($candidates as $candidate) {
        if (!is_dir($candidate)) {
            continue;
        }
        $resolved = realpath($candidate);
        if ($resolved !== false) {
            return $resolved;
        }
    }

    return storage_path('app');
}

/**
 * Expose storage/app at public/storage/app so url('storage/app/...') works.
 */
function ensure_public_storage_symlink(): void
{
    $storageDir = public_path('storage');

    if (file_exists($storageDir) && !is_dir($storageDir)) {
        unlink($storageDir);
    }

    if (!is_dir($storageDir)) {
        mkdir($storageDir, 0755, true);
    }

    $link = $storageDir . DIRECTORY_SEPARATOR . 'app';

    if (is_link($link)) {
        return;
    }

    if (is_dir($link)) {
        return;
    }

    if (file_exists($link)) {
        unlink($link);
    }

    if (@symlink('../../storage/app', $link)) {
        return;
    }

    // Shared hosts (e.g. Hostinger) often disable symlinks — write under public/storage/app.
    mkdir($link, 0755, true);
}

function ensure_upload_directories(): void
{
    ensure_public_storage_symlink();

    $root = uploads_disk_root();
    $dirs = [
        'uploads/temp',
        'uploads/post',
        'uploads/post/medium',
        'uploads/post/small',
        'uploads/ckeditor',
        'uploads/author',
        'uploads/category',
        'uploads/about',
        'uploads/magazine',
    ];

    foreach ($dirs as $dir) {
        $path = $root . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $dir);
        if (!is_dir($path)) {
            mkdir($path, 0755, true);
        }
    }
}

function upload_asset(string $path): string
{
    return url('storage/app/' . ltrim($path, '/'));
}

function formatErrors($errors = [])
{
    $error_array = [];

    if (count($errors) > 0) {
        foreach ($errors as $k => $v) {
            $error_array[$k] = $v[0];
        }
    }

    return $error_array;
}

function createSlug($id = '', $name = '', $table_name = '')
{
    $count = 0;
    $name = Str::slug($name);
    $slug_name = $name; // Create temp name
    while (true) {
        $result = DB::table($table_name)
            ->select('id')
            ->when($id, function ($q) use ($id) {
                $q->where('id', '!=', $id);
            })
            ->where('slug', $slug_name)
            ->count();

        if ($result == 0) break;

        $slug_name = $name . '-' . (++$count);;
    }
    return $slug_name; // Return temp name
}

function pagination($total, $per_page = 10, $page = 1, $url = '?')
{
    $adjacents = "2";
    $page = ($page == 0 ? 1 : $page);
    $start = ($page - 1) * $per_page;
    $prev = $page - 1;
    $next = $page + 1;
    $lastpage = ceil($total / $per_page);
    $lpm1 = $lastpage - 1;
    $pagination = '';
    //paginate_button current
    if ($lastpage > 1) {
        $pagination .= '<div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 m-2">
                                <div class="col-lg-10 col-md-10 col-sm-12 col-xs-12" style="float:left">';
        $pagination .= "<ul class='pagination'>";
        if ($lastpage < 7 + ($adjacents * 2)) {
            for ($counter = 1; $counter <= $lastpage; $counter++) {
                if ($counter == $page)
                    $pagination .= "<li class='paginate_button page-item active'><a class='current page-link'>$counter</a></li>";
                else
                    $pagination .= "<li class='paginate_button page-item'><a href='{$url}page=$counter' class='page-link'>$counter</a></li>";
            }
        } elseif ($lastpage > 5 + ($adjacents * 2)) {
            if ($page < 1 + ($adjacents * 2)) {
                for ($counter = 1; $counter < 4 + ($adjacents * 2); $counter++) {
                    if ($counter == $page)
                        $pagination .= "<li class='paginate_button page-item active'><a class='current page-link'>$counter</a></li>";
                    else
                        $pagination .= "<li class='paginate_button page-item'><a href='{$url}page=$counter' class='page-link'>$counter</a></li>";
                }
                $pagination .= "<li class='dot' style='padding: 0px 10px;float: left;'>...</li>";
                $pagination .= "<li class='paginate_button page-item'><a href='{$url}page=$lpm1' class='page-link'>$lpm1</a></li>";
                $pagination .= "<li class='paginate_button page-item'><a href='{$url}page=$lastpage' class='page-link'>$lastpage</a></li>";
            } elseif ($lastpage - ($adjacents * 2) > $page && $page > ($adjacents * 2)) {
                $pagination .= "<li class='paginate_button page-item'><a href='{$url}page=1' class='page-link'>1</a></li>";
                $pagination .= "<li class='paginate_button page-item'><a href='{$url}page=2' class='page-link'>2</a></li>";
                $pagination .= "<li class='dot' style='padding: 0px 10px;float: left;'>...</li>";
                for ($counter = $page - $adjacents; $counter <= $page + $adjacents; $counter++) {
                    if ($counter == $page)
                        $pagination .= "<li class='paginate_button page-item active'><a class='current page-link'>$counter</a></li>";
                    else
                        $pagination .= "<li class='paginate_button page-item'><a href='{$url}page=$counter' class='page-link'>$counter</a></li>";
                }
                $pagination .= "<li class='dot' style='padding: 0px 10px;float: left;'>..</li>";
                $pagination .= "<li class='paginate_button page-item'><a href='{$url}page=$lpm1' class='page-link'>$lpm1</a></li>";
                $pagination .= "<li class='paginate_button page-item'><a href='{$url}page=$lastpage' class='page-link'>$lastpage</a></li>";
            } else {
                $pagination .= "<li class='paginate_button page-item'><a href='{$url}page=1' class='page-link'>1</a></li>";
                $pagination .= "<li class='paginate_button page-item'><a href='{$url}page=2' class='page-link'>2</a></li>";
                $pagination .= "<li class='dot' style='padding: 0px 10px;float: left;'>..</li>";
                for ($counter = $lastpage - (2 + ($adjacents * 2)); $counter <= $lastpage; $counter++) {
                    if ($counter == $page)
                        $pagination .= "<li class='paginate_button page-item active'><a class='current page-link'>$counter</a></li>";
                    else
                        $pagination .= "<li class='paginate_button page-item'><a href='{$url}page=$counter' class='page-link'>$counter</a></li>";
                }
            }
        }
        if ($page < $counter - 1) {
            $pagination .= "<li class='paginate_button page-item next'><a href='{$url}page=$next' class='page-link'>Next</a></li>";
            $pagination .= "<li class='paginate_button page-item previous'><a href='{$url}page=$lastpage' class='page-link'>Last</a></li>";
        } else {
            $pagination .= "<li class='paginate_button page-item next'><a class='current page-link'>Next</a></li>";
            $pagination .= "<li class='paginate_button page-item previous'><a class='current page-link'>Last</a></li>";
        }
        $pagination .= "</ul>";
        $pagination .= '</div></div>';
    }
    return $pagination;
}

function primaryBadge($name = '')
{
    return '<span class="badge bg-label-primary">' . $name . '</span>';
}

function successBadge($name = '')
{
    return '<span class="badge bg-label-success">' . $name . '</span>';
}

function dangerBadge($name = '')
{
    return '<span class="badge bg-label-danger">' . $name . '</span>';
}

function warningBadge($name = '')
{
    return '<span class="badge bg-label-warning">' . $name . '</span>';
}

function categoryListTree($id = '')
{
    $categories = Category::with('children')->where('parent_id', 0)->where('status', 1)->when($id, function ($query) use ($id) {
        return $query->where('id', '!=', $id);
    })->orderBy('id', 'desc')->get();

    $categoryTree = buildCategoryTree($categories);

    return $categoryTree;
}

function buildCategoryTree($categories, $parent = null)
{
    $tree = [];

    foreach ($categories as $category) {
        $node = $category;

        if ($category->children->count() && ($parent === null || $parent == $category->parent_id)) {
            $node['children'] = buildCategoryTree($category->children, $category->id);
        }

        $tree[] = $node;
    }

    return $tree;
}

function limitCharacters($inputString, $limit) {
    if (strlen($inputString) <= $limit) {
        return $inputString;
    } else {
        $truncatedString = substr($inputString, 0, $limit);
        $truncatedString .= '...';

        return $truncatedString;
    }
}


function contactDetails(){
    $contactDetails = ContactDetail::get()->first();
    return $contactDetails;
}

function cms_page_slug(?string $pageName): string
{
    return Str::slug((string) $pageName);
}

function find_cms_page(string $slug): ?Page
{
    static $pagesBySlug = null;

    if ($pagesBySlug === null) {
        $pagesBySlug = Page::orderBy('id')->get()->keyBy(function (Page $page) {
            return cms_page_slug($page->page_name);
        });
    }

    return $pagesBySlug->get($slug);
}

function cms_footer_pages()
{
    return Page::orderBy('id')
        ->get()
        ->filter(function (Page $page) {
            $slug = cms_page_slug($page->page_name);
            return !in_array($slug, ['home', 'magazine'], true);
        })
        ->map(function (Page $page) {
            $slug = cms_page_slug($page->page_name);
            return [
                'slug' => $slug,
                'label' => trim(str_replace('-', ' ', (string) $page->page_name)),
                'url' => url($slug),
            ];
        })
        ->values();
}

function categoryList(){
    return Category::where('parent_id', 0)
        ->where('status', 1)
        ->orderBy('sequence', 'asc')
        ->with(['children' => function ($query) {
            $query->where('status', 1)->orderBy('sequence', 'asc');
        }])
        ->get();
}

/**
 * Slugs to match when listing posts for a category URL.
 * Parent with children → all active child slugs (plus parent for legacy assignments).
 * Leaf category → that slug only.
 */
function categorySlugsForPostFilter(?string $slug): array
{
    if ($slug === null || $slug === '') {
        return [];
    }

    $category = Category::where('slug', $slug)->first();
    if (!$category) {
        return [$slug];
    }

    $childSlugs = Category::where('parent_id', $category->id)
        ->where('status', 1)
        ->pluck('slug')
        ->all();

    if ($childSlugs !== []) {
        return array_values(array_unique(array_merge($childSlugs, [$category->slug])));
    }

    return [$category->slug];
}

function magazineYears(): array
{
    return Magazine::query()
        ->where('is_active', 1)
        ->select(DB::raw('YEAR(magazine_date) as year'))
        ->distinct()
        ->orderBy('year', 'desc')
        ->pluck('year')
        ->map(fn ($y) => (int) $y)
        ->values()
        ->all();
}

/**
 * @return array<int, string> month number => full month name
 */
function magazineMonthsForYear(int $year): array
{
    $months = Magazine::query()
        ->where('is_active', 1)
        ->whereYear('magazine_date', $year)
        ->select(DB::raw('MONTH(magazine_date) as month'))
        ->distinct()
        ->orderBy('month', 'asc')
        ->pluck('month')
        ->map(fn ($m) => (int) $m)
        ->values()
        ->all();

    $result = [];
    foreach ($months as $month) {
        $result[$month] = Carbon::create(null, $month, 1)->format('F');
    }

    return $result;
}

function write_header_script()
{
    $script = Script::where('script_type', 1)->get()->toArray(); 
    if (!empty($script[0])) {
        return $script;
    } else {
        return '';
    }
}

function write_footer_script()
{
    $script = Script::where('script_type',3)->get()->toArray();  
    if (!empty($script[0])) {
        return $script;
    } else {
        return '';
    }

}

function write_after_body_script()
{
    $script = Script::where('script_type',2)->get()->toArray(); 
    if (!empty($script[0])) {
        return $script;
    } else {
        return '';
    }
}

function side_panel_advertisement_script()
{
    $script = Script::where('script_type',5)->first(); 
    if (!empty($script)) {
        return $script;
    } else {
        return '';
    }

}

function detail_page_advertisement_script()
{
    $script = Script::where('script_type',4)->first(); 
    if (!empty($script)) {
        return $script;
    } else {
        return '';
    }

}

/**
 * Apply SEO meta from a page/post/category/contact record into global config.
 * Falls back to the provided defaults, then existing config values.
 */
function apply_seo_meta($source = null, array $fallback = []): void
{
    if (is_object($source)) {
        $data = method_exists($source, 'toArray') ? $source->toArray() : (array) $source;
    } else {
        $data = (array) $source;
    }

    $title = trim((string) ($data['seo_title'] ?? ''));
    $description = trim((string) ($data['seo_description'] ?? ''));
    $keywords = trim((string) ($data['seo_keywords'] ?? ''));

    if ($title === '') {
        $title = trim((string) ($fallback['title'] ?? ''));
    }
    if ($description === '') {
        $description = trim((string) ($fallback['description'] ?? ''));
    }
    if ($keywords === '') {
        $keywords = trim((string) ($fallback['keywords'] ?? ''));
    }

    if ($title !== '') {
        Config::set('global.seo_title', $title);
    }
    if ($description !== '') {
        Config::set('global.seo_description', $description);
    }
    if ($keywords !== '') {
        Config::set('global.seo_keywords', $keywords);
    }
}

/**
 * Active Daily News subcategories for the home topic bar and filters.
 * If any are flagged show_at_home, only those are returned.
 *
 * @return \Illuminate\Support\Collection<int, Category>
 */
function dailyNewsHomeSubcategories()
{
    $dailyNews = Category::query()
        ->where('slug', 'daily-news')
        ->where('status', 1)
        ->first();

    if (!$dailyNews) {
        return collect();
    }

    $children = Category::query()
        ->where('parent_id', $dailyNews->id)
        ->where('status', 1)
        ->orderBy('sequence')
        ->orderBy('category_name')
        ->get();

    $flagged = $children->where('show_at_home', 1);

    return $flagged->isNotEmpty() ? $flagged->values() : $children;
}

/**
 * Active posts assigned to a category tree (parent slug includes its children).
 *
 * @return \Illuminate\Database\Eloquent\Collection<int, Post>
 */
function postsForCategoryTree(string $categorySlug, ?int $limit = null)
{
    $slugs = categorySlugsForPostFilter($categorySlug);
    if ($slugs === []) {
        return collect();
    }

    $query = Post::query()
        ->with(['categoryMapping.category', 'authorMapping.authors'])
        ->where('is_active', 1)
        ->whereHas('categoryMapping.category', function ($q) use ($slugs) {
            $q->whereIn('slug', $slugs);
        })
        ->orderByDesc('post_date')
        ->orderByDesc('id');

    if ($limit !== null) {
        $query->limit($limit);
    }

    return $query->get();
}

function postPrimaryCategoryName($post): string
{
    $names = postCategoryNames($post);

    return $names[0] ?? 'News';
}

/**
 * All category names assigned to a post (for home filters / cards).
 *
 * @return list<string>
 */
function postCategoryNames($post): array
{
    if (is_array($post)) {
        $mapping = $post['category_mapping'] ?? [];
    } else {
        $mapping = $post->categoryMapping ?? $post->category_mapping ?? [];
    }

    $names = [];
    if (!is_iterable($mapping)) {
        return $names;
    }

    foreach ($mapping as $row) {
        if (is_array($row)) {
            $name = $row['category']['category_name'] ?? null;
        } else {
            $name = $row->category->category_name ?? null;
        }
        if (is_string($name) && $name !== '') {
            $names[] = $name;
        }
    }

    return array_values(array_unique($names));
}

// require_once __DIR__ . '/SchemaHelper.php';
