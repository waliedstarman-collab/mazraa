<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RevenueController;
use App\Http\Controllers\InventoryItemController;
use App\Http\Controllers\WorkerController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware('auth')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
   Route::get('bank-transfers/export', [\App\Http\Controllers\BankTransferController::class, 'export'])
    ->name('bank-transfers.export');

Route::resource('bank-transfers', \App\Http\Controllers\BankTransferController::class);

    Route::resource('bank-transfers', \App\Http\Controllers\BankTransferController::class);
    
    // ==================== إدارة الفئات والقطاعات (للأدمن فقط) ====================
    Route::middleware('admin')->group(function () {
        // الفئات
        Route::get('/categories', [App\Http\Controllers\ExpenseCategoryController::class, 'index'])->name('categories.index');
        Route::post('/categories', [App\Http\Controllers\ExpenseCategoryController::class, 'store'])->name('categories.store');
        Route::put('/categories/{category}', [App\Http\Controllers\ExpenseCategoryController::class, 'update'])->name('categories.update');
        Route::delete('/categories/{category}', [App\Http\Controllers\ExpenseCategoryController::class, 'destroy'])->name('categories.destroy');

        // القطاعات
        Route::get('/sectors', [App\Http\Controllers\SectorController::class, 'index'])->name('sectors.index');
        Route::post('/sectors', [App\Http\Controllers\SectorController::class, 'store'])->name('sectors.store');
        Route::put('/sectors/{sector}', [App\Http\Controllers\SectorController::class, 'update'])->name('sectors.update');
        Route::delete('/sectors/{sector}', [App\Http\Controllers\SectorController::class, 'destroy'])->name('sectors.destroy');
    });

    // ==================== المصروفات ====================
    Route::get('/expenses', [ExpenseController::class, 'index'])->name('expenses.index');
    Route::get('/expenses/export', [ExpenseController::class, 'export'])->name('expenses.export');

    Route::middleware('admin')->group(function () {
        Route::get('/expenses/create', [ExpenseController::class, 'create'])->name('expenses.create');
        Route::post('/expenses', [ExpenseController::class, 'store'])->name('expenses.store');
        Route::get('/expenses/{expense}/edit', [ExpenseController::class, 'edit'])->name('expenses.edit');
        Route::put('/expenses/{expense}', [ExpenseController::class, 'update'])->name('expenses.update');
        Route::delete('/expenses/{expense}', [ExpenseController::class, 'destroy'])->name('expenses.destroy');
        Route::delete('/attachments/{attachment}', [ExpenseController::class, 'destroyAttachment'])->name('attachments.destroy');
    });

    // عرض تفاصيل المصروف والفاتورة (في النهاية ليكون متاحاً للأدمن والملاك)
    Route::get('/expenses/{expense}', [ExpenseController::class, 'show'])->name('expenses.show');

    // ==================== الإيرادات ====================
    Route::get('/revenues', [RevenueController::class, 'index'])->name('revenues.index');
    Route::get('/revenues/export', [RevenueController::class, 'export'])->name('revenues.export');

    Route::middleware('admin')->group(function () {
        Route::get('/revenues/create', [RevenueController::class, 'create'])->name('revenues.create');
        Route::post('/revenues', [RevenueController::class, 'store'])->name('revenues.store');
        Route::get('/revenues/{revenue}/edit', [RevenueController::class, 'edit'])->name('revenues.edit');
        Route::put('/revenues/{revenue}', [RevenueController::class, 'update'])->name('revenues.update');
        Route::delete('/revenues/{revenue}', [RevenueController::class, 'destroy'])->name('revenues.destroy');
    });

    // ==================== العمال ====================
    Route::get('/workers', [WorkerController::class, 'index'])->name('workers.index');
    Route::get('/workers/export', [WorkerController::class, 'export'])->name('workers.export');

    Route::middleware('admin')->group(function () {
        Route::get('/workers/create', [WorkerController::class, 'create'])->name('workers.create');
        Route::post('/workers', [WorkerController::class, 'store'])->name('workers.store');
        Route::get('/workers/{worker}/edit', [WorkerController::class, 'edit'])->name('workers.edit');
        Route::put('/workers/{worker}', [WorkerController::class, 'update'])->name('workers.update');
        Route::delete('/workers/{worker}', [WorkerController::class, 'destroy'])->name('workers.destroy');

        // السلف والرواتب
        Route::post('/workers/{worker}/advances', [WorkerController::class, 'storeAdvance'])->name('workers.advances.store');
        Route::delete('/workers/advances/{advance}', [WorkerController::class, 'destroyAdvance'])->name('workers.advances.destroy');
        Route::post('/workers/{worker}/payments', [WorkerController::class, 'storePayment'])->name('workers.payments.store');
    });

    // كشف الحساب (للجميع)
    Route::get('/workers/{worker}', [WorkerController::class, 'show'])->name('workers.show');

    // ==================== المخازن ====================
    Route::get('/inventory', [InventoryItemController::class, 'index'])->name('inventory.index');
    Route::get('/inventory/export', [InventoryItemController::class, 'export'])->name('inventory.export');

    Route::middleware('admin')->group(function () {
        Route::get('/inventory/create', [InventoryItemController::class, 'create'])->name('inventory.create');
        Route::post('/inventory', [InventoryItemController::class, 'store'])->name('inventory.store');
        Route::post('/inventory/{inventory}/movements', [InventoryItemController::class, 'storeMovement'])->name('inventory.movements.store');
    });

    Route::get('/inventory/{inventory}', [InventoryItemController::class, 'show'])->name('inventory.show');

    // ==================== الحالة الفنية وتطور العمل ====================
    Route::get('/work-progress', [App\Http\Controllers\WorkProgressController::class, 'index'])->name('work-progress.index');
    Route::get('/work-progress/export', [App\Http\Controllers\WorkProgressController::class, 'export'])->name('work-progress.export');

    Route::middleware('admin')->group(function () {
        Route::get('/work-progress/create', [App\Http\Controllers\WorkProgressController::class, 'create'])->name('work-progress.create');
        Route::post('/work-progress', [App\Http\Controllers\WorkProgressController::class, 'store'])->name('work-progress.store');
        Route::get('/work-progress/{work_progress}/edit', [App\Http\Controllers\WorkProgressController::class, 'edit'])->name('work-progress.edit');
        Route::put('/work-progress/{work_progress}', [App\Http\Controllers\WorkProgressController::class, 'update'])->name('work-progress.update');
        Route::delete('/work-progress/{work_progress}', [App\Http\Controllers\WorkProgressController::class, 'destroy'])->name('work-progress.destroy');
        Route::delete('/work-progress/attachments/{attachment}', [App\Http\Controllers\WorkProgressController::class, 'destroyAttachment'])->name('work-progress.attachments.destroy');
    });

    // ==================== المستحقات (ما لك وما عليك) ====================
    Route::get('/accounts', [App\Http\Controllers\AccountController::class, 'index'])->name('accounts.index');
    Route::get('/accounts/export', [App\Http\Controllers\AccountController::class, 'export'])->name('accounts.export');

    Route::middleware('admin')->group(function () {
        Route::post('/accounts/payables', [App\Http\Controllers\AccountController::class, 'storePayable'])->name('accounts.payables.store');
        Route::post('/accounts/payables/{payable}/pay', [App\Http\Controllers\AccountController::class, 'payPayable'])->name('accounts.payables.pay');
        Route::delete('/accounts/payables/{payable}', [App\Http\Controllers\AccountController::class, 'destroyPayable'])->name('accounts.payables.destroy');

        Route::post('/accounts/receivables', [App\Http\Controllers\AccountController::class, 'storeReceivable'])->name('accounts.receivables.store');
        Route::post('/accounts/receivables/{receivable}/receive', [App\Http\Controllers\AccountController::class, 'receiveReceivable'])->name('accounts.receivables.receive');
        Route::delete('/accounts/receivables/{receivable}', [App\Http\Controllers\AccountController::class, 'destroyReceivable'])->name('accounts.receivables.destroy');
    });

    // ==================== الموازنة التقديرية ====================
    Route::get('/budgets', [App\Http\Controllers\BudgetController::class, 'index'])->name('budgets.index');
    Route::get('/budgets/export', [App\Http\Controllers\BudgetController::class, 'export'])->name('budgets.export');

    Route::middleware('admin')->group(function () {
        Route::post('/budgets/{budget}/items', [App\Http\Controllers\BudgetController::class, 'storeItem'])->name('budgets.items.store');
        Route::put('/budgets/items/{item}', [App\Http\Controllers\BudgetController::class, 'updateItem'])->name('budgets.items.update');
        Route::delete('/budgets/items/{item}', [App\Http\Controllers\BudgetController::class, 'destroyItem'])->name('budgets.items.destroy');
    });

    // ==================== الأصول والمعدات ====================
    Route::get('/assets', [App\Http\Controllers\AssetController::class, 'index'])->name('assets.index');
    Route::get('/assets/export', [App\Http\Controllers\AssetController::class, 'export'])->name('assets.export');

    Route::middleware('admin')->group(function () {
        Route::get('/assets/create', [App\Http\Controllers\AssetController::class, 'create'])->name('assets.create');
        Route::post('/assets', [App\Http\Controllers\AssetController::class, 'store'])->name('assets.store');
        Route::get('/assets/{asset}/edit', [App\Http\Controllers\AssetController::class, 'edit'])->name('assets.edit');
        Route::put('/assets/{asset}', [App\Http\Controllers\AssetController::class, 'update'])->name('assets.update');
        Route::delete('/assets/{asset}', [App\Http\Controllers\AssetController::class, 'destroy'])->name('assets.destroy');

        // إدارة الصيانة
        Route::post('/assets/{asset}/maintenance', [App\Http\Controllers\AssetController::class, 'storeMaintenance'])->name('assets.maintenance.store');
        Route::delete('/assets/maintenance/{maintenance}', [App\Http\Controllers\AssetController::class, 'destroyMaintenance'])->name('assets.maintenance.destroy');
    });

    // سجل الصيانة (للجميع)
    Route::get('/assets/{asset}', [App\Http\Controllers\AssetController::class, 'show'])->name('assets.show');

    // ==================== الملف الشخصي ====================
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';