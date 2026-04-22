<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BillingController;
use App\Http\Controllers\GrnController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\SupplierPaymentController;
use App\Http\Controllers\ChequeController;
use App\Http\Controllers\MasterController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\ReportController;

// Home
Route::get('/', function () {
    return redirect('/dashboard');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->name('dashboard');

// Billing (Sales)
Route::resource('billing', BillingController::class);
Route::get('/billing/search', [BillingController::class, 'search'])->name('billing.search');
Route::get('/billing/{sale}/edit', [BillingController::class, 'edit'])->name('billing.edit');
Route::put('/billing/{sale}', [BillingController::class, 'update'])->name('billing.update');
Route::get('/billing/{sale}/print', [BillingController::class, 'print'])->name('billing.print');
Route::get('/api/items/{item}/stock', [BillingController::class, 'getItemStock'])->name('api.items.stock');

// GRN (Purchase)
Route::resource('grn', GrnController::class);
Route::get('/grn/search', [GrnController::class, 'search'])->name('grn.search');

// Customer Payments
Route::resource('payments', PaymentController::class);
Route::get('/api/customer/{customer}/invoices', [PaymentController::class, 'getCustomerInvoices'])->name('api.customer.invoices');

// Supplier Payments
Route::resource('supplier-payments', SupplierPaymentController::class);
Route::get('/api/supplier/{supplier}/grns', [SupplierPaymentController::class, 'getSupplierGrns'])->name('api.supplier.grns');

// Cheques
Route::get('/cheques', [ChequeController::class, 'index'])->name('cheques.index');
Route::get('/cheques/incoming', [ChequeController::class, 'incoming'])->name('cheques.incoming');
Route::get('/cheques/outgoing', [ChequeController::class, 'outgoing'])->name('cheques.outgoing');
Route::patch('/cheques/{cheque}/status', [ChequeController::class, 'updateStatus'])->name('cheques.update-status');

// Master Data
Route::get('/master/items', [MasterController::class, 'itemsIndex'])->name('master.items');
Route::post('/master/items', [MasterController::class, 'itemsStore'])->name('master.items.store');
Route::patch('/master/items/{item}', [MasterController::class, 'itemsUpdate'])->name('master.items.update');

Route::get('/master/customers', [MasterController::class, 'customersIndex'])->name('master.customers');
Route::post('/master/customers', [MasterController::class, 'customersStore'])->name('master.customers.store');
Route::patch('/master/customers/{customer}', [MasterController::class, 'customersUpdate'])->name('master.customers.update');

Route::get('/master/suppliers', [MasterController::class, 'suppliersIndex'])->name('master.suppliers');
Route::post('/master/suppliers', [MasterController::class, 'suppliersStore'])->name('master.suppliers.store');
Route::patch('/master/suppliers/{supplier}', [MasterController::class, 'suppliersUpdate'])->name('master.suppliers.update');

Route::get('/master/expense-categories', [MasterController::class, 'expenseCategoriesIndex'])->name('master.expense-categories');
Route::post('/master/expense-categories', [MasterController::class, 'expenseCategoriesStore'])->name('master.expense-categories.store');
Route::patch('/master/expense-categories/{category}', [MasterController::class, 'expenseCategoriesUpdate'])->name('master.expense-categories.update');

// Expenses
Route::resource('expenses', ExpenseController::class);

// Reports
Route::get('/reports/sales', [ReportController::class, 'salesReport'])->name('reports.sales');
Route::get('/reports/purchase', [ReportController::class, 'purchaseReport'])->name('reports.purchase');
Route::get('/reports/stock', [ReportController::class, 'stockReport'])->name('reports.stock');
Route::get('/reports/profit', [ReportController::class, 'profitReport'])->name('reports.profit');
Route::get('/reports/expense', [ReportController::class, 'expenseReport'])->name('reports.expense');
Route::get('/reports/payment', [ReportController::class, 'paymentReport'])->name('reports.payment');
Route::get('/reports/cheque', [ReportController::class, 'chequeReport'])->name('reports.cheque');
