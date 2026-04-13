<?php

use App\Http\Controllers\AssetCategoryController;
use App\Http\Controllers\AssetController;
use App\Http\Controllers\AssetMovementController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KnowledgeArticleController;
use App\Http\Controllers\KnowledgeCategoryController;
use App\Http\Controllers\LicenseAssignmentController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\SectorController;
use App\Http\Controllers\SectorMembershipController;
use App\Http\Controllers\SectorSettingsController;
use App\Http\Controllers\SoftwareLicenseController;
use App\Http\Controllers\TicketCategoryController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\TicketMessageController;
use App\Http\Controllers\TicketRatingController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/dashboard');

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])->name('login.store');
});

Route::middleware('auth')->group(function (): void {
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
    Route::get('/dashboard', DashboardController::class)->name('dashboard');
    Route::post('/sectors', [SectorController::class, 'store'])->name('sectors.store');
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{notification}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');

    Route::scopeBindings()
        ->prefix('/sectors/{sector}')
        ->middleware('sector.access')
        ->name('sectors.')
        ->group(function (): void {
            Route::get('/', [SectorController::class, 'show'])->name('show');

            Route::get('/settings', [SectorSettingsController::class, 'show'])->name('settings.show');
            Route::put('/settings', [SectorSettingsController::class, 'update'])->name('settings.update');

            Route::post('/members', [SectorMembershipController::class, 'store'])->name('members.store');
            Route::patch('/members/{membership}', [SectorMembershipController::class, 'update'])->name('members.update');
            Route::delete('/members/{membership}', [SectorMembershipController::class, 'destroy'])->name('members.destroy');

            Route::post('/ticket-categories', [TicketCategoryController::class, 'store'])->name('ticket-categories.store');
            Route::patch('/ticket-categories/{ticketCategory}', [TicketCategoryController::class, 'update'])->name('ticket-categories.update');
            Route::delete('/ticket-categories/{ticketCategory}', [TicketCategoryController::class, 'destroy'])->name('ticket-categories.destroy');

            Route::post('/asset-categories', [AssetCategoryController::class, 'store'])->name('asset-categories.store');
            Route::patch('/asset-categories/{assetCategory}', [AssetCategoryController::class, 'update'])->name('asset-categories.update');
            Route::delete('/asset-categories/{assetCategory}', [AssetCategoryController::class, 'destroy'])->name('asset-categories.destroy');

            Route::post('/knowledge-categories', [KnowledgeCategoryController::class, 'store'])->name('knowledge-categories.store');
            Route::patch('/knowledge-categories/{knowledgeCategory}', [KnowledgeCategoryController::class, 'update'])->name('knowledge-categories.update');
            Route::delete('/knowledge-categories/{knowledgeCategory}', [KnowledgeCategoryController::class, 'destroy'])->name('knowledge-categories.destroy');

            Route::get('/tickets', [TicketController::class, 'index'])->name('tickets.index');
            Route::get('/tickets/create', [TicketController::class, 'create'])->name('tickets.create');
            Route::post('/tickets', [TicketController::class, 'store'])->name('tickets.store');
            Route::get('/tickets/{ticket}', [TicketController::class, 'show'])->name('tickets.show');
            Route::patch('/tickets/{ticket}', [TicketController::class, 'update'])->name('tickets.update');
            Route::post('/tickets/{ticket}/reopen', [TicketController::class, 'reopen'])->name('tickets.reopen');
            Route::post('/tickets/{ticket}/messages', [TicketMessageController::class, 'store'])->name('tickets.messages.store');
            Route::post('/tickets/{ticket}/rating', [TicketRatingController::class, 'store'])->name('tickets.rating.store');

            Route::get('/assets', [AssetController::class, 'index'])->name('assets.index');
            Route::post('/assets', [AssetController::class, 'store'])->name('assets.store');
            Route::patch('/assets/{asset}', [AssetController::class, 'update'])->name('assets.update');
            Route::post('/assets/{asset}/movements', [AssetMovementController::class, 'store'])->name('assets.movements.store');

            Route::get('/licenses', [SoftwareLicenseController::class, 'index'])->name('licenses.index');
            Route::post('/licenses', [SoftwareLicenseController::class, 'store'])->name('licenses.store');
            Route::patch('/licenses/{softwareLicense}', [SoftwareLicenseController::class, 'update'])->name('licenses.update');
            Route::post('/licenses/{softwareLicense}/assignments', [LicenseAssignmentController::class, 'store'])->name('licenses.assignments.store');
            Route::delete('/licenses/assignments/{assignment}', [LicenseAssignmentController::class, 'destroy'])->name('licenses.assignments.destroy');

            Route::get('/knowledge', [KnowledgeArticleController::class, 'index'])->name('knowledge.index');
            Route::get('/knowledge/suggestions', [KnowledgeArticleController::class, 'suggestions'])->name('knowledge.suggestions');
            Route::post('/knowledge', [KnowledgeArticleController::class, 'store'])->name('knowledge.store');
            Route::get('/knowledge/{knowledgeArticle}', [KnowledgeArticleController::class, 'show'])->name('knowledge.show');
            Route::patch('/knowledge/{knowledgeArticle}', [KnowledgeArticleController::class, 'update'])->name('knowledge.update');
        });
});
