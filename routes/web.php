<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\Auth\SocialLoginController;
use App\Http\Controllers\Frontend;
use Illuminate\Support\Facades\Route;

// ── Auth ──────────────────────────────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/login', [App\Http\Controllers\Auth\AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [App\Http\Controllers\Auth\AuthController::class, 'login'])->name('login.post');
    Route::get('/register', [App\Http\Controllers\Auth\AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [App\Http\Controllers\Auth\AuthController::class, 'register'])->name('register.post');
    Route::get('/forgot-password', [App\Http\Controllers\Auth\AuthController::class, 'showForgotPassword'])->name('password.request');
    Route::post('/forgot-password', [App\Http\Controllers\Auth\AuthController::class, 'sendResetLink'])->name('password.email');
    Route::get('/reset-password/{token}', [App\Http\Controllers\Auth\AuthController::class, 'showResetPassword'])->name('password.reset');
    Route::post('/reset-password', [App\Http\Controllers\Auth\AuthController::class, 'resetPassword'])->name('password.update');
});

Route::get('/auth/{provider}', [SocialLoginController::class, 'redirect'])->name('social.login');
Route::get('/auth/{provider}/callback', [SocialLoginController::class, 'callback'])->name('social.callback');
Route::post('/logout', [App\Http\Controllers\Auth\AuthController::class, 'logout'])->name('logout')->middleware('auth');

// ── Public API ────────────────────────────────────────────────
Route::get('/api/search', [Frontend\SearchController::class, 'liveSearch'])->name('api.search');

// ── Stripe Webhook (no CSRF) ──────────────────────────────────
Route::post('/stripe/webhook', [Frontend\CheckoutController::class, 'stripeWebhook'])
    ->name('stripe.webhook')
    ->withoutMiddleware([\Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class]);

// ── Frontend Public ───────────────────────────────────────────
Route::get('/', [Frontend\HomeController::class, 'index'])->name('home');
Route::get('/courses', [Frontend\CourseController::class, 'index'])->name('courses.index');
Route::get('/courses/{slug}', [Frontend\CourseController::class, 'show'])->name('courses.show');
Route::get('/category/{slug}', [Frontend\CourseController::class, 'byCategory'])->name('category.courses');

// ── Auth-protected Frontend ───────────────────────────────────
Route::middleware(['auth'])->group(function () {
    // Student dashboard & learning
    Route::get('/my-learning', [Frontend\DashboardController::class, 'index'])->name('student.dashboard');
    Route::get('/my-learning/{courseSlug}', [Frontend\DashboardController::class, 'course'])->name('student.course');
    Route::get('/my-learning/{courseSlug}/video/{videoId}', [Frontend\DashboardController::class, 'watchVideo'])->name('student.video');
    Route::post('/video/{id}/progress', [Frontend\DashboardController::class, 'updateProgress'])->name('video.progress');

    // Wishlist
    Route::post('/wishlist/{courseId}/toggle', [Frontend\WishlistController::class, 'toggle'])->name('wishlist.toggle');
    Route::get('/wishlist', [Frontend\WishlistController::class, 'index'])->name('wishlist.index');

    // Notifications
    Route::get('/notifications', [Frontend\NotificationController::class, 'index'])->name('notifications.index');
    Route::get('/notifications/recent', [Frontend\NotificationController::class, 'recent'])->name('notifications.recent');
    Route::post('/notifications/{id}/read', [Frontend\NotificationController::class, 'markRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [Frontend\NotificationController::class, 'markAllRead'])->name('notifications.read-all');

    // Reviews
    Route::post('/courses/{courseId}/review', [Frontend\ReviewController::class, 'store'])->name('review.store');

    // Checkout
    Route::get('/checkout/{courseSlug}', [Frontend\CheckoutController::class, 'show'])->name('checkout.show');
    Route::post('/checkout/{courseSlug}/stripe', [Frontend\CheckoutController::class, 'stripeCheckout'])->name('checkout.stripe');
    Route::post('/checkout/{courseSlug}/free', [Frontend\CheckoutController::class, 'freeEnroll'])->name('checkout.free');
    Route::post('/checkout/{courseSlug}/manual', [Frontend\CheckoutController::class, 'manualPayment'])->name('checkout.manual');
    Route::get('/payment/success', [Frontend\CheckoutController::class, 'paymentSuccess'])->name('payment.success');
    Route::get('/payment/failed', [Frontend\CheckoutController::class, 'paymentFailed'])->name('payment.failed');

    // Profile
    Route::get('/profile', [Frontend\ProfileController::class, 'show'])->name('profile.show');
    Route::put('/profile', [Frontend\ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [Frontend\ProfileController::class, 'updatePassword'])->name('profile.password');
});

// ── Admin ─────────────────────────────────────────────────────
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:super-admin|admin|instructor|moderator'])->group(function () {

    Route::get('/', [Admin\DashboardController::class, 'index'])->name('dashboard');
    Route::get('/search', [Admin\DashboardController::class, 'search'])->name('search');

    // Users
    Route::middleware('permission:view users')->group(function () {
        Route::resource('users', Admin\UserController::class);
        Route::post('users/{user}/toggle-status', [Admin\UserController::class, 'toggleStatus'])->name('users.toggle-status');
    });

    // Roles
    Route::middleware('permission:view roles')->group(function () {
        Route::resource('roles', Admin\RoleController::class);
    });

    // Categories
    Route::middleware('permission:view categories')->group(function () {
        Route::resource('categories', Admin\CategoryController::class);
        Route::post('categories/{category}/toggle', [Admin\CategoryController::class, 'toggle'])->name('categories.toggle');
    });

    // Courses
    Route::middleware('permission:view courses')->group(function () {
        Route::resource('courses', Admin\CourseController::class);
        Route::post('courses/{course}/toggle-status', [Admin\CourseController::class, 'toggleStatus'])->name('courses.toggle-status');
        Route::post('courses/{course}/toggle-featured', [Admin\CourseController::class, 'toggleFeatured'])->name('courses.toggle-featured');
    });

    // Modules
    Route::middleware('permission:view modules')->group(function () {
        Route::resource('courses.modules', Admin\ModuleController::class)->shallow();
        Route::post('modules/reorder', [Admin\ModuleController::class, 'reorder'])->name('modules.reorder');
    });

    // Videos
    Route::middleware('permission:view videos')->group(function () {
        Route::resource('modules.videos', Admin\VideoController::class)->shallow();
        Route::post('videos/reorder', [Admin\VideoController::class, 'reorder'])->name('videos.reorder');
        Route::post('videos/{video}/toggle', [Admin\VideoController::class, 'toggle'])->name('videos.toggle');
    });

    // Banners
    Route::middleware('permission:view banners')->group(function () {
        Route::resource('banners', Admin\BannerController::class);
        Route::post('banners/{banner}/toggle', [Admin\BannerController::class, 'toggle'])->name('banners.toggle');
    });

    // Footer
    Route::middleware('permission:view footer')->group(function () {
        Route::resource('footer-sections', Admin\FooterSectionController::class);
        Route::resource('footer-links', Admin\FooterLinkController::class);
        Route::post('footer-sections/{footerSection}/toggle', [Admin\FooterSectionController::class, 'toggle'])->name('footer-sections.toggle');
    });

    // Payments
    Route::middleware('permission:view payments')->group(function () {
        Route::get('payments', [Admin\PaymentController::class, 'index'])->name('payments.index');
        Route::get('payments/{payment}', [Admin\PaymentController::class, 'show'])->name('payments.show');
        Route::post('payments/{payment}/refund', [Admin\PaymentController::class, 'refund'])->name('payments.refund');
        Route::post('payments/{payment}/approve', [Admin\PaymentController::class, 'approve'])->name('payments.approve');
    });

    // Reviews
    Route::middleware('permission:view reviews')->group(function () {
        Route::get('reviews', [Admin\ReviewController::class, 'index'])->name('reviews.index');
        Route::post('reviews/{review}/approve', [Admin\ReviewController::class, 'approve'])->name('reviews.approve');
        Route::delete('reviews/{review}', [Admin\ReviewController::class, 'destroy'])->name('reviews.destroy');
    });

    // Enrollments
    Route::get('enrollments', [Admin\EnrollmentController::class, 'index'])->name('enrollments.index');

    // Reports
    Route::middleware('permission:view reports')->group(function () {
        Route::get('reports', [Admin\ReportController::class, 'index'])->name('reports.index');
        Route::get('reports/revenue', [Admin\ReportController::class, 'revenue'])->name('reports.revenue');
        Route::get('reports/enrollments', [Admin\ReportController::class, 'enrollments'])->name('reports.enrollments');
    });

    // Settings
    Route::middleware('permission:view settings')->group(function () {
        Route::get('settings', [Admin\SettingController::class, 'index'])->name('settings.index');
        Route::post('settings', [Admin\SettingController::class, 'update'])->name('settings.update');
    });
});

// ── Instructors (public) ──────────────────────────────────────
Route::get('/instructors', [Frontend\InstructorController::class, 'index'])->name('instructors.index');
Route::get('/instructors/{id}', [Frontend\InstructorController::class, 'show'])->name('instructors.show');
