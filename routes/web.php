<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LeadController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\SeoController;

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\DepartmentController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\SpotlightController;
use App\Http\Controllers\Admin\CaseStudyController;
use App\Http\Controllers\Admin\StepController;
use App\Http\Controllers\Admin\GuaranteeController;
use App\Http\Controllers\Admin\FaqController;
use App\Http\Controllers\Admin\ComparisonRowController;
use App\Http\Controllers\Admin\SecurityItemController;
use App\Http\Controllers\Admin\TestimonialController;
use App\Http\Controllers\Admin\SuccessStoryController;
use App\Http\Controllers\Admin\BlogController as AdminBlogController;
use App\Http\Controllers\Admin\LeadController as AdminLeadController;

/*
|--------------------------------------------------------------------------
| Public
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::post('/lead', [LeadController::class, 'store'])->middleware('throttle:8,1')->name('lead.store');
Route::get('/sitemap.xml', [SeoController::class, 'sitemap'])->name('sitemap');
Route::get('/robots.txt', [SeoController::class, 'robots']);
Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/{blog:slug}', [BlogController::class, 'show'])->name('blog.show');

/*
|--------------------------------------------------------------------------
| Admin
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->group(function () {

    // ---------- Auth ----------
    Route::middleware('guest')->group(function () {
        Route::get('login', [AuthController::class, 'showLogin'])->name('login');
        Route::post('login', [AuthController::class, 'login'])->name('login.attempt');
    });

    Route::middleware('auth')->group(function () {

        Route::post('logout', [AuthController::class, 'logout'])->name('logout');
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        // ---------- settings (key/value, edited as one form) ----------
        Route::get('settings', [SettingController::class, 'edit'])->name('settings.edit');
        Route::put('settings', [SettingController::class, 'update'])->name('settings.update');
        Route::post('settings/test-mail', [SettingController::class, 'testMail'])->name('settings.test-mail');

        // ---------- enquiries from the website form ----------
        Route::get('leads/export', [AdminLeadController::class, 'export'])->name('leads.export');
        Route::resource('leads', AdminLeadController::class)->only(['index', 'show', 'update', 'destroy']);

        // ---------- departments + nested roles ----------
        Route::resource('departments', DepartmentController::class)->except('show');
        // shallow: index/create/store under /departments/{department}/roles,
        // edit/update/destroy under /roles/{role}
        Route::resource('departments.roles', RoleController::class)
            ->shallow()
            ->except('show');

        // ---------- tables with sort + is_active ----------
        Route::patch('services/reorder', [ServiceController::class, 'reorder'])->name('services.reorder');
        Route::patch('services/{service}/toggle', [ServiceController::class, 'toggle'])->name('services.toggle');
        Route::resource('services', ServiceController::class)->except('show');

        Route::patch('spotlights/reorder', [SpotlightController::class, 'reorder'])->name('spotlights.reorder');
        Route::patch('spotlights/{spotlight}/toggle', [SpotlightController::class, 'toggle'])->name('spotlights.toggle');
        Route::resource('spotlights', SpotlightController::class)->except('show');

        Route::patch('case-studies/reorder', [CaseStudyController::class, 'reorder'])->name('case-studies.reorder');
        Route::patch('case-studies/{case_study}/toggle', [CaseStudyController::class, 'toggle'])->name('case-studies.toggle');
        Route::resource('case-studies', CaseStudyController::class)->except('show');

        Route::patch('success-stories/reorder', [SuccessStoryController::class, 'reorder'])->name('success-stories.reorder');
        Route::patch('success-stories/{success_story}/toggle', [SuccessStoryController::class, 'toggle'])->name('success-stories.toggle');
        Route::resource('success-stories', SuccessStoryController::class)->except('show');

        Route::patch('faqs/reorder', [FaqController::class, 'reorder'])->name('faqs.reorder');
        Route::patch('faqs/{faq}/toggle', [FaqController::class, 'toggle'])->name('faqs.toggle');
        Route::resource('faqs', FaqController::class)->except('show');

        Route::patch('testimonials/reorder', [TestimonialController::class, 'reorder'])->name('testimonials.reorder');
        Route::patch('testimonials/{testimonial}/toggle', [TestimonialController::class, 'toggle'])->name('testimonials.toggle');
        Route::resource('testimonials', TestimonialController::class)->except('show');

        // ---------- blog (newest first, no manual sort) ----------
        Route::patch('blogs/{blog}/toggle', [AdminBlogController::class, 'toggle'])->name('blogs.toggle');
        Route::resource('blogs', AdminBlogController::class)->except('show');

        // ---------- tables with sort only ----------
        Route::patch('steps/reorder', [StepController::class, 'reorder'])->name('steps.reorder');
        Route::resource('steps', StepController::class)->except('show');

        Route::patch('guarantees/reorder', [GuaranteeController::class, 'reorder'])->name('guarantees.reorder');
        Route::resource('guarantees', GuaranteeController::class)->except('show');

        Route::patch('comparison-rows/reorder', [ComparisonRowController::class, 'reorder'])->name('comparison-rows.reorder');
        Route::resource('comparison-rows', ComparisonRowController::class)->except('show');

        Route::patch('security-items/reorder', [SecurityItemController::class, 'reorder'])->name('security-items.reorder');
        Route::resource('security-items', SecurityItemController::class)->except('show');
    });
});