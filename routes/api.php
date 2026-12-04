<?php

use App\Http\Controllers\Api\V1\AccountApiController;
use App\Http\Controllers\Api\V1\AiApiController;
use App\Http\Controllers\Api\V1\AuthApiController;
use App\Http\Controllers\Api\V1\ReportApiController;
use App\Http\Controllers\Api\V1\TransactionApiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    // 0. API Docs & OpenAPI Schema
    Route::get('/docs', function () {
        return view('docs.api');
    });
    Route::get('/openapi.json', function () {
        return response()->file(public_path('openapi.json'), ['Content-Type' => 'application/json']);
    });

    // 0.1. Autentikasi API & Token Management (Laravel Sanctum)
    Route::post('/auth/register', [AuthApiController::class, 'register']);
    Route::post('/auth/login', [AuthApiController::class, 'login']);
    Route::post('/auth/google', [AuthApiController::class, 'googleAuth']);
    Route::post('/auth/forgot-password', [AuthApiController::class, 'forgotPassword']);
    Route::post('/auth/reset-password', [AuthApiController::class, 'resetPassword']);
    Route::middleware('auth:sanctum')->group(function () {
        Route::get('/auth/me', [AuthApiController::class, 'me']);
        Route::post('/auth/logout', [AuthApiController::class, 'logout']);
    });

    // 1. Master Accounts (COA) & Data Pendukung
    Route::get('/accounts', [AccountApiController::class, 'index']);
    Route::post('/accounts', [AccountApiController::class, 'store'])->middleware('subscription.writable');
    Route::delete('/accounts/{id}', [AccountApiController::class, 'destroy'])->middleware('subscription.writable');
    Route::post('/accounts/initial-balances', [AccountApiController::class, 'updateInitialBalances'])->middleware('subscription.writable');
    
    // Master Kontak (Vendor & Customer / Klien)
    Route::get('/contacts', [AccountApiController::class, 'contacts']);
    Route::get('/contacts/{id}', [AccountApiController::class, 'showContact']);
    Route::post('/contacts', [AccountApiController::class, 'storeContact'])->middleware('subscription.writable');
    Route::match(['put', 'patch'], '/contacts/{id}', [AccountApiController::class, 'updateContact'])->middleware('subscription.writable');
    Route::delete('/contacts/{id}', [AccountApiController::class, 'destroyContact'])->middleware('subscription.writable');
    Route::get('/vendors', [AccountApiController::class, 'vendors']);
    Route::get('/customers', [AccountApiController::class, 'customers']);
    
    // Master Departemen (Divisi)
    Route::get('/departments', [AccountApiController::class, 'departments']);
    Route::get('/departments/{id}', [AccountApiController::class, 'showDepartment']);
    Route::post('/departments', [AccountApiController::class, 'storeDepartment'])->middleware('subscription.writable');
    Route::match(['put', 'patch'], '/departments/{id}', [AccountApiController::class, 'updateDepartment'])->middleware('subscription.writable');
    Route::delete('/departments/{id}', [AccountApiController::class, 'destroyDepartment'])->middleware('subscription.writable');
    
    // Master Proyek (Project) & Sub-Proyek
    Route::get('/projects', [AccountApiController::class, 'projects']);
    Route::get('/projects/{id}', [AccountApiController::class, 'showProject']);
    Route::post('/projects', [AccountApiController::class, 'storeProject'])->middleware('subscription.writable');
    Route::match(['put', 'patch'], '/projects/{id}', [AccountApiController::class, 'updateProject'])->middleware('subscription.writable');
    Route::delete('/projects/{id}', [AccountApiController::class, 'destroyProject'])->middleware('subscription.writable');

    // Dedicated Sub-Proyek Routes
    Route::get('/sub-projects', [AccountApiController::class, 'subProjects']);
    Route::post('/sub-projects', [AccountApiController::class, 'storeProject'])->middleware('subscription.writable');
    Route::get('/projects/{id}/sub-projects', [AccountApiController::class, 'subProjectsOfParent']);
    Route::post('/projects/{id}/sub-projects', [AccountApiController::class, 'storeSubProjectOfParent'])->middleware('subscription.writable');
    
    // Master Tag / Label
    Route::get('/tags', [AccountApiController::class, 'tags']);
    Route::post('/tags', [AccountApiController::class, 'storeTag'])->middleware('subscription.writable');
    
    // Master Cara Pembayaran & Master Bundle Lengkap
    Route::get('/payment-methods', [AccountApiController::class, 'paymentMethods']);
    Route::get('/master-bundle', [AccountApiController::class, 'masterBundle']);

    // 2. Transaksi Majemuk & Transaksi Umum (Jurnal Otomatis)
    Route::get('/transactions', [TransactionApiController::class, 'index']);
    Route::post('/transactions', [TransactionApiController::class, 'store'])->middleware('subscription.writable');
    Route::get('/transactions/{id}', [TransactionApiController::class, 'show']);
    Route::match(['put', 'patch'], '/transactions/{id}', [TransactionApiController::class, 'update'])->middleware('subscription.writable');
    Route::delete('/transactions/{id}', [TransactionApiController::class, 'destroy'])->middleware('subscription.writable');

    // 3. Reports & Jurnal
    Route::match(['get', 'post'], '/dashboard/summary', [ReportApiController::class, 'dashboardSummary']);
    Route::match(['get', 'post'], '/reports/journal', [ReportApiController::class, 'journal']);
    Route::match(['get', 'post'], '/journals', [ReportApiController::class, 'journal']);
    Route::match(['get', 'post'], '/journal', [ReportApiController::class, 'journal']);

    Route::match(['get', 'post'], '/reports/profit-loss', [ReportApiController::class, 'profitAndLoss']);
    Route::match(['get', 'post'], '/reports/profit-and-loss', [ReportApiController::class, 'profitAndLoss']);
    Route::match(['get', 'post'], '/profit-loss', [ReportApiController::class, 'profitAndLoss']);

    Route::match(['get', 'post'], '/reports/balance-sheet', [ReportApiController::class, 'balanceSheet']);
    Route::match(['get', 'post'], '/reports/trial-balance', [ReportApiController::class, 'trialBalance']);
    Route::match(['get', 'post'], '/reports/general-ledger', [ReportApiController::class, 'generalLedger']);
    Route::match(['get', 'post'], '/reports/cash-flow', [ReportApiController::class, 'cashFlow']);
    Route::match(['get', 'post'], '/reports/operating-expenses', [ReportApiController::class, 'operatingExpenses']);

    // 4. AI Journaling Helper
    Route::post('/ai/parse', [AiApiController::class, 'parseNaturalLanguage'])->middleware('subscription.writable');

    // 5. Langganan & Payment Gateway (Midtrans / Xendit) untuk Mobile
    Route::get('/subscription/plans', [\App\Http\Controllers\Api\V1\SubscriptionApiController::class, 'plans']);
    Route::post('/subscription/renew', [\App\Http\Controllers\Api\V1\SubscriptionApiController::class, 'renew']);
    Route::get('/subscription/invoices/{id}/status', [\App\Http\Controllers\Api\V1\SubscriptionApiController::class, 'checkStatus']);
    Route::post('/subscription/midtrans-notification', [\App\Http\Controllers\Api\V1\SubscriptionApiController::class, 'handleMidtransNotification']);
});

