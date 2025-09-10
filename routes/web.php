<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\AuthManager;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\IncidentReportController;
use App\Http\Controllers\EmergencyContactController;
use App\Http\Controllers\SupportContactController;

use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminReportController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\Admin\AdminDirectoryController;

// AI helpers (your existing services)
use App\Models\IncidentReport;
use App\Jobs\AnalyzeIncidentReport;
use App\Services\AiNlpService;

// NEW for OTP verification
use App\Http\Controllers\Auth\EmailVerificationController;

// ✅ NEW for dashboard controller
use App\Http\Controllers\DashboardController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Home Route
Route::get('/home', function () {
    return Auth::check()
        ? redirect()->route('dashboard')
        : view('welcome');
})->name('home');

/* =======================================================
|  Auth (Login / Register + OTP)
======================================================= */
Route::middleware('guest')->group(function () {
    // Login
    Route::get('/login', [AuthManager::class, 'login'])->name('login');
    Route::post('/login', [AuthManager::class, 'loginPost'])->name('login.post');

    // Registration
    Route::get('/registration', [AuthManager::class, 'registration'])->name('registration');
    Route::post('/registration', [AuthManager::class, 'registrationPost'])->name('registration.post');

    // OTP verification (email code)
    Route::get('/verify-email', [EmailVerificationController::class, 'showVerifyForm'])
        ->name('verify.email.form');

    Route::post('/verify-email/send', [EmailVerificationController::class, 'send'])
        ->middleware('throttle:3,1') // at most 3 resends per minute
        ->name('verify.email.send');

    Route::post('/verify-email/confirm', [EmailVerificationController::class, 'verify'])
        ->name('verify.email.confirm');

    //Routes (web.php)
    //→ EmailVerificationController (show/send/verify)
    //→ uses EmailOtp (Model) to store/check OTP
    //→ uses EmailVerificationOtp (Mailable) to send email
    //→ renders verify-email.blade.php (the OTP form UI)
    
});

// Logout
Route::post('/logout', [AuthManager::class, 'logout'])->name('logout');

/* =======================================================
|  Dashboard
|  - Admins auto-redirect to admin dashboard
|  - Normal users see user dashboard
======================================================= */
Route::middleware(['auth'])->get('/dashboard', [DashboardController::class, 'index'])
    ->name('dashboard');

/* =======================================================
|  Authenticated User Routes
======================================================= */
Route::middleware(['auth'])->group(function () {
    // Profile
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');

    // Incident reporting
    Route::get('/incident', [IncidentReportController::class, 'create'])->name('incident');
    Route::post('/incident', [IncidentReportController::class, 'store'])->name('incident.store');

    // Emergency Contacts
    Route::get('/contacts', [EmergencyContactController::class, 'index'])->name('contacts.index');
    Route::get('/contacts/create', [EmergencyContactController::class, 'create'])->name('contacts.create');
    Route::post('/contacts', [EmergencyContactController::class, 'store'])->name('contacts.store');
    Route::get('/contacts/{id}/edit', [EmergencyContactController::class, 'edit'])->name('contacts.edit');
    Route::put('/contacts/{id}', [EmergencyContactController::class, 'update'])->name('contacts.update');
    Route::delete('/contacts/{id}', [EmergencyContactController::class, 'destroy'])->name('contacts.destroy');

    // Support Directory (user-facing)
    Route::get('/support-directory', [SupportContactController::class, 'index'])->name('support.directory');
});

/* =======================================================
|  Admin Routes
======================================================= */
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    // Reports
    Route::get('reports', [AdminReportController::class,'index'])->name('reports.index');
    Route::get('reports/{report}', [AdminReportController::class,'show'])->name('reports.show');
    Route::patch('reports/{report}/flag', [AdminReportController::class,'toggleFlag'])->name('reports.flag');
    Route::patch('reports/{report}/status', [AdminReportController::class,'updateStatus'])->name('reports.status');
    Route::delete('reports/{report}', [AdminReportController::class,'destroy'])->name('reports.destroy');

    // Directory
    Route::get('directory', [AdminDirectoryController::class,'index'])->name('directory.index');
    Route::post('directory', [AdminDirectoryController::class,'store'])->name('directory.store');
    Route::put('directory/{entry}', [AdminDirectoryController::class,'update'])->name('directory.update');
    Route::delete('directory/{entry}', [AdminDirectoryController::class,'destroy'])->name('directory.destroy');

    // Support Contacts (Admin)
    Route::get('support-contacts', [SupportContactController::class, 'adminIndex'])->name('support-contacts.index');
    Route::get('support-contacts/create', [SupportContactController::class, 'create'])->name('support-contacts.create');
    Route::post('support-contacts', [SupportContactController::class, 'store'])->name('support-contacts.store');
    Route::get('support-contacts/{supportContact}/edit', [SupportContactController::class, 'edit'])->name('support-contacts.edit');
    Route::put('support-contacts/{supportContact}', [SupportContactController::class, 'update'])->name('support-contacts.update');
    Route::delete('support-contacts/{supportContact}', [SupportContactController::class, 'destroy'])->name('support-contacts.destroy');
    Route::post('support-contacts/{supportContact}/toggle-verification', [SupportContactController::class, 'toggleVerification'])->name('support-contacts.toggle-verification');
    Route::post('support-contacts/{supportContact}/toggle-active', [SupportContactController::class, 'toggleActive'])->name('support-contacts.toggle-active');

    // AI Routes
    Route::post('ai/queue/{report}', function (IncidentReport $report) {
        dispatch(new AnalyzeIncidentReport($report->id))->onQueue('ai');
        return back()->with('status', "AI analysis queued for report #{$report->id}");
    })->name('ai.queue');

    Route::get('ai/test/{report}', function (IncidentReport $report, AiNlpService $ai) {
        $out = $ai->analyze(
            $report->description,
            $report->location,
            optional($report->incident_time)?->toDateTimeString()
        );

        $report->update([
            'ai_category'  => $out['category'],
            'ai_severity'  => $out['severity'],
            'ai_sentiment' => $out['sentiment'],
            'ai_keywords'  => $out['keywords'],
        ]);

        return response()->json(['report_id' => $report->id, 'ai' => $out]);
    })->name('ai.test');

    Route::get('ai/insights', function () {
        $reports = IncidentReport::latest()->paginate(10);
        return view('admin.ai-insights', compact('reports'));
    })->name('ai.insights');
});

/* =======================================================
|  Default
======================================================= */
Route::get('/', function () {
    return view('welcome');
});