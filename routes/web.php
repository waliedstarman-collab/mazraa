<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RevenueController;
use App\Http\Controllers\InventoryItemController;
use App\Http\Controllers\WorkerController; // أضفنا هذا السطر
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        // ==================== إدارة الفئات والقطاعات ====================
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
            // عرض تفاصيل المصروف والفاتورة (متاح للأدمن والملاك)
    Route::get('/expenses/{expense}', [ExpenseController::class, 'show'])->name('expenses.show');
    
    
        });
    
    // ==================== المصروفات ====================
    Route::get('/expenses', [ExpenseController::class, 'index'])->name('expenses.index');
    Route::get('/expenses/export', [ExpenseController::class, 'export'])->name('expenses.export'); // مسار تصدير الإكسل

    Route::middleware('admin')->group(function () {
        Route::get('/expenses/create', [ExpenseController::class, 'create'])->name('expenses.create');
        Route::post('/expenses', [ExpenseController::class, 'store'])->name('expenses.store');
        Route::get('/expenses/{expense}/edit', [ExpenseController::class, 'edit'])->name('expenses.edit');
        Route::put('/expenses/{expense}', [ExpenseController::class, 'update'])->name('expenses.update');
        Route::delete('/expenses/{expense}', [ExpenseController::class, 'destroy'])->name('expenses.destroy');
        Route::delete('/attachments/{attachment}', [ExpenseController::class, 'destroyAttachment'])->name('attachments.destroy');
    });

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

    Route::middleware('admin')->group(function () {
        // 1. مسارات الإضافة والتعديل والحذف (يجب أن تأتي قبل {worker})
        Route::get('/workers/create', [WorkerController::class, 'create'])->name('workers.create');
        Route::post('/workers', [WorkerController::class, 'store'])->name('workers.store');
        Route::get('/workers/{worker}/edit', [WorkerController::class, 'edit'])->name('workers.edit');
        Route::put('/workers/{worker}', [WorkerController::class, 'update'])->name('workers.update');
        Route::delete('/workers/{worker}', [WorkerController::class, 'destroy'])->name('workers.destroy');
        Route::get('/workers/export', [WorkerController::class, 'export'])->name('workers.export');
        
        // السلف والرواتب
        Route::post('/workers/{worker}/advances', [WorkerController::class, 'storeAdvance'])->name('workers.advances.store');
        Route::delete('/workers/advances/{advance}', [WorkerController::class, 'destroyAdvance'])->name('workers.advances.destroy');
        Route::post('/workers/{worker}/payments', [WorkerController::class, 'storePayment'])->name('workers.payments.store');
    });

    // 2. مسار كشف الحساب (يجب أن يوضع في النهاية ليكون للجميع بما فيهم الملاك)
    Route::get('/workers/{worker}', [WorkerController::class, 'show'])->name('workers.show');

           // ==================== المخازن ====================
    Route::get('/inventory', [App\Http\Controllers\InventoryItemController::class, 'index'])->name('inventory.index');

    Route::middleware('admin')->group(function () {
        // 1. مسار الإضافة (يجب أن يأتي أولاً)
        Route::get('/inventory/create', [App\Http\Controllers\InventoryItemController::class, 'create'])->name('inventory.create');
        Route::post('/inventory', [App\Http\Controllers\InventoryItemController::class, 'store'])->name('inventory.store');
        
        // مسار تسجيل الحركات
        Route::post('/inventory/{inventory}/movements', [App\Http\Controllers\InventoryItemController::class, 'storeMovement'])->name('inventory.movements.store');
    });

    Route::get('/inventory/export', [App\Http\Controllers\InventoryItemController::class, 'export'])->name('inventory.export');
    

    // 2. مسار العرض (يجب أن يأتي في النهاية)
    Route::get('/inventory/{inventory}', [App\Http\Controllers\InventoryItemController::class, 'show'])->name('inventory.show');

         // ==================== الحالة الفنية وتطور العمل ====================
    Route::get('/work-progress', [App\Http\Controllers\WorkProgressController::class, 'index'])->name('work-progress.index');

    Route::middleware('admin')->group(function () {
        Route::get('/work-progress/create', [App\Http\Controllers\WorkProgressController::class, 'create'])->name('work-progress.create');
        Route::post('/work-progress', [App\Http\Controllers\WorkProgressController::class, 'store'])->name('work-progress.store');
        Route::get('/work-progress/{work_progress}/edit', [App\Http\Controllers\WorkProgressController::class, 'edit'])->name('work-progress.edit');
        Route::put('/work-progress/{work_progress}', [App\Http\Controllers\WorkProgressController::class, 'update'])->name('work-progress.update');
        Route::delete('/work-progress/{work_progress}', [App\Http\Controllers\WorkProgressController::class, 'destroy'])->name('work-progress.destroy');
        Route::delete('/work-progress/attachments/{attachment}', [App\Http\Controllers\WorkProgressController::class, 'destroyAttachment'])->name('work-progress.attachments.destroy');
        Route::get('/work-progress/export', [App\Http\Controllers\WorkProgressController::class, 'export'])->name('work-progress.export');
        
    });

        // ==================== المستحقات (ما لك وما عليك) ====================
    Route::get('/accounts', [App\Http\Controllers\AccountController::class, 'index'])->name('accounts.index');

    Route::middleware('admin')->group(function () {
        Route::post('/accounts/payables', [App\Http\Controllers\AccountController::class, 'storePayable'])->name('accounts.payables.store');
        Route::post('/accounts/payables/{payable}/pay', [App\Http\Controllers\AccountController::class, 'payPayable'])->name('accounts.payables.pay');
        Route::delete('/accounts/payables/{payable}', [App\Http\Controllers\AccountController::class, 'destroyPayable'])->name('accounts.payables.destroy');

        Route::post('/accounts/receivables', [App\Http\Controllers\AccountController::class, 'storeReceivable'])->name('accounts.receivables.store');
        Route::post('/accounts/receivables/{receivable}/receive', [App\Http\Controllers\AccountController::class, 'receiveReceivable'])->name('accounts.receivables.receive');
        Route::delete('/accounts/receivables/{receivable}', [App\Http\Controllers\AccountController::class, 'destroyReceivable'])->name('accounts.receivables.destroy');
        Route::get('/accounts/export', [App\Http\Controllers\AccountController::class, 'export'])->name('accounts.export');
        
        });

        // ==================== الموازنة التقديرية ====================
    Route::get('/budgets', [App\Http\Controllers\BudgetController::class, 'index'])->name('budgets.index');

    Route::middleware('admin')->group(function () {
        Route::post('/budgets/{budget}/items', [App\Http\Controllers\BudgetController::class, 'storeItem'])->name('budgets.items.store');
        Route::put('/budgets/items/{item}', [App\Http\Controllers\BudgetController::class, 'updateItem'])->name('budgets.items.update');
        Route::delete('/budgets/items/{item}', [App\Http\Controllers\BudgetController::class, 'destroyItem'])->name('budgets.items.destroy');
        Route::get('/budgets/export', [App\Http\Controllers\BudgetController::class, 'export'])->name('budgets.export');
        
        });

        // ==================== الأصول والمعدات ====================
    Route::get('/assets', [App\Http\Controllers\AssetController::class, 'index'])->name('assets.index');

    Route::middleware('admin')->group(function () {
        Route::get('/assets/create', [App\Http\Controllers\AssetController::class, 'create'])->name('assets.create');
        Route::post('/assets', [App\Http\Controllers\AssetController::class, 'store'])->name('assets.store');
        Route::get('/assets/{asset}/edit', [App\Http\Controllers\AssetController::class, 'edit'])->name('assets.edit');
        Route::put('/assets/{asset}', [App\Http\Controllers\AssetController::class, 'update'])->name('assets.update');
        Route::delete('/assets/{asset}', [App\Http\Controllers\AssetController::class, 'destroy'])->name('assets.destroy');
        Route::get('/assets/export', [App\Http\Controllers\AssetController::class, 'export'])->name('assets.export');
        
        // إدارة الصيانة
        Route::post('/assets/{asset}/maintenance', [App\Http\Controllers\AssetController::class, 'storeMaintenance'])->name('assets.maintenance.store');
        Route::delete('/assets/maintenance/{maintenance}', [App\Http\Controllers\AssetController::class, 'destroyMaintenance'])->name('assets.maintenance.destroy');
    });

    // مسار العرض للجميع (لأنه سيكون في نهاية المطاف)
    Route::get('/assets/{asset}', [App\Http\Controllers\AssetController::class, 'show'])->name('assets.show');
    


    // ==================== الملف الشخصي ====================
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';