<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () { return redirect('/admin'); });

Route::get('/admin/login', [App\Http\Controllers\Admin\AuthController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [App\Http\Controllers\Admin\AuthController::class, 'login'])->name('admin.login.post');
Route::post('/admin/logout', [App\Http\Controllers\Admin\AuthController::class, 'logout'])->name('admin.logout');

Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');

    Route::middleware('admin.only')->group(function () {
        Route::get('/workspaces', [App\Http\Controllers\Admin\WorkspaceController::class, 'index'])->name('workspaces.index');
        Route::get('/workspaces/create', [App\Http\Controllers\Admin\WorkspaceController::class, 'create'])->name('workspaces.create');
        Route::post('/workspaces', [App\Http\Controllers\Admin\WorkspaceController::class, 'store'])->name('workspaces.store');
        Route::get('/workspaces/{workspace}/edit', [App\Http\Controllers\Admin\WorkspaceController::class, 'edit'])->name('workspaces.edit');
        Route::put('/workspaces/{workspace}', [App\Http\Controllers\Admin\WorkspaceController::class, 'update'])->name('workspaces.update');
        Route::delete('/workspaces/{workspace}', [App\Http\Controllers\Admin\WorkspaceController::class, 'destroy'])->name('workspaces.destroy');

        Route::get('/workspaces/{workspace}/flow', [App\Http\Controllers\Admin\FlowController::class, 'index'])->name('workspaces.flow');
        Route::post('/workspaces/{workspace}/flow/steps', [App\Http\Controllers\Admin\FlowController::class, 'storeStep'])->name('workspaces.flow.steps.store');
        Route::put('/workspaces/{workspace}/flow/steps/{step}', [App\Http\Controllers\Admin\FlowController::class, 'updateStep'])->name('workspaces.flow.steps.update');
        Route::delete('/workspaces/{workspace}/flow/steps/{step}', [App\Http\Controllers\Admin\FlowController::class, 'destroyStep'])->name('workspaces.flow.steps.destroy');
        Route::post('/workspaces/{workspace}/flow/steps/{step}/options', [App\Http\Controllers\Admin\FlowController::class, 'storeOption'])->name('workspaces.flow.options.store');
        Route::put('/workspaces/{workspace}/flow/steps/{step}/options/{option}', [App\Http\Controllers\Admin\FlowController::class, 'updateOption'])->name('workspaces.flow.options.update');
        Route::delete('/workspaces/{workspace}/flow/steps/{step}/options/{option}', [App\Http\Controllers\Admin\FlowController::class, 'destroyOption'])->name('workspaces.flow.options.destroy');

        Route::get('/users', [App\Http\Controllers\Admin\UserController::class, 'index'])->name('users.index');
        Route::get('/users/create', [App\Http\Controllers\Admin\UserController::class, 'create'])->name('users.create');
        Route::post('/users', [App\Http\Controllers\Admin\UserController::class, 'store'])->name('users.store');
        Route::get('/users/{user}/edit', [App\Http\Controllers\Admin\UserController::class, 'edit'])->name('users.edit');
        Route::put('/users/{user}', [App\Http\Controllers\Admin\UserController::class, 'update'])->name('users.update');
        Route::delete('/users/{user}', [App\Http\Controllers\Admin\UserController::class, 'destroy'])->name('users.destroy');
    });

    Route::get('/links', [App\Http\Controllers\Admin\LinkController::class, 'index'])->name('links.index');
    Route::post('/links/generate', [App\Http\Controllers\Admin\LinkController::class, 'generate'])->name('links.generate');

    Route::get('/notifications/count', [App\Http\Controllers\Admin\NotificationController::class, 'count'])->name('notifications.count');
    Route::get('/conversations', [App\Http\Controllers\Admin\ConversationController::class, 'index'])->name('conversations.index');
    Route::get('/conversations/{conversation}', [App\Http\Controllers\Admin\ConversationController::class, 'show'])->name('conversations.show');
    Route::post('/conversations/{conversation}/reply', [App\Http\Controllers\Admin\ConversationController::class, 'reply'])->name('conversations.reply');
    Route::post('/conversations/{conversation}/close', [App\Http\Controllers\Admin\ConversationController::class, 'close'])->name('conversations.close');
    Route::post('/conversations/{conversation}/reopen', [App\Http\Controllers\Admin\ConversationController::class, 'reopen'])->name('conversations.reopen');
});

Route::post('/api/chat/{slug}/start', [App\Http\Controllers\ChatController::class, 'start'])->name('chat.start');
Route::post('/api/chat/{slug}/message', [App\Http\Controllers\ChatController::class, 'message'])->name('chat.message');
Route::get('/api/chat/{slug}/messages', [App\Http\Controllers\ChatController::class, 'messages'])->name('chat.messages');
Route::get('/{slug}', [App\Http\Controllers\ChatController::class, 'show'])->where('slug', '[A-Za-z0-9\-]+')->name('chat.show');

