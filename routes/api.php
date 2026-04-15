<?php

use App\Http\Controllers\AcademicController;
use App\Http\Controllers\AchievementController;
use App\Http\Controllers\AdmissionEnquiryController;
use App\Http\Controllers\AdmissionItemController;
use App\Http\Controllers\AdmissionSectionController;
use App\Http\Controllers\Auth\AdminAuthenticatedSessionController;
use App\Http\Controllers\BestPracticeUploadController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\FacultyController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\HeroSlideController;
use App\Http\Controllers\HomepageBannerController;
use App\Http\Controllers\HomepageController;
use App\Http\Controllers\NaacScoreUploadController;
use App\Http\Controllers\NewsTickerController;
use App\Http\Controllers\NoticeController;
use App\Http\Controllers\PageDataController;
use App\Http\Controllers\PlacementPartnerController;
use App\Http\Controllers\PlacementYearStatController;
use App\Http\Controllers\SssReportUploadController;
use App\Http\Controllers\TestimonialController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
*/
Route::middleware('web')->prefix('auth')->group(function (): void {
    Route::get('/csrf-token', [AdminAuthenticatedSessionController::class, 'csrfToken']);
    Route::post('/login', [AdminAuthenticatedSessionController::class, 'store']);

    Route::middleware('auth')->group(function (): void {
        Route::get('/me', [AdminAuthenticatedSessionController::class, 'show']);
        Route::post('/logout', [AdminAuthenticatedSessionController::class, 'destroy']);
    });
});

/*
|--------------------------------------------------------------------------
| Admin API Routes (Authenticated)
|--------------------------------------------------------------------------
*/
Route::middleware(['web', 'auth'])->group(function (): void {
    // Enquiries - Admin read
    Route::get('/enquiries', [AdmissionEnquiryController::class, 'index']);
    Route::patch('/enquiries/{admissionEnquiry}/read-status', [AdmissionEnquiryController::class, 'updateReadStatus']);
    Route::delete('/enquiries/{admissionEnquiry}', [AdmissionEnquiryController::class, 'destroy']);

    // Academics - Admin management
    Route::post('/pages/academics', [AcademicController::class, 'update']);

    // Admissions ΓÇö admin management
    Route::get('/admissions/all', [AdmissionSectionController::class, 'all']);
    Route::post('/admissions', [AdmissionSectionController::class, 'store']);
    Route::patch('/admissions/{admissionSection}', [AdmissionSectionController::class, 'update']);
    Route::delete('/admissions/{admissionSection}', [AdmissionSectionController::class, 'destroy']);
    Route::post('/admissions/{admissionSection}/items', [AdmissionItemController::class, 'store']);
    Route::get('/admission-items/{admissionItem}', [AdmissionItemController::class, 'show']);
    Route::patch('/admission-items/{admissionItem}', [AdmissionItemController::class, 'update']);
    Route::delete('/admission-items/{admissionItem}', [AdmissionItemController::class, 'destroy']);
    Route::get('/admission-items/{admissionItem}/pdf-preview', [AdmissionItemController::class, 'previewPdf']);
    Route::get('/admission-items/{admissionItem}/image-preview', [AdmissionItemController::class, 'previewImage']);

    // Notices ΓÇö admin management
    Route::get('/notices/all', [NoticeController::class, 'all']);
    Route::get('/notices/{notice}/pdf-preview', [NoticeController::class, 'previewPdf']);
    Route::post('/notices', [NoticeController::class, 'store']);
    Route::patch('/notices/{notice}', [NoticeController::class, 'update']);
    Route::patch('/notices/{notice}/activate', [NoticeController::class, 'activate']);
    Route::patch('/notices/{notice}/deactivate', [NoticeController::class, 'deactivate']);
    Route::patch('/notices/{notice}/deactivates-at', [NoticeController::class, 'setDeactivatesAt']);
    Route::delete('/notices/{notice}', [NoticeController::class, 'destroy']);
    Route::post('/notices/{id}/restore', [NoticeController::class, 'restore']);

    // Events ΓÇö admin management
    Route::get('/events/all', [\App\Http\Controllers\EventController::class, 'all']);
    Route::get('/events/{event}/image-preview', [\App\Http\Controllers\EventController::class, 'previewImage']);
    Route::get('/events/{event}/attachment-preview', [\App\Http\Controllers\EventController::class, 'previewAttachment']);
    Route::apiResource('events', \App\Http\Controllers\EventController::class)->except(['index']);

    // Placements ΓÇö admin management
    Route::get('/placements/all', [\App\Http\Controllers\PlacementController::class, 'all']);
    Route::apiResource('placements', \App\Http\Controllers\PlacementController::class)->except(['index']);

    // Placement year stats ΓÇö admin CRUD
    Route::post('/placement-year-stats', [PlacementYearStatController::class, 'store']);
    Route::patch('/placement-year-stats/{placementYearStat}', [PlacementYearStatController::class, 'update']);
    Route::delete('/placement-year-stats/{placementYearStat}', [PlacementYearStatController::class, 'destroy']);

    // Hero Slides - Admin CRUD
    Route::post('/hero-slides', [HeroSlideController::class, 'store']);
    Route::match(['post', 'put', 'patch'], '/hero-slides/{heroSlide}', [HeroSlideController::class, 'update']);
    Route::delete('/hero-slides/{heroSlide}', [HeroSlideController::class, 'destroy']);
    Route::post('/homepage-banners', [HomepageBannerController::class, 'store']);
    Route::match(['post', 'put', 'patch'], '/homepage-banners/{homepageBanner}', [HomepageBannerController::class, 'update']);
    Route::delete('/homepage-banners/{homepageBanner}', [HomepageBannerController::class, 'destroy']);

    // Galleries - Admin CRUD
    Route::post('/galleries', [GalleryController::class, 'store']);
    Route::match(['post', 'put', 'patch'], '/galleries/{gallery}', [GalleryController::class, 'update']);
    Route::delete('/galleries/{gallery}', [GalleryController::class, 'destroy']);

    // Testimonials - Admin CRUD
    Route::post('/testimonials', [TestimonialController::class, 'store']);
    Route::match(['post', 'put', 'patch'], '/testimonials/{testimonial}', [TestimonialController::class, 'update']);
    Route::delete('/testimonials/{testimonial}', [TestimonialController::class, 'destroy']);

    // News Ticker - Admin CRUD
    Route::get('/news-ticker/all', [NewsTickerController::class, 'all']);
    Route::get('/news-ticker/{newsTicker}', [NewsTickerController::class, 'show']);
    Route::post('/news-ticker', [NewsTickerController::class, 'store']);
    Route::match(['post', 'put', 'patch'], '/news-ticker/{newsTicker}', [NewsTickerController::class, 'update']);
    Route::delete('/news-ticker/{newsTicker}', [NewsTickerController::class, 'destroy']);

    // Achievements - Admin CRUD
    Route::get('/achievements/all', [AchievementController::class, 'all']);
    Route::get('/achievements/{achievement}', [AchievementController::class, 'show']);
    Route::post('/achievements', [AchievementController::class, 'store']);
    Route::match(['post', 'put', 'patch'], '/achievements/{achievement}', [AchievementController::class, 'update']);
    Route::delete('/achievements/{achievement}', [AchievementController::class, 'destroy']);

    // Dynamic Pages - Admin update
    Route::match(['post', 'put', 'patch'], '/pages/about/{slug}', [PageDataController::class, 'updateAboutData'])->where('slug', '.*');
    Route::delete('/pages/about/{slug}', [PageDataController::class, 'destroyAboutData'])->where('slug', '.*');
    Route::match(['post', 'put', 'patch'], '/pages/{slug}', [PageDataController::class, 'updatePageData'])->where('slug', '.*');
    Route::delete('/pages/{slug}', [PageDataController::class, 'destroyPageData'])->where('slug', '.*');

    // Placement Partners - Admin CRUD
    Route::post('/placement-partners', [PlacementPartnerController::class, 'store']);
    Route::match(['post', 'put', 'patch'], '/placement-partners/{placementPartner}', [PlacementPartnerController::class, 'update']);
    Route::delete('/placement-partners/{placementPartner}', [PlacementPartnerController::class, 'destroy']);
    Route::get('/placement-partners/all', [PlacementPartnerController::class, 'all']);

    // Departments - Admin CRUD
    Route::get('/departments/all', [DepartmentController::class, 'all']);
    Route::post('/departments', [DepartmentController::class, 'store']);
    Route::match(['put', 'patch'], '/departments/{department}', [DepartmentController::class, 'update']);
    Route::delete('/departments/{department}', [DepartmentController::class, 'destroy']);

    // Faculty - Admin CRUD
    Route::get('/faculty/all', [FacultyController::class, 'all']);
    Route::post('/faculty', [FacultyController::class, 'store']);
    Route::match(['put', 'patch'], '/faculty/{faculty}', [FacultyController::class, 'update']);
    Route::delete('/faculty/{faculty}', [FacultyController::class, 'destroy']);

    // SSS Report uploads - Admin management
    Route::post('/sss-report-uploads', [SssReportUploadController::class, 'store']);
    Route::patch('/sss-report-uploads/{sssReportUpload}', [SssReportUploadController::class, 'update']);
    Route::delete('/sss-report-uploads/{sssReportUpload}', [SssReportUploadController::class, 'destroy']);
    Route::post('/best-practice-uploads', [BestPracticeUploadController::class, 'store']);
    Route::patch('/best-practice-uploads/{bestPracticeUpload}', [BestPracticeUploadController::class, 'update']);
    Route::delete('/best-practice-uploads/{bestPracticeUpload}', [BestPracticeUploadController::class, 'destroy']);
    Route::post('/naac-score-uploads', [NaacScoreUploadController::class, 'store']);
    Route::patch('/naac-score-uploads/{naacScoreUpload}', [NaacScoreUploadController::class, 'update']);
    Route::delete('/naac-score-uploads/{naacScoreUpload}', [NaacScoreUploadController::class, 'destroy']);

    // Explore Us Admin update
    Route::put('/explore-us/{id}', [\App\Http\Controllers\ExploreUsItemController::class, 'update']);
});


/*
|--------------------------------------------------------------------------
| Public API Routes (Rate Limited: 60 req/min per IP)
|--------------------------------------------------------------------------
| These routes are accessible without authentication and are rate-limited
| to prevent API flooding.
*/
Route::middleware('throttle:api-public')->group(function (): void {
    Route::get('/homepage', [HomepageController::class, 'index']);

    // Admissions ΓÇö public read
    Route::get('/admissions', [AdmissionSectionController::class, 'index']);
    Route::get('/admissions/{admissionSection:slug}', [AdmissionSectionController::class, 'show']);

    // Notices ΓÇö public read
    Route::get('/notices', [NoticeController::class, 'index']);

    // Events ΓÇö public read
    Route::get('/events', [\App\Http\Controllers\EventController::class, 'index']);

    // Placements ΓÇö public read
    Route::get('/placements', [\App\Http\Controllers\PlacementController::class, 'index']);

    // Placement year stats ΓÇö public read for homepage chart
    Route::get('/placement-year-stats', [PlacementYearStatController::class, 'index']);

    // Hero Slides - Public read
    Route::get('/hero-slides', [HeroSlideController::class, 'index']);
    Route::get('/hero-slides/{heroSlide}', [HeroSlideController::class, 'show']);
    Route::get('/homepage-banners', [HomepageBannerController::class, 'index']);
    Route::get('/homepage-banners/{homepageBanner}', [HomepageBannerController::class, 'show']);

    // Galleries - Public read
    Route::get('/galleries', [GalleryController::class, 'index']);
    Route::get('/galleries/{gallery}', [GalleryController::class, 'show']);

    // Testimonials - Public read
    Route::get('/testimonials', [TestimonialController::class, 'index']);
    Route::get('/testimonials/{testimonial}', [TestimonialController::class, 'show']);

    // News Ticker - Public read
    Route::get('/news-ticker', [NewsTickerController::class, 'index']);

    // Achievements - Public read
    Route::get('/achievements', [AchievementController::class, 'index']);

    // Academics - Public read
    Route::get('/pages/academics', [AcademicController::class, 'show']);

    // Dynamic Pages - Public read
    Route::get('/pages/about/{slug}', [PageDataController::class, 'getAboutData'])->where('slug', '.*');
    Route::get('/pages/{slug}', [PageDataController::class, 'getPageData'])->where('slug', '.*');

    // SSS Report uploads - Public read
    Route::get('/sss-report-uploads', [SssReportUploadController::class, 'index']);
    Route::get('/best-practice-uploads', [BestPracticeUploadController::class, 'index']);
    Route::get('/naac-score-uploads', [NaacScoreUploadController::class, 'index']);

    // Placement Partners - Public read
    Route::get('/placement-partners', [PlacementPartnerController::class, 'index']);
    Route::get('/placement-partners/{placementPartner}', [PlacementPartnerController::class, 'show']);

    // Departments - Public read
    Route::get('/departments', [DepartmentController::class, 'index']);
    Route::get('/departments/slug/{slug}', [DepartmentController::class, 'showBySlug']);
    Route::get('/departments/{department}', [DepartmentController::class, 'show']);

    // Faculty - Public read
    Route::get('/faculty', [FacultyController::class, 'index']);
    Route::get('/faculty/{faculty}', [FacultyController::class, 'show']);

    // Explore Us Public list
    Route::get('/explore-us', [\App\Http\Controllers\ExploreUsItemController::class, 'index']);
});

/*
|--------------------------------------------------------------------------
| Public File Downloads (Rate Limited: 30 req/min per IP)
|--------------------------------------------------------------------------
| Stricter rate limit for file downloads to prevent bandwidth abuse.
*/
Route::middleware('throttle:api-downloads')->group(function (): void {
    Route::get('/admission-items/{admissionItem}/pdf', [AdmissionItemController::class, 'pdf']);
    Route::get('/admission-items/{admissionItem}/image', [AdmissionItemController::class, 'image']);
    Route::get('/notices/{notice}/pdf', [NoticeController::class, 'pdf']);
    Route::get('/events/{event}/image', [\App\Http\Controllers\EventController::class, 'image']);
    Route::get('/events/{event}/attachment', [\App\Http\Controllers\EventController::class, 'attachment']);
    Route::get('/hero-slides/{id}/image', [HeroSlideController::class, 'serveImage']);
    Route::get('/homepage-banners/{id}/image', [HomepageBannerController::class, 'serveImage']);
    Route::get('/galleries/{id}/image', [GalleryController::class, 'serveImage']);
    Route::get('/testimonials/{id}/image', [TestimonialController::class, 'serveImage']);
    Route::get('/pages/academics/pdf/{fileName}', [AcademicController::class, 'pdf']);
    Route::get('/pages/academics/dean/image/{fileName}', [AcademicController::class, 'deanImage']);
    Route::get('/pages/academics/obe/image/{fileName}', [AcademicController::class, 'obeImage']);
    Route::get('/sss-report-uploads/{sssReportUpload}/pdf', [SssReportUploadController::class, 'pdf']);
    Route::get('/best-practice-uploads/{bestPracticeUpload}/pdf', [BestPracticeUploadController::class, 'pdf']);
    Route::get('/naac-score-uploads/{naacScoreUpload}/pdf', [NaacScoreUploadController::class, 'pdf']);
});

/*
|--------------------------------------------------------------------------
| Public Write Endpoints (Rate Limited: 10 req/min per IP)
|--------------------------------------------------------------------------
| Form submissions and other write operations from public users.
*/
Route::middleware('throttle:api-write')->group(function (): void {
    Route::post('/enquiries', [AdmissionEnquiryController::class, 'store']);
});

