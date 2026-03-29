<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PatientProfileController;
use App\Http\Controllers\NurseProfileController;
use App\Http\Controllers\HealthRecordController;
use App\Http\Controllers\ClinicalReportController;
use App\Http\Controllers\ServiceAgreementController;

use Illuminate\Support\Facades\Route;



// Public routes
Route::get('/', function () {
    return view('welcome');
});

// Authenticated routes
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', function () {
        $user = auth()->user();

        if ($user->isPatient()) {
            return redirect()->route('patient.dashboard');
        } elseif ($user->isNurse()) {
            return redirect()->route('nurse.dashboard');
        } elseif ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        return view('dashboard');
    })->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Patient routes
Route::middleware(['auth', 'role:patient'])->prefix('patient')->name('patient.')->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\PatientDashboardController::class, 'index'])->name('dashboard');

    Route::resource('profile', PatientProfileController::class)
        ->except(['index'])
        ->parameters(['profile' => 'patientProfile']);

    Route::prefix('health/{patientProfile}')->name('health.')->group(function () {
        Route::get('/', [HealthRecordController::class, 'index'])->name('index');
        Route::get('/create', [HealthRecordController::class, 'create'])->name('create');
        Route::post('/', [HealthRecordController::class, 'store'])->name('store');
        Route::delete('/{healthRecord}', [HealthRecordController::class, 'destroy'])->name('destroy');
    });

    // Clinical Report Center
    Route::prefix('reports/{patientProfile}')->name('reports.')->group(function () {
        Route::get('/', [ClinicalReportController::class, 'index'])->name('index');
        Route::post('/generate', [ClinicalReportController::class, 'generate'])->name('generate');
        Route::get('/export-pdf', [ClinicalReportController::class, 'exportPdf'])->name('pdf');
    });



});

// Public nurse profile viewing (for patients to view nurse profiles)
Route::middleware(['auth'])->group(function () {
    // Restored public nurse profile viewing
    Route::get('/nurse/profile/{profile}', [NurseProfileController::class, 'show'])->name('nurse.profile.show');

    // Messaging routes (available to all authenticated users)
    Route::prefix('messages')->name('messages.')->group(function () {
        Route::get('/', [App\Http\Controllers\MessageController::class, 'index'])->name('index');
        Route::get('/{userId}', [App\Http\Controllers\MessageController::class, 'show'])->name('show');
        Route::post('/send', [App\Http\Controllers\MessageController::class, 'store'])->name('send');
        Route::get('/conversation/{conversationId}/new', [App\Http\Controllers\MessageController::class, 'getNewMessages'])->name('new');
        Route::get('/start/{userId}', [App\Http\Controllers\MessageController::class, 'startConversation'])->name('start');
    });

    // Assignments
    Route::resource('assignments', App\Http\Controllers\AssignmentController::class)->only(['store', 'update']);
    Route::get('/assignments/{assignment}/contract', [App\Http\Controllers\AssignmentController::class, 'generateContract'])->name('assignments.contract');

    // Reviews
    Route::post('/reviews', [App\Http\Controllers\ReviewController::class, 'store'])->name('reviews.store');

    // Dynamic Service Accord (DSA)
    Route::prefix('agreements')->name('agreements.')->group(function () {
        Route::post('/create/{assignment}', [ServiceAgreementController::class, 'create'])->name('create');
        Route::get('/{contract}', [ServiceAgreementController::class, 'show'])->name('show');
        Route::patch('/{contract}', [ServiceAgreementController::class, 'update'])->name('update');
        Route::post('/{contract}/sign', [ServiceAgreementController::class, 'sign'])->name('sign');
        Route::get('/{contract}/pdf', [ServiceAgreementController::class, 'downloadPdf'])->name('pdf');

        // Edit Request Workflow
        Route::post('/{contract}/edit-request', [ServiceAgreementController::class, 'requestEdit'])->name('edit.request');
        Route::post('/{contract}/edit-approve', [ServiceAgreementController::class, 'approveEdit'])->name('edit.approve');
        Route::post('/{contract}/edit-reject', [ServiceAgreementController::class, 'rejectEdit'])->name('edit.reject');
    });


});

// Nurse routes (nurse-only access for managing profiles)
Route::middleware(['auth', 'role:nurse'])->prefix('nurse')->name('nurse.')->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\NurseDashboardController::class, 'index'])->name('dashboard');
    Route::get('/patient-profile/{patientProfile}', [App\Http\Controllers\NurseDashboardController::class, 'showPatient'])->name('patient.show');

    // My Profile - shows dedicated profile page
    Route::get('/my-profile', function () {
        return view('nurse.my-profile');
    })->name('profile.my');

    // Exclude 'show' since it's public, and 'index' isn't needed
    // Exclude 'show' since it's public, and 'index' isn't needed
    Route::resource('profile', NurseProfileController::class)->except(['index', 'show']);

    // Patient Session Routes
    Route::get('/health-checker', [App\Http\Controllers\NursePatientController::class, 'index'])->name('health-checker');
    Route::post('/connect-patient', [App\Http\Controllers\NursePatientController::class, 'connect'])->name('patient.connect');
    Route::post('/disconnect-patient', [App\Http\Controllers\NursePatientController::class, 'disconnect'])->name('patient.disconnect');

    // Nurse Send Interest
    Route::post('/send-interest', [App\Http\Controllers\AssignmentController::class, 'nurseStore'])->name('send-interest');

    // Nurse Logging Vitals
    Route::get('/log-vitals', [App\Http\Controllers\NursePatientController::class, 'createHealthRecord'])->name('health.create');
    Route::post('/log-vitals/{patientProfile}', [App\Http\Controllers\HealthRecordController::class, 'store'])->name('health.store');
    Route::delete('/log-vitals/{patientProfile}/{healthRecord}', [App\Http\Controllers\HealthRecordController::class, 'destroy'])->name('health.destroy');

    // Clinical Report Center
    Route::prefix('reports/{patientProfile}')->name('reports.')->group(function () {
        Route::get('/', [ClinicalReportController::class, 'nurseIndex'])->name('index');
        Route::post('/generate', [ClinicalReportController::class, 'generate'])->name('generate');
        Route::get('/export-pdf', [ClinicalReportController::class, 'exportPdf'])->name('pdf');
    });



});

// Admin routes
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('dashboard');
});

require __DIR__ . '/auth.php';
