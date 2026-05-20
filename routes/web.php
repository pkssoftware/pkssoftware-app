<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProposalController;
use App\Http\Controllers\GenerateInvoiceController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\PDFController;
use App\Http\Controllers\RealisationController;
use App\Http\Controllers\MilestoneController;
use App\Http\Controllers\StatementController;
use App\Http\Controllers\SOWController;
use App\Http\Controllers\SummaryController;
use App\Http\Controllers\TeamController;



Route::get('/', function () {
    return view('welcome');
});

Route::resource('customers', CustomerController::class);
Route::resource('companies', CompanyController::class);
Route::resource('products', ProductController::class);
Route::resource('proposals', ProposalController::class);
Route::resource('summaries', SummaryController::class);
Route::resource('teams', TeamController::class);

Route::get('/', GenerateInvoiceController::class);
Route::get('invoice-pdf', [InvoiceController::class, 'index']);
Route::resource('milestones', MilestoneController::class);


// New route for listing invoices



Route::resource('realisations', RealisationController::class);


Route::resource('statements', StatementController::class);
Route::get('generate-pdf', [InvoiceController::class, 'generatePDF']);
Route::get('/invoice/download/{id}', [InvoiceController::class, 'downloadPDF'])->name('invoice.download');
Route::get('/proposal/download/{id}', [ProposalController::class, 'downloadPDF'])->name('proposal.download');
Route::get('/sow/download/{id}', [SOWController::class, 'downloadPDF'])->name('sow.download');
Route::get('sow/export', [SOWController::class, 'index']);
Route::get('/export/{type}', [SOWController::class, 'export']);
Route::get('customer/import', [App\Http\Controllers\CustomerController::class, 'index']);
Route::post('customer/import', [App\Http\Controllers\CustomerController::class, 'importExcelData'])->name('importExcelData');
Route::get('sow/import', [App\Http\Controllers\SOWController::class, 'index']);
Route::post('sow/import', [App\Http\Controllers\SOWController::class, 'importExcelData'])->name('importExcelData');
Route::get('invoice/export', [InvoiceController::class, 'index']);
Route::get('/export/{type}', [InvoiceController::class, 'export']);
Route::get('generate-summary-pdf', [SummaryController::class, 'generatePDF']);
Route::get('generate-paid-pdf', [TeamController::class, 'generatePaidPDF']);
Route::get('generate-proposal-pdf', [ProposalController::class, 'generateProposalPDF']);


