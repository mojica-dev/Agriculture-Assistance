<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\UserManagementController;
use App\Http\Controllers\AssistanceProgramController;
use App\Http\Controllers\AgriculturalServiceController;
use App\Http\Controllers\AssistanceRequestController;
use App\Http\Controllers\FarmerController;
use App\Http\Controllers\ItemCategoryController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\StockTransactionController;
use App\Http\Controllers\DistributionController;
use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\Admin\ActivityLogController;
use App\Http\Controllers\LanguageController;
use App\Http\Controllers\AgriculturalServiceRequestController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\EmailVerificationController;
use App\Http\Controllers\PasswordResetController;
use App\Http\Controllers\IdentityVerificationController;
use App\Http\Controllers\ProfileController;

// Public homepage
Route::get('/', function () {
    $announcements = \App\Models\Announcement::where('status', 'published')
        ->whereNotNull('published_at')
        ->where('published_at', '<=', now())
        ->orderByDesc('published_at')
        ->get();

    return view('welcome', compact('announcements'));
})->name('home');

// Language Switching
Route::post('/language', [LanguageController::class, 'switch'])
    ->name('language.switch');

// Public Agricultural Programs
Route::get('/programs', [AssistanceProgramController::class, 'publicIndex'])
    ->name('programs.public');

// Public Agricultural Services
Route::get('/services', [AgriculturalServiceController::class, 'publicIndex'])
    ->name('services.public');

// Public Announcements
Route::get('/announcements', [AnnouncementController::class, 'publicIndex'])
    ->name('announcements.public');

// Public About Page
Route::get('/about', function () {
    return view('about');
})->name('about');


// Guest routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:login')
        ->name('login.submit');

    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/identity-verifications', [IdentityVerificationController::class, 'start'])
        ->middleware('throttle:5,1')
        ->name('identity-verifications.start');       

    Route::post(
        '/identity-verifications/{verificationCode}/face-match',
        [IdentityVerificationController::class, 'compareFace']
    )
        ->middleware('throttle:5,1')
        ->name('identity-verifications.face-match');

    Route::post('/register', [AuthController::class, 'register'])
        ->middleware('throttle:5,1')
        ->name('register.submit');

    // Password Recovery
    Route::get('/forgot-password', [PasswordResetController::class, 'showLinkRequestForm'])
        ->name('password.request');

    Route::post('/forgot-password', [PasswordResetController::class, 'sendResetLinkEmail'])
        ->middleware('throttle:6,1')
        ->name('password.email');

    Route::get('/reset-password/{token}', [PasswordResetController::class, 'showResetForm'])
        ->name('password.reset');

    Route::post('/reset-password', [PasswordResetController::class, 'reset'])
        ->middleware('throttle:6,1')
        ->name('password.store');
});


// Authenticated routes
Route::middleware('auth')->group(function () {

    Route::get('/dashboard', [AuthController::class, 'redirectToDashboard'])
        ->name('dashboard');

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');
            // User Profile
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    // Profile Photo
    Route::post('/profile/photo', [ProfileController::class, 'updatePhoto'])
        ->name('profile.photo.update');

    Route::delete('/profile/photo', [ProfileController::class, 'deletePhoto'])
        ->name('profile.photo.delete');

    // Change Password
    Route::get('/change-password', [ProfileController::class, 'editPassword'])
        ->name('password.change');

    Route::put('/change-password', [ProfileController::class, 'updatePassword'])
        ->name('password.change.update');

    // Farmer Email Verification
    Route::middleware('role:farmer')->group(function () {

        Route::get('/email/verify', [EmailVerificationController::class, 'notice'])
            ->name('verification.notice');

        Route::get('/email/verify/{id}/{hash}', [EmailVerificationController::class, 'verify'])
            ->middleware(['signed', 'throttle:6,1'])
            ->name('verification.verify');

        Route::post('/email/verification-notification', [EmailVerificationController::class, 'send'])
            ->middleware('throttle:6,1')
            ->name('verification.send');
    });

    // Farmer Dashboard and Assistance Requests
    Route::middleware(['role:farmer', 'verified'])->group(function () {

        Route::get('/farmer/dashboard', [DashboardController::class, 'farmer'])
            ->name('farmer.dashboard');

        // Farmer Notifications
        Route::get('/farmer/notifications', [NotificationController::class, 'index'])
            ->name('farmer.notifications.index');

        Route::patch('/farmer/notifications/{notification}/read', [NotificationController::class, 'markAsRead'])
            ->name('farmer.notifications.read');

        Route::patch('/farmer/notifications/mark-all-as-read', [NotificationController::class, 'markAllAsRead'])
            ->name('farmer.notifications.markAllAsRead');

        // Assistance Request Management
        Route::prefix('farmer/assistance-requests')
            ->name('farmer.assistance-requests.')
            ->group(function () {

                Route::get('/', [AssistanceRequestController::class, 'farmerIndex'])
                    ->name('index');

                Route::get('/create', [AssistanceRequestController::class, 'farmerCreate'])
                    ->name('create');

                Route::post('/', [AssistanceRequestController::class, 'farmerStore'])
                    ->name('store');

                Route::get('/{assistanceRequest}', [AssistanceRequestController::class, 'farmerShow'])
                    ->name('show');
            });

        // Agricultural Service Request Management
        Route::prefix('farmer/service-requests')
            ->name('farmer.service-requests.')
            ->group(function () {

                Route::get('/', [AgriculturalServiceRequestController::class, 'farmerIndex'])
                    ->name('index');

                Route::get('/create', [AgriculturalServiceRequestController::class, 'farmerCreate'])
                    ->name('create');

                Route::post('/', [AgriculturalServiceRequestController::class, 'farmerStore'])
                    ->name('store');

                Route::get('/{agriculturalServiceRequest}', [AgriculturalServiceRequestController::class, 'farmerShow'])
                    ->name('show');
            });
    });

    // Staff Dashboard and Management
    Route::middleware('role:staff')->group(function () {

        Route::get('/staff/dashboard', [DashboardController::class, 'staff'])
            ->name('staff.dashboard');

        // Reports
        Route::get('/staff/reports', [ReportController::class, 'index'])
            ->name('staff.reports.index');

        Route::get('/staff/reports/export', [ReportController::class, 'export'])
            ->name('staff.reports.export');

        // Announcement Management
        Route::prefix('staff/announcements')
            ->name('staff.announcements.')
            ->group(function () {

                Route::get('/', [AnnouncementController::class, 'index'])
                    ->name('index');

                Route::get('/create', [AnnouncementController::class, 'create'])
                    ->name('create');

                Route::post('/', [AnnouncementController::class, 'store'])
                    ->name('store');

                Route::get('/{announcement}/edit', [AnnouncementController::class, 'edit'])
                    ->name('edit');

                Route::put('/{announcement}', [AnnouncementController::class, 'update'])
                    ->name('update');

                Route::delete('/{announcement}', [AnnouncementController::class, 'destroy'])
                    ->name('destroy');
            });

        // Farmer and Beneficiary Management
        Route::prefix('staff/farmers')->name('staff.farmers.')->group(function () {
            Route::get('/', [FarmerController::class, 'index'])->name('index');
            Route::get('/create', [FarmerController::class, 'create'])->name('create');
            Route::post('/', [FarmerController::class, 'store'])->name('store');
            Route::get('/{farmer}/edit', [FarmerController::class, 'edit'])->name('edit');
            Route::put('/{farmer}', [FarmerController::class, 'update'])->name('update');
            Route::patch('/{farmer}/status', [FarmerController::class, 'toggleStatus'])->name('status');
        });

        // Agricultural Program Management
        Route::prefix('staff/programs')->name('staff.programs.')->group(function () {
            Route::get('/', [AssistanceProgramController::class, 'index'])->name('index');
            Route::get('/create', [AssistanceProgramController::class, 'create'])->name('create');
            Route::post('/', [AssistanceProgramController::class, 'store'])->name('store');
            Route::get('/{program}/edit', [AssistanceProgramController::class, 'edit'])->name('edit');
            Route::put('/{program}', [AssistanceProgramController::class, 'update'])->name('update');
        });

        // Agricultural Services Management
        Route::prefix('staff/services')->name('staff.services.')->group(function () {
            Route::get('/', [AgriculturalServiceController::class, 'index'])->name('index');
            Route::get('/create', [AgriculturalServiceController::class, 'create'])->name('create');
            Route::post('/', [AgriculturalServiceController::class, 'store'])->name('store');
            Route::get('/{service}/edit', [AgriculturalServiceController::class, 'edit'])->name('edit');
            Route::put('/{service}', [AgriculturalServiceController::class, 'update'])->name('update');
            Route::patch('/{service}/toggle-status', [AgriculturalServiceController::class, 'toggleStatus'])
                ->name('toggle-status');
            Route::delete('/{service}', [AgriculturalServiceController::class, 'destroy'])->name('destroy');
        });

        // Agricultural Service Request Management
        Route::prefix('staff/service-requests')
            ->name('staff.service-requests.')
            ->group(function () {

                Route::get('/', [AgriculturalServiceRequestController::class, 'staffIndex'])
                    ->name('index');

                Route::get('/create', [AgriculturalServiceRequestController::class, 'staffCreate'])
                    ->name('create');

                Route::post('/', [AgriculturalServiceRequestController::class, 'staffStore'])
                    ->name('store');

                Route::post('/{agriculturalServiceRequest}/review', [AgriculturalServiceRequestController::class, 'staffReview'])
                    ->name('review');

                Route::get('/{agriculturalServiceRequest}', [AgriculturalServiceRequestController::class, 'staffShow'])
                    ->name('show');
            });

        // Item Category Management
        Route::prefix('staff/categories')->name('staff.categories.')->group(function () {
            Route::get('/', [ItemCategoryController::class, 'index'])->name('index');
            Route::get('/create', [ItemCategoryController::class, 'create'])->name('create');
            Route::post('/', [ItemCategoryController::class, 'store'])->name('store');
            Route::get('/{category}/edit', [ItemCategoryController::class, 'edit'])->name('edit');
            Route::put('/{category}', [ItemCategoryController::class, 'update'])->name('update');
            Route::patch('/{category}/toggle-status', [ItemCategoryController::class, 'toggleStatus'])
                ->name('toggle-status');
            Route::delete('/{category}', [ItemCategoryController::class, 'destroy'])->name('destroy');
        });

        // Item Management
        Route::prefix('staff/items')->name('staff.items.')->group(function () {
            Route::get('/', [ItemController::class, 'index'])->name('index');
            Route::get('/create', [ItemController::class, 'create'])->name('create');
            Route::post('/', [ItemController::class, 'store'])->name('store');
            Route::get('/{item}/edit', [ItemController::class, 'edit'])->name('edit');
            Route::put('/{item}', [ItemController::class, 'update'])->name('update');
            Route::patch('/{item}/toggle-status', [ItemController::class, 'toggleStatus'])->name('toggle-status');
        });

        // Stock Transaction Management
        Route::prefix('staff/stock-transactions')->name('staff.stock-transactions.')->group(function () {
            Route::get('/', [StockTransactionController::class, 'index'])->name('index');
            Route::get('/create', [StockTransactionController::class, 'create'])->name('create');
            Route::post('/', [StockTransactionController::class, 'store'])->name('store');
        });

        // Distribution Management
        Route::prefix('staff/distributions')
            ->name('staff.distributions.')
            ->group(function () {

                Route::get('/', [DistributionController::class, 'index'])
                    ->name('index');

                Route::get('/create/{assistanceRequest}', [DistributionController::class, 'create'])
                    ->name('create');

                Route::post('/{assistanceRequest}', [DistributionController::class, 'store'])
                    ->name('store');

                Route::get('/{distribution}', [DistributionController::class, 'show'])
                    ->name('show');
            });

        // Assistance Request Management
        Route::prefix('staff/assistance-requests')
            ->name('staff.assistance-requests.')
            ->group(function () {

                Route::get('/', [AssistanceRequestController::class, 'staffIndex'])
                    ->name('index');

                Route::get('/create', [AssistanceRequestController::class, 'staffCreate'])
                    ->name('create');

                Route::post('/', [AssistanceRequestController::class, 'staffStore'])
                    ->name('store');

                Route::post('/{assistanceRequest}/review', [AssistanceRequestController::class, 'staffReview'])
                    ->name('review');

                Route::get('/{assistanceRequest}', [AssistanceRequestController::class, 'staffShow'])
                    ->name('show');
            });
    });

    // Chief / Office Head Dashboard and Management
    Route::middleware('role:chief')->group(function () {

        Route::get('/chief/dashboard', [DashboardController::class, 'chief'])
            ->name('chief.dashboard');

        // Reports
        Route::get('/chief/reports', [ReportController::class, 'index'])
            ->name('chief.reports.index');

        Route::get('/chief/reports/export', [ReportController::class, 'export'])
            ->name('chief.reports.export');

        // Farmer and Beneficiary Management
        Route::prefix('chief/farmers')->name('chief.farmers.')->group(function () {
            Route::get('/', [FarmerController::class, 'index'])->name('index');
            Route::get('/create', [FarmerController::class, 'create'])->name('create');
            Route::post('/', [FarmerController::class, 'store'])->name('store');
            Route::get('/{farmer}/edit', [FarmerController::class, 'edit'])->name('edit');
            Route::put('/{farmer}', [FarmerController::class, 'update'])->name('update');
            Route::patch('/{farmer}/status', [FarmerController::class, 'toggleStatus'])->name('status');
        });

        // Agricultural Program Management
        Route::prefix('chief/programs')->name('chief.programs.')->group(function () {
            Route::get('/', [AssistanceProgramController::class, 'index'])->name('index');
            Route::get('/create', [AssistanceProgramController::class, 'create'])->name('create');
            Route::post('/', [AssistanceProgramController::class, 'store'])->name('store');
            Route::get('/{program}/edit', [AssistanceProgramController::class, 'edit'])->name('edit');
            Route::put('/{program}', [AssistanceProgramController::class, 'update'])->name('update');
        });

        // Agricultural Services Management
        Route::prefix('chief/services')->name('chief.services.')->group(function () {
            Route::get('/', [AgriculturalServiceController::class, 'index'])->name('index');
            Route::get('/create', [AgriculturalServiceController::class, 'create'])->name('create');
            Route::post('/', [AgriculturalServiceController::class, 'store'])->name('store');
            Route::get('/{service}/edit', [AgriculturalServiceController::class, 'edit'])->name('edit');
            Route::put('/{service}', [AgriculturalServiceController::class, 'update'])->name('update');
            Route::patch('/{service}/toggle-status', [AgriculturalServiceController::class, 'toggleStatus'])
                ->name('toggle-status');
            Route::delete('/{service}', [AgriculturalServiceController::class, 'destroy'])->name('destroy');
        });

        // Agricultural Service Request Management
        Route::prefix('chief/service-requests')
            ->name('chief.service-requests.')
            ->group(function () {

                Route::get('/', [AgriculturalServiceRequestController::class, 'chiefIndex'])
                    ->name('index');

                Route::get('/create', [AgriculturalServiceRequestController::class, 'chiefCreate'])
                    ->name('create');

                Route::post('/', [AgriculturalServiceRequestController::class, 'chiefStore'])
                    ->name('store');

                Route::post('/{agriculturalServiceRequest}/review', [AgriculturalServiceRequestController::class, 'chiefReview'])
                    ->name('review');

                Route::post('/{agriculturalServiceRequest}/decision', [AgriculturalServiceRequestController::class, 'chiefDecision'])
                    ->name('decision');

                Route::get('/{agriculturalServiceRequest}', [AgriculturalServiceRequestController::class, 'chiefShow'])
                    ->name('show');
            });

        // Item Category Management
        Route::prefix('chief/categories')->name('chief.categories.')->group(function () {
            Route::get('/', [ItemCategoryController::class, 'index'])->name('index');
            Route::get('/create', [ItemCategoryController::class, 'create'])->name('create');
            Route::post('/', [ItemCategoryController::class, 'store'])->name('store');
            Route::get('/{category}/edit', [ItemCategoryController::class, 'edit'])->name('edit');
            Route::put('/{category}', [ItemCategoryController::class, 'update'])->name('update');
            Route::patch('/{category}/toggle-status', [ItemCategoryController::class, 'toggleStatus'])
                ->name('toggle-status');
            Route::delete('/{category}', [ItemCategoryController::class, 'destroy'])->name('destroy');
        });

        // Inventory Item Management
        Route::prefix('chief/items')->name('chief.items.')->group(function () {
            Route::get('/', [ItemController::class, 'index'])->name('index');
            Route::get('/create', [ItemController::class, 'create'])->name('create');
            Route::post('/', [ItemController::class, 'store'])->name('store');
            Route::get('/{item}/edit', [ItemController::class, 'edit'])->name('edit');
            Route::put('/{item}', [ItemController::class, 'update'])->name('update');
            Route::patch('/{item}/toggle-status', [ItemController::class, 'toggleStatus'])->name('toggle-status');
        });

        // Stock Transaction Management
        Route::prefix('chief/stock-transactions')->name('chief.stock-transactions.')->group(function () {
            Route::get('/', [StockTransactionController::class, 'index'])->name('index');
            Route::get('/create', [StockTransactionController::class, 'create'])->name('create');
            Route::post('/', [StockTransactionController::class, 'store'])->name('store');
        });

        // Distribution Management
        Route::prefix('chief/distributions')->name('chief.distributions.')->group(function () {
            Route::get('/', [DistributionController::class, 'index'])->name('index');
            Route::get('/create/{assistanceRequest}', [DistributionController::class, 'create'])->name('create');
            Route::post('/{assistanceRequest}', [DistributionController::class, 'store'])->name('store');
            Route::get('/{distribution}', [DistributionController::class, 'show'])->name('show');
        });

        // Announcement Management
        Route::prefix('chief/announcements')->name('chief.announcements.')->group(function () {
            Route::get('/', [AnnouncementController::class, 'index'])->name('index');
            Route::get('/create', [AnnouncementController::class, 'create'])->name('create');
            Route::post('/', [AnnouncementController::class, 'store'])->name('store');
            Route::get('/{announcement}/edit', [AnnouncementController::class, 'edit'])->name('edit');
            Route::put('/{announcement}', [AnnouncementController::class, 'update'])->name('update');
            Route::delete('/{announcement}', [AnnouncementController::class, 'destroy'])->name('destroy');
        });

        // Assistance Request Management
        Route::prefix('chief/assistance-requests')->name('chief.assistance-requests.')->group(function () {
            Route::get('/', [AssistanceRequestController::class, 'chiefIndex'])->name('index');
            Route::get('/create', [AssistanceRequestController::class, 'chiefCreate'])->name('create');
            Route::post('/', [AssistanceRequestController::class, 'chiefStore'])->name('store');
            Route::get('/{assistanceRequest}', [AssistanceRequestController::class, 'chiefShow'])->name('show');

            // Chief retains independent approval/rejection authority.
            Route::post('/{assistanceRequest}/decision', [AssistanceRequestController::class, 'chiefDecision'])
                ->name('decision');
        });
    });

    // Administrator Dashboard and Management
    Route::middleware('role:administrator')->group(function () {

        Route::get('/admin/dashboard', [DashboardController::class, 'admin'])
            ->name('admin.dashboard');

        // Reports
        Route::get('/admin/reports', [ReportController::class, 'index'])
            ->name('admin.reports.index');

        Route::get('/admin/reports/export', [ReportController::class, 'export'])
            ->name('admin.reports.export');

        // Announcement Management
        Route::prefix('admin/announcements')
            ->name('admin.announcements.')
            ->group(function () {

                Route::get('/', [AnnouncementController::class, 'index'])
                    ->name('index');

                Route::get('/create', [AnnouncementController::class, 'create'])
                    ->name('create');

                Route::post('/', [AnnouncementController::class, 'store'])
                    ->name('store');

                Route::get('/{announcement}/edit', [AnnouncementController::class, 'edit'])
                    ->name('edit');

                Route::put('/{announcement}', [AnnouncementController::class, 'update'])
                    ->name('update');

                Route::delete('/{announcement}', [AnnouncementController::class, 'destroy'])
                    ->name('destroy');
            });

        // User Management
        Route::prefix('admin/users')->name('admin.users.')->group(function () {
            Route::get('/', [UserManagementController::class, 'index'])->name('index');
            Route::get('/create', [UserManagementController::class, 'create'])->name('create');
            Route::post('/', [UserManagementController::class, 'store'])->name('store');
            Route::get('/{user}/edit', [UserManagementController::class, 'edit'])->name('edit');
            Route::put('/{user}', [UserManagementController::class, 'update'])->name('update');
            Route::patch('/{user}/status', [UserManagementController::class, 'toggleStatus'])->name('status');
        });

        // Farmer and Beneficiary Management
        Route::prefix('admin/farmers')->name('admin.farmers.')->group(function () {
            Route::get('/', [FarmerController::class, 'index'])->name('index');
            Route::get('/create', [FarmerController::class, 'create'])->name('create');
            Route::post('/', [FarmerController::class, 'store'])->name('store');
            Route::get('/{farmer}/edit', [FarmerController::class, 'edit'])->name('edit');
            Route::put('/{farmer}', [FarmerController::class, 'update'])->name('update');
            Route::patch('/{farmer}/status', [FarmerController::class, 'toggleStatus'])->name('status');
        });

        // Agricultural Program Management
        Route::prefix('admin/programs')->name('admin.programs.')->group(function () {
            Route::get('/', [AssistanceProgramController::class, 'index'])->name('index');
            Route::get('/create', [AssistanceProgramController::class, 'create'])->name('create');
            Route::post('/', [AssistanceProgramController::class, 'store'])->name('store');
            Route::get('/{program}/edit', [AssistanceProgramController::class, 'edit'])->name('edit');
            Route::put('/{program}', [AssistanceProgramController::class, 'update'])->name('update');
        });

        // Agricultural Services Management
        Route::prefix('admin/services')->name('admin.services.')->group(function () {
            Route::get('/', [AgriculturalServiceController::class, 'index'])->name('index');
            Route::get('/create', [AgriculturalServiceController::class, 'create'])->name('create');
            Route::post('/', [AgriculturalServiceController::class, 'store'])->name('store');
            Route::get('/{service}/edit', [AgriculturalServiceController::class, 'edit'])->name('edit');
            Route::put('/{service}', [AgriculturalServiceController::class, 'update'])->name('update');
            Route::patch('/{service}/toggle-status', [AgriculturalServiceController::class, 'toggleStatus'])
                ->name('toggle-status');
            Route::delete('/{service}', [AgriculturalServiceController::class, 'destroy'])->name('destroy');
        });

        // Agricultural Service Request Management
        Route::prefix('admin/service-requests')
            ->name('admin.service-requests.')
            ->group(function () {

                Route::get('/', [AgriculturalServiceRequestController::class, 'adminIndex'])
                    ->name('index');

                Route::get('/create', [AgriculturalServiceRequestController::class, 'adminCreate'])
                    ->name('create');

                Route::post('/', [AgriculturalServiceRequestController::class, 'adminStore'])
                    ->name('store');

                Route::post('/{agriculturalServiceRequest}/decision', [AgriculturalServiceRequestController::class, 'adminDecision'])
                    ->name('decision');

                Route::get('/{agriculturalServiceRequest}', [AgriculturalServiceRequestController::class, 'adminShow'])
                    ->name('show');
            });

        // Item Category Management
        Route::prefix('admin/categories')->name('admin.categories.')->group(function () {
            Route::get('/', [ItemCategoryController::class, 'index'])->name('index');
            Route::get('/create', [ItemCategoryController::class, 'create'])->name('create');
            Route::post('/', [ItemCategoryController::class, 'store'])->name('store');
            Route::get('/{category}/edit', [ItemCategoryController::class, 'edit'])->name('edit');
            Route::put('/{category}', [ItemCategoryController::class, 'update'])->name('update');
            Route::patch('/{category}/toggle-status', [ItemCategoryController::class, 'toggleStatus'])
                ->name('toggle-status');
            Route::delete('/{category}', [ItemCategoryController::class, 'destroy'])->name('destroy');
        });

        // Item Management
        Route::prefix('admin/items')->name('admin.items.')->group(function () {
            Route::get('/', [ItemController::class, 'index'])->name('index');
            Route::get('/create', [ItemController::class, 'create'])->name('create');
            Route::post('/', [ItemController::class, 'store'])->name('store');
            Route::get('/{item}/edit', [ItemController::class, 'edit'])->name('edit');
            Route::put('/{item}', [ItemController::class, 'update'])->name('update');
            Route::patch('/{item}/toggle-status', [ItemController::class, 'toggleStatus'])->name('toggle-status');
        });

        // Stock Transaction Management
        Route::prefix('admin/stock-transactions')->name('admin.stock-transactions.')->group(function () {
            Route::get('/', [StockTransactionController::class, 'index'])->name('index');
            Route::get('/create', [StockTransactionController::class, 'create'])->name('create');
            Route::post('/', [StockTransactionController::class, 'store'])->name('store');
        });

        // Distribution Management
        Route::prefix('admin/distributions')
            ->name('admin.distributions.')
            ->group(function () {
                Route::get('/', [DistributionController::class, 'index'])
                    ->name('index');

                Route::get('/create/{assistanceRequest}', [DistributionController::class, 'create'])
                    ->name('create');

                Route::post('/{assistanceRequest}', [DistributionController::class, 'store'])
                    ->name('store');

                Route::get('/{distribution}', [DistributionController::class, 'show'])
                    ->name('show');
            });

        // Assistance Request Management
        Route::prefix('admin/assistance-requests')
            ->name('admin.assistance-requests.')
            ->group(function () {

                Route::get('/', [AssistanceRequestController::class, 'adminIndex'])
                    ->name('index');

                Route::get('/create', [AssistanceRequestController::class, 'adminCreate'])
                    ->name('create');

                Route::post('/', [AssistanceRequestController::class, 'adminStore'])
                    ->name('store');
                Route::post('/{assistanceRequest}/decision', [AssistanceRequestController::class, 'adminDecision'])
                    ->name('decision');

                Route::get('/{assistanceRequest}', [AssistanceRequestController::class, 'adminShow'])
                    ->name('show');
            });

        // Audit Logs
        Route::get('/admin/activity-logs', [ActivityLogController::class, 'index'])
            ->name('admin.activity-logs.index');
    });
});
