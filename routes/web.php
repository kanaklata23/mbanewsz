<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\AuthorController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\Cms;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\CommonController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\MagazineController as AdminMagazineController;
use App\Http\Controllers\Admin\ScriptController;
use App\Http\Controllers\Admin\TagController;
use App\Http\Controllers\Web\HomeController;
use App\Http\Controllers\Web\MagazineController;
use App\Http\Controllers\Web\NewsController;
use App\Http\Controllers\Web\SitemapController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

//Route::get('/', function () {
//    return view('welcome');
//});

Route::get('storage/app/{path}', [CommonController::class, 'serve_upload'])
    ->where('path', '.*');

Route::get('/', [HomeController::class, 'index']);
Route::get('sitemap', [SitemapController::class, 'index']);
Route::get('sitemap.xml', [SitemapController::class, 'index']);
Route::get('about-us', [HomeController::class, 'about_us']);
Route::get('contact-us', [HomeController::class, 'contact_us']);
Route::get('contact-register', [HomeController::class, 'contact_register']);
Route::get('privacy-policy', [HomeController::class, 'privacy_policy']);
Route::get('terms-condition', [HomeController::class, 'terms_condition']);
Route::get('editorial-policy', [HomeController::class, 'editorial_policy']);
Route::get('corrections', [HomeController::class, 'corrections']);
Route::get('advertise-with-us', [HomeController::class, 'advertise_with_us']);
Route::post('subscribe-newsletter', [HomeController::class, 'subscribe_newsletter']);
Route::post('contact-form-submit', [HomeController::class, 'contact_form_submit']);
Route::post('contact-register-submit', [HomeController::class, 'contact_register_submit']);

Route::get('news', [NewsController::class, 'index']);
Route::get('load-more-data', [NewsController::class, 'loadMoreData']);
Route::get('news-detail/{newsSlug}', [NewsController::class, 'newsDetail']);
Route::get('news/update_post_share', [NewsController::class, 'PostShare']);
Route::post('news-comment', [NewsController::class, 'news_comment']);
Route::get('news-comment-section', [NewsController::class, 'news_comment_section']);
Route::get('search', [NewsController::class, 'search']);
Route::get('load-more-search-data', [NewsController::class, 'loadMoreSearchData']);

Route::get('magazine', [MagazineController::class, 'index'])->name('magazine.index');
Route::get('magazine/{year}', [MagazineController::class, 'yearArchive'])
    ->where('year', '[0-9]{4}')
    ->name('magazine.year');

Route::get('update_views', [HomeController::class, 'update_views']);

Route::middleware('prevent-back')->prefix('admin')->group(function () {
    Route::middleware('adminAuth')->group(function () {
        Route::get('login', [AuthController::class, 'login'])->name("login");
        Route::post('verify_login', [AuthController::class, 'verifyLogin']);
    });

    Route::middleware('adminAll')->group(function () {
        Route::get('/', [DashboardController::class, 'index']);
        Route::get('dashboard', [DashboardController::class, 'index']);
        Route::get('profile', [ProfileController::class,'index']);
        Route::post('profile/save_profile', [ProfileController::class,'save_profile']);
        Route::get('security', [ProfileController::class,'security']);
        Route::post('security/save_change_password', [ProfileController::class,'save_change_password']);
        Route::get('logout', [DashboardController::class, 'logout']);

        // Category Routes
        Route::get('categories', [CategoryController::class, 'list']);
        Route::get('category/form', [CategoryController::class, 'form']);
        Route::get('category/form/{id}', [CategoryController::class, 'form']);
        Route::post('category/save', [CategoryController::class, 'save']);
        // Tag Routes
        Route::get('tag', [TagController::class, 'list']);
        Route::get('tag/form', [TagController::class, 'form']);
        Route::get('tag/form/{id}', [TagController::class, 'form']);
        Route::post('tag/save', [TagController::class, 'save']);
        // Author Routes
        Route::get('author', [AuthorController::class, 'list']);
        Route::get('author/form', [AuthorController::class, 'form']);
        Route::get('author/form/{id}', [AuthorController::class, 'form']);
        Route::post('author/save', [AuthorController::class, 'save']);
        // Script Routes
        Route::get('script', [ScriptController::class, 'list']);
        Route::get('script/form', [ScriptController::class, 'form']);
        Route::get('script/form/{id}', [ScriptController::class, 'form']);
        Route::post('script/save', [ScriptController::class, 'save']);
        // Magazine Routes
        Route::get('magazine', [AdminMagazineController::class, 'list']);
        Route::get('magazine/form', [AdminMagazineController::class, 'form']);
        Route::get('magazine/form/{id}', [AdminMagazineController::class, 'form']);
        Route::post('magazine/save', [AdminMagazineController::class, 'save']);
        Route::get('magazine/delete/{id}', [AdminMagazineController::class, 'delete']);
        // Post Routes
        Route::get('posts', [PostController::class, 'list']);
        Route::get('posts/form', [PostController::class, 'form']);
        Route::get('posts/form/{id}', [PostController::class, 'form']);
        Route::post('posts/save', [PostController::class, 'save']);
        Route::post('posts/search_tags', [PostController::class, 'search_tags']);
        Route::post('posts/search_author', [PostController::class, 'search_author']);
        Route::get('posts/post-review', [PostController::class, 'post_review']);
        Route::get('posts/review_delete/{id}', [PostController::class, 'review_delete']);
        //CMS Routes
        Route::get('cms/contact-enquiries', [Cms::class, 'contact_enquiry']);
        Route::get('cms/join-us-registrations', [Cms::class, 'join_us_registrations']);
        Route::get('cms/social-media', [Cms::class, 'social_media']);
        Route::post('cms/social-media/save', [Cms::class, 'save_social_media']);
        Route::get('cms/contact-details', [Cms::class, 'contact_details']);
        Route::post('cms/contact-details/save', [Cms::class, 'save_contact_details']);

        Route::get('cms/about-us', [Cms::class, 'about_us']);
        Route::post('cms/about-us/save', [Cms::class, 'save_about_us']);
        
        Route::get('cms/pages', [Cms::class, 'pages']);
        Route::get('cms/pages/form/{id}', [Cms::class, 'pages_form']);
        Route::post('cms/pages/save', [Cms::class, 'save_pages_us']);

    });
});

Route::prefix('common')->group(function () {
    Route::post('upload_files', [CommonController::class, 'upload_files']);
    Route::post('upload_ckeditor_image', [CommonController::class, 'upload_ckeditor_image']);
});