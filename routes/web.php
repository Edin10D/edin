<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SalesReportController;

Route::redirect('/', '/app/login');
Route::middleware(['auth'])->group(function () {
    Route::get('/admin/reports/sales.pdf', [SalesReportController::class, 'admin'])
        ->name('reports.sales.admin');

    Route::get('/app/reports/my-sales.pdf', [SalesReportController::class, 'franchise'])
        ->name('reports.sales.franchise');
});