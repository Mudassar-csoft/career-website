<?php

namespace App\Providers;

use App\Models\Alumni;
use App\Models\Collaborator;
use App\Models\Faq;
use App\Models\FaqCategory;
use App\Models\GalleryCategory;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        RateLimiter::for('lead-submissions', function (Request $request) {
            if (! $request->filled('lead_type')) {
                return Limit::none();
            }

            $limitResponse = fn (Request $request, array $headers) => response()->json([
                'message' => 'Please wait a few minutes before submitting another request.',
            ], 429, $headers);

            return [
                // Protect the endpoint from rapid automated traffic, including failed submissions.
                Limit::perMinute(30)->by('lead-v2-attempt-ip:'.$request->ip())->response($limitResponse),
                // Only accepted requests count against these visitor limits.
                Limit::perMinutes(10, 8)->by('lead-v2-ip:'.$request->ip())
                    ->after(fn ($response) => $response->isSuccessful())
                    ->response($limitResponse),
                Limit::perHour(20)->by('lead-v2-ip-hour:'.$request->ip())
                    ->after(fn ($response) => $response->isSuccessful())
                    ->response($limitResponse),
                Limit::perDay(3)->by('lead-v2-email:'.strtolower((string) $request->input('email')))
                    ->after(fn ($response) => $response->isSuccessful())
                    ->response($limitResponse),
            ];
        });

        $hasAlumniTable = Schema::hasTable('alumni');
        $hasCollaboratorsTable = Schema::hasTable('collaborators');
        $hasFaqTables = Schema::hasTable('faq_categories') && Schema::hasTable('faqs');
        $hasGalleryTables = Schema::hasTable('gallery_categories') && Schema::hasTable('gallery_images');

        View::composer('pages.*', function ($view) use ($hasAlumniTable, $hasCollaboratorsTable, $hasFaqTables, $hasGalleryTables) {
            $view->with([
                'alumni' => $hasAlumniTable ? Alumni::latest()->get() : collect(),
                'collaborators' => $hasCollaboratorsTable ? Collaborator::latest()->get() : collect(),
                'siteFaqCategories' => $hasFaqTables
                    ? FaqCategory::query()
                        ->where('is_active', true)
                        ->withCount([
                            'faqs' => fn ($query) => $query->where('is_active', true),
                        ])
                        ->orderBy('sort_order')
                        ->orderBy('name')
                        ->get()
                    : collect(),
                'siteFaqItems' => $hasFaqTables
                    ? Faq::query()
                        ->with('category')
                        ->where('is_active', true)
                        ->whereHas('category', fn ($query) => $query->where('is_active', true))
                        ->orderBy('sort_order')
                        ->orderBy('id')
                        ->get()
                    : collect(),
                'siteGalleryCategories' => $hasGalleryTables
                    ? GalleryCategory::query()
                        ->where('is_active', true)
                        ->with([
                            'images' => fn ($query) => $query
                                ->where('is_active', true)
                                ->orderBy('sort_order')
                                ->orderBy('id'),
                        ])
                        ->orderBy('sort_order')
                        ->orderBy('name')
                        ->get()
                    : collect(),
            ]);
        });
    }
}
