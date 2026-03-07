<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TicketController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\TicketCollaboratorController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\CommandCenterController;
<<<<<<< HEAD

Route::get("/", function () {
    return view('auth.login');
})->name('home');
=======
>>>>>>> beff63ba3a3f739ece7eb4abd93f939811795823

// --- NEW: PUBLIC / SIGNED ROUTES (No Login Required) ---
// We move these out of the 'auth' group to allow "Straight Forward Review"
Route::middleware(['signed', 'web'])
    ->withoutMiddleware(['auth', 'verified']) // <--- THIS IS THE KEY FIX
    ->group(function () {

<<<<<<< HEAD
=======
// --- NEW: PUBLIC / SIGNED ROUTES (No Login Required) ---
// We move these out of the 'auth' group to allow "Straight Forward Review"
Route::middleware(['signed', 'web'])
    ->withoutMiddleware(['auth', 'verified']) // <--- THIS IS THE KEY FIX
    ->group(function () {

>>>>>>> beff63ba3a3f739ece7eb4abd93f939811795823
        // 1. Confirm/Reject Logic (Clicked from Email)
        Route::get('/tickets/{ticket}/confirm-resolution', [App\Http\Controllers\TicketConfirmationController::class, 'confirm'])
            ->name('tickets.confirm-resolution');

        Route::get('/tickets/{ticket}/reject-resolution', [App\Http\Controllers\TicketConfirmationController::class, 'reject'])
            ->name('tickets.reject-resolution');

        // 2. Rating Form (Guest Access)
        Route::get('/tickets/{ticket}/rate', [TicketController::class, 'rate'])
            ->name('tickets.rate');

        // 3. Submit Rating (Guest Access)
        Route::post('/tickets/{ticket}/rate', [TicketController::class, 'storeRating'])
            ->name('tickets.rate.store');
    });

// --- AUTHENTICATED ROUTES ---
Route::middleware(['auth', 'verified'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Command Center
    Route::get('/command-center', [CommandCenterController::class, 'index'])
        ->middleware('role:agent,admin')
        ->name('admin.command_center');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    // Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::resource('tickets', TicketController::class);

    Route::post('/tickets/{ticket}/comments', [CommentController::class, 'store'])->name('tickets.comments.store');
    Route::post('/tickets/{ticket}/claim', [TicketController::class, 'claim'])->name('tickets.claim');
    Route::post('/tickets/{ticket}/collaborators', [TicketCollaboratorController::class, 'store'])->name('tickets.collaborators.store');
    Route::post('/tickets/{ticket}/reassign', [TicketController::class, 'reassign'])->name('tickets.reassign');
    Route::post('/tickets/{ticket}/cancel', [TicketController::class, 'cancel'])->name('tickets.cancel');

    // Note: The 'rate' routes were removed from here and moved up to the 'signed' group

    Route::get('my-job-cards/{jobCard}', [App\Http\Controllers\JobCardUserController::class, 'show'])->name('job-cards.show');
    Route::post('my-job-cards/{jobCard}/sign', [App\Http\Controllers\JobCardUserController::class, 'sign'])->name('job-cards.user-sign');

    Route::get('/kb', [App\Http\Controllers\ArticleController::class, 'index'])->name('kb.index');
    Route::get('/kb/{article}', [App\Http\Controllers\ArticleController::class, 'show'])->name('kb.show');
});

// AGENT & ADMIN GROUP
Route::middleware(['auth', 'verified', 'role:agent,admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('job-cards', App\Http\Controllers\Admin\JobCardController::class);
    Route::post('job-cards/{jobCard}/sign', [App\Http\Controllers\Admin\JobCardController::class, 'saveSignature'])->name('job-cards.sign');
    Route::get('tickets/{ticket}/create-job', [App\Http\Controllers\Admin\JobCardController::class, 'createFromTicket'])->name('tickets.create-job');
    Route::resource('articles', App\Http\Controllers\Admin\ArticleController::class);
    Route::post('upload-image', [App\Http\Controllers\Admin\ArticleController::class, 'uploadImage'])->name('images.store');
});

// ADMIN ONLY GROUP
Route::middleware(['auth', 'verified', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/settings', [App\Http\Controllers\Admin\SettingsController::class, 'index'])->name('settings.index');
    Route::resource('categories', App\Http\Controllers\Admin\CategoryController::class);
    Route::patch('categories/{category}/toggle', [App\Http\Controllers\Admin\CategoryController::class, 'toggle'])->name('categories.toggle');
    Route::get('users', [App\Http\Controllers\Admin\UserController::class, 'index'])->name('users.index');
    Route::patch('users/{user}', [App\Http\Controllers\Admin\UserController::class, 'update'])->name('users.update');
    Route::resource('sla-policies', App\Http\Controllers\Admin\SlaPolicyController::class)->only(['index', 'update']);
    Route::post('users/{user}/reset-link', [UserController::class, 'sendResetLink'])->name('users.reset-link');
    Route::resource('users', UserController::class);
    Route::get('/reports', [App\Http\Controllers\Admin\ReportController::class, 'index'])->name('reports');
});

require __DIR__ . '/auth.php';
