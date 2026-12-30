<?php

use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\ArchiveController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BastController;
use App\Http\Controllers\ClientAccessController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Public Company Profile & Portal Entry
Route::get('/', [HomeController::class, 'index'])->name('home');

// Internal Auth (Username & Password)
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Client Access via Unique Code (KLI-XXXXXX)
Route::get('/client-access', [ClientAccessController::class, 'showForm'])->name('client-access.form');
Route::post('/client-access', [ClientAccessController::class, 'authenticate'])->name('client-access.authenticate');
Route::get('/client-access/{code}', [ClientAccessController::class, 'accessByLink'])->name('client-access.link');

// Read-Only Client Portal
Route::prefix('client-portal')->middleware(['client.access'])->name('client-portal.')->group(function () {
    Route::get('/', [ClientAccessController::class, 'portal'])->name('index');
    Route::get('/invoices/{invoice}', [ClientAccessController::class, 'showInvoice'])->name('invoices.show');
    Route::get('/invoices/{invoice}/pdf', [ClientAccessController::class, 'pdfInvoice'])->name('invoices.pdf');
    Route::get('/basts/{bast}', [ClientAccessController::class, 'showBast'])->name('basts.show');
    Route::get('/basts/{bast}/pdf', [ClientAccessController::class, 'pdfBast'])->name('basts.pdf');
    Route::post('/logout', [ClientAccessController::class, 'logout'])->name('logout');
});

// Protected Internal Portal Routes
Route::middleware(['auth', 'role:super_admin,admin,finance'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/archive', [ArchiveController::class, 'index'])->name('archive.index');
    Route::get('/activity-logs', [ActivityLogController::class, 'index'])->name('activity-logs.index');

    // Clients & Projects (Create/Edit/Delete/Regenerate Code: Super Admin & Admin)
    Route::middleware('role:super_admin,admin')->group(function () {
        Route::resource('clients', ClientController::class)->except(['index', 'show']);
        Route::post('/clients/{client}/regenerate-code', [ClientController::class, 'regenerateCode'])->name('clients.regenerate-code');
        Route::resource('projects', ProjectController::class)->except(['index', 'show']);
    });

    Route::get('/clients', [ClientController::class, 'index'])->name('clients.index');
    Route::get('/clients/{client}', [ClientController::class, 'show'])->name('clients.show');
    Route::get('/projects', [ProjectController::class, 'index'])->name('projects.index');
    Route::get('/projects/{project}', [ProjectController::class, 'show'])->name('projects.show');

    // Invoices
    Route::resource('invoices', InvoiceController::class);
    Route::post('/invoices/{invoice}/payments', [InvoiceController::class, 'recordPayment'])->name('invoices.payments.store');
    Route::patch('/invoices/{invoice}/status', [InvoiceController::class, 'updateStatus'])->name('invoices.status');
    Route::post('/invoices/{invoice}/signature', [InvoiceController::class, 'saveSignature'])->name('invoices.signature');
    Route::post('/invoices/{invoice}/attachments', [InvoiceController::class, 'uploadAttachment'])->name('invoices.attachments.store');
    Route::delete('/invoices/{invoice}/attachments/{attachment}', [InvoiceController::class, 'deleteAttachment'])->name('invoices.attachments.destroy');
    Route::get('/invoices/{invoice}/pdf', [InvoiceController::class, 'pdf'])->name('invoices.pdf');

    // BAST
    Route::resource('basts', BastController::class);
    Route::post('/basts/{bast}/signature', [BastController::class, 'saveSignature'])->name('basts.signature');
    Route::post('/basts/{bast}/attachments', [BastController::class, 'uploadAttachment'])->name('basts.attachments.store');
    Route::delete('/basts/{bast}/attachments/{attachment}', [BastController::class, 'deleteAttachment'])->name('basts.attachments.destroy');
    Route::get('/basts/{bast}/pdf', [BastController::class, 'pdf'])->name('basts.pdf');

    // Super Admin User Management
    Route::middleware('role:super_admin')->group(function () {
        Route::resource('users', UserController::class)->except(['show']);
    });
});
