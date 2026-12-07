<?php

use App\Http\Controllers\BlogImageMediaController;
use App\Http\Controllers\BlogMediaController;
use App\Http\Controllers\CourseMediaController;
use App\Http\Controllers\CoworkingInquiryController;
use App\Http\Controllers\EventMediaController;
use App\Http\Controllers\EventRegistrationController;
use App\Http\Controllers\ExamInquiryController;
use App\Http\Controllers\GalleryMediaController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PartnerInquiryController;
use App\Http\Controllers\PublicBlogController;
use App\Http\Controllers\PublicCourseController;
use App\Http\Controllers\PublicFaqController;
use App\Http\Controllers\PublicJobApplicationController;
use App\Http\Controllers\PublicJobPlacementController;
use App\Http\Controllers\PublicNewsController;
use App\Http\Controllers\PublicSuccessStoryController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\SubscriberController;
use App\Http\Controllers\SuccessStoryMediaController;
use App\Http\Controllers\VerificationController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');

Route::post('/subscribe', [SubscriberController::class, 'store'])
    ->middleware('throttle:lead-submissions')
    ->name('subscribers.store');
Route::get('/leads/confirm/{token}', [SubscriberController::class, 'confirm'])->name('leads.confirm');
Route::post('/job-applications', [PublicJobApplicationController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('job-applications.store');
Route::post('/partner-inquiries', [PartnerInquiryController::class, 'store'])->name('partner-inquiries.store');
Route::post('/coworking-inquiries', [CoworkingInquiryController::class, 'store'])->name('coworking-inquiries.store');
Route::post('/exam-inquiries', [ExamInquiryController::class, 'store'])->name('exam-inquiries.store');

Route::get('/events', [EventRegistrationController::class, 'index'])->name('events');
Route::get('/event-image/{image}', [EventMediaController::class, 'show'])->name('events.image');
Route::get('/blog-image/{blog}', [BlogMediaController::class, 'show'])->name('blogs.image');
Route::get('/blog-gallery-image/{image}', [BlogImageMediaController::class, 'show'])->name('blog-images.show');
Route::get('/course-image/{course}', [CourseMediaController::class, 'show'])->name('courses.image');
Route::get('/gallery-image/{image}', [GalleryMediaController::class, 'show'])->name('gallery.image');
Route::get('/success-story-image/{successStory}', [SuccessStoryMediaController::class, 'show'])->name('success-stories.image');
Route::get('/api/verifications/{verificationId}', [VerificationController::class, 'show'])->name('verifications.lookup');
Route::get('/events/register/{token}/upload-fee', [EventRegistrationController::class, 'showUploadFee'])->name('events.upload-fee');
Route::post('/events/register/{token}/upload-fee', [EventRegistrationController::class, 'uploadFee'])->name('events.upload-fee');
Route::get('/events/{event:slug}', [EventRegistrationController::class, 'show'])->name('events.show');
Route::post('/events/{event:slug}/register', [EventRegistrationController::class, 'register'])->name('events.register');

Route::get('/courses-certifications', [PublicCourseController::class, 'index'])->name('courses-certifications');
Route::get('/course-detail/{course:slug}', [PublicCourseController::class, 'show'])->name('course-detail');

Route::get('/news', [PublicNewsController::class, 'index'])->name('news');
Route::get('/news-detail/{news:slug}', [PublicNewsController::class, 'show'])->name('news-detail');

Route::get('/blogs', [PublicBlogController::class, 'index'])->name('blogs');
Route::get('/blog-detail/{blog:slug}', [PublicBlogController::class, 'show'])->name('blog-detail');
Route::get('/faqs', [PublicFaqController::class, 'index'])->name('faqs');

$pages = [
    ['uri' => '/ambassador-program', 'view' => 'pages.ambassador-program', 'name' => 'ambassador-program'],
    ['uri' => '/contact-us', 'view' => 'pages.contact-us', 'name' => 'contact-us'],
    ['uri' => '/coworking-space', 'view' => 'pages.coworking-space', 'name' => 'coworking-space'],
    ['uri' => '/gallery', 'view' => 'pages.gallery', 'name' => 'gallery'],
    ['uri' => '/how-to-pay', 'view' => 'pages.how-to-pay', 'name' => 'how-to-pay'],
    ['uri' => '/kryterion', 'view' => 'pages.kryterion', 'name' => 'kryterion'],
    ['uri' => '/pearson-vue', 'view' => 'pages.pearson-vue', 'name' => 'pearson-vue'],
    ['uri' => '/psi-exam', 'view' => 'pages.psi-exam', 'name' => 'psi-exam'],
    ['uri' => '/verifications', 'view' => 'pages.verifications', 'name' => 'verifications'],
    ['uri' => '/category', 'view' => 'pages.category', 'name' => 'category'],
    ['uri' => '/event-detail', 'view' => 'pages.event-detail', 'name' => 'event-detail'],
    ['uri' => '/privacy-policy', 'view' => 'pages.privacy-policy', 'name' => 'privacy-policy'],
    ['uri' => '/term-conditions', 'view' => 'pages.term-conditions', 'name' => 'term-conditions'],
];

foreach ($pages as $page) {
    Route::view($page['uri'], $page['view'])->name($page['name']);
}

Route::get('/about-us', [HomeController::class, 'about'])->name('about');
Route::get('/404', fn () => response()->view('errors.404', [], 404))->name('404');

Route::get('/study-abroad', [PublicCourseController::class, 'studyAbroad'])->name('study-abroad');
Route::get('/stories', [PublicSuccessStoryController::class, 'index'])->name('stories');
Route::get('/job-placement', [PublicJobPlacementController::class, 'index'])->name('job-placement');

// Consolidate legacy public-directory and service URLs into one canonical route.
Route::redirect('/verification', '/verifications', 301);
Route::redirect('/Workspace', '/coworking-space', 301);
Route::redirect('/workspace', '/coworking-space', 301);
Route::redirect('/public/verifications', '/verifications', 301);
Route::redirect('/public/verification', '/verifications', 301);
Route::redirect('/public/Workspace', '/coworking-space', 301);
Route::redirect('/public/workspace', '/coworking-space', 301);
Route::get('/public/index.php/{path?}', function (?string $path) {
    return redirect('/'.ltrim($path ?? '', '/'), 301);
})->where('path', '.*');
Route::get('/index.php/{path?}', function (?string $path) {
    return redirect('/'.ltrim($path ?? '', '/'), 301);
})->where('path', '.*');
Route::get('/public/{path?}', function (?string $path) {
    return redirect('/'.ltrim($path ?? '', '/'), 301);
})->where('path', '.*');

Route::redirect('/index.html', '/', 301);
Route::redirect('/about-us.html', '/about-us', 301);
Route::redirect('/ambassador-program.html', '/ambassador-program', 301);
Route::redirect('/contact-us.html', '/contact-us', 301);
Route::redirect('/Courses-Certifications.html', '/courses-certifications', 301);
Route::redirect('/coworking-space.html', '/coworking-space', 301);
Route::redirect('/gallery.html', '/gallery', 301);
Route::redirect('/how-to-pay.html', '/how-to-pay', 301);
Route::redirect('/job-placement.html', '/job-placement', 301);
Route::redirect('/Kryterion.html', '/kryterion', 301);
Route::redirect('/Person-Vue.html', '/pearson-vue', 301);
Route::redirect('/PSI-Exam.html', '/psi-exam', 301);
Route::redirect('/study-abroad.html', '/study-abroad', 301);
Route::redirect('/Verifications.html', '/verifications', 301);
Route::redirect('/stories.html', '/stories', 301);
Route::redirect('/course-detail.html', '/course-detail', 301);
Route::redirect('/news-detail.html', '/news-detail', 301);
Route::redirect('/news.html', '/news', 301);
Route::redirect('/events.html', '/events', 301);
Route::redirect('/category.html', '/category', 301);
Route::redirect('/event-detail.html', '/event-detail', 301);
Route::redirect('/faqs.html', '/faqs', 301);
Route::redirect('/404.html', '/404', 301);
Route::redirect('/privacy-policy.html', '/404', 301);
