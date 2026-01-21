<?php

use App\Http\Controllers\Admin\ApprovalController;
use App\Http\Controllers\Admin\AuditLogController;
use App\Http\Controllers\Admin\CashAccountController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PublicSettingController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\TransactionController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicTransparencyController;
use Illuminate\Support\Facades\Route;

use App\Services\PrayerScheduleService;

use App\Services\FinanceService;
use App\Models\Transaction;
use App\Models\CashAccount;

Route::get('/', function (PrayerScheduleService $prayerService, FinanceService $financeService) {
    // 1. Prayer Schedule
    $schedule = $prayerService->getSchedule('1104'); // Kab. Tangerang

    // 2. Financial Summary (Mushola Only)
    // Calculate Initial Balance (Non-Rukem Accounts)
    $musholaInitial = CashAccount::where('name', 'not like', '%Rukem%')->sum('opening_balance');

    // Calculate Income/Expense (Mushola Categories)
    $totals = $financeService->getApprovedTotalsForPeriod(null, null, ['group' => 'mushola']);

    // Total Balance = Initial + (Income - Expense)
    $totalBalance = $musholaInitial + $totals['income'] - $totals['expense'];

    // 3. Recent Transactions (Mushola Only, Last 10 Income)
    $recentTransactions = Transaction::with('category')
        ->approved()
        ->where('type', 'income')
        ->whereHas('category', function ($q) {
            $q->where('group', 'mushola');
        })
        ->latest('trx_date')
        ->orderByDesc('id')
        ->take(10)
        ->get();

    // 4. News & Activities
    $latestNews = \App\Models\News::whereNotNull('published_at')
        ->where('published_at', '<=', now())
        ->latest('published_at')
        ->take(4)
        ->get();

    return view('welcome', compact('schedule', 'totalBalance', 'recentTransactions', 'latestNews'));
});

Route::get('/berita/{news:slug}', function (\App\Models\News $news) {
    return view('news.show', compact('news'));
})->name('news.show');

Route::get('/dashboard', function () {
    return redirect()->route('admin.dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::get('/transparansi/{group?}', PublicTransparencyController::class)
    ->where('group', 'mushola|rukem')
    ->name('public.transparency');
Route::get('/jadwal-sholat', \App\Http\Controllers\PublicPrayerScheduleController::class)->name('public.prayer-schedule');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/', fn() => redirect()->route('admin.dashboard'));
        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->middleware('permission:view dashboard')
            ->name('dashboard');

        Route::middleware('permission:manage cash accounts')->group(function () {
            Route::delete('cash-accounts/{cash_account}/force-delete', [CashAccountController::class, 'forceDelete'])
                ->name('cash-accounts.force-delete');
            Route::resource('cash-accounts', CashAccountController::class)->except(['show']);
        });

        Route::middleware('permission:manage categories')->group(function () {
            Route::resource('categories', CategoryController::class)->except(['show']);
        });

        Route::get('transactions', [TransactionController::class, 'index'])
            ->middleware('permission:view transactions')
            ->name('transactions.index');
        Route::get('transactions/create', [TransactionController::class, 'create'])
            ->middleware('permission:create transactions')
            ->name('transactions.create');
        Route::post('transactions', [TransactionController::class, 'store'])
            ->middleware('permission:create transactions')
            ->name('transactions.store');
        Route::get('transactions/{transaction}', [TransactionController::class, 'show'])
            ->middleware('permission:view transactions')
            ->name('transactions.show');
        Route::get('transactions/{transaction}/edit', [TransactionController::class, 'edit'])
            ->middleware('permission:edit transactions')
            ->name('transactions.edit');
        Route::patch('transactions/{transaction}', [TransactionController::class, 'update'])
            ->middleware('permission:edit transactions')
            ->name('transactions.update');
        Route::post('transactions/{transaction}/attachments', [TransactionController::class, 'storeAttachment'])
            ->middleware('permission:edit transactions')
            ->name('transactions.attachments.store');
        Route::get('transactions/attachments/{attachment}', [TransactionController::class, 'viewAttachment'])
            ->middleware('permission:view transactions')
            ->name('transactions.attachments.view');
        Route::post('transactions/{transaction}/void', [TransactionController::class, 'void'])
            ->middleware('permission:void transactions')
            ->name('transactions.void');

        Route::get('approvals', [ApprovalController::class, 'index'])
            ->middleware('permission:approve transactions')
            ->name('approvals.index');
        Route::post('approvals/{transaction}/approve', [ApprovalController::class, 'approve'])
            ->middleware('permission:approve transactions')
            ->name('approvals.approve');
        Route::post('approvals/{transaction}/reject', [ApprovalController::class, 'reject'])
            ->middleware('permission:approve transactions')
            ->name('approvals.reject');

        Route::get('reports', [ReportController::class, 'index'])
            ->middleware('permission:view reports')
            ->name('reports.index');
        Route::get('reports/export/pdf', [ReportController::class, 'exportPdf'])
            ->middleware('permission:export reports')
            ->name('reports.export.pdf');
        Route::get('reports/export/excel', [ReportController::class, 'exportExcel'])
            ->middleware('permission:export reports')
            ->name('reports.export.excel');

        Route::get('settings/public', [PublicSettingController::class, 'edit'])
            ->middleware('permission:manage public settings')
            ->name('settings.public.edit');
        Route::patch('settings/public', [PublicSettingController::class, 'update'])
            ->middleware('permission:manage public settings')
            ->name('settings.public.update');

        Route::get('audit-logs', [AuditLogController::class, 'index'])
            ->middleware('permission:view audit logs')
            ->name('audit-logs.index');

        Route::middleware('permission:manage users')->group(function () {
            Route::resource('users', \App\Http\Controllers\Admin\UserController::class)->except(['show']);
        });

        Route::middleware('permission:manage roles')->group(function () {
            Route::resource('roles', \App\Http\Controllers\Admin\RoleController::class)->except(['show']);
        });

        Route::resource('news', \App\Http\Controllers\Admin\NewsController::class);
    });
});

require __DIR__ . '/auth.php';
