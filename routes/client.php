<?php

use App\Http\Controllers\Client\PortalController;
use Illuminate\Support\Facades\Route;

Route::prefix('client')->name('client.')
    ->middleware(['auth', 'role:client'])
    ->group(function () {
        Route::get('dashboard', [PortalController::class, 'dashboard'])->name('dashboard');

        Route::get('cases', [PortalController::class, 'cases'])->name('cases');
        Route::get('cases/{matter}', [PortalController::class, 'caseShow'])->name('cases.show');

        Route::get('appointments', [PortalController::class, 'appointments'])->name('appointments');

        Route::match(['get', 'post'], 'messages', [PortalController::class, 'messages'])->name('messages');

        Route::get('documents', [PortalController::class, 'documents'])->name('documents');
        Route::post('documents', [PortalController::class, 'uploadDocument'])->name('documents.upload');
        Route::get('documents/{document}/download', [PortalController::class, 'downloadDocument'])->name('documents.download');

        Route::get('invoices', [PortalController::class, 'invoices'])->name('invoices');
        Route::get('invoices/{invoice}', [PortalController::class, 'invoiceShow'])->name('invoices.show');

        Route::get('notifications', [PortalController::class, 'notifications'])->name('notifications');
    });
