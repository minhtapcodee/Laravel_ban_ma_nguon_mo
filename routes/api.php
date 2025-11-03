<?php

use App\Http\Controllers\admin;
use App\Http\Controllers\client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\client\chatbot\GeminiChatController;

Route::middleware('guest')->prefix('auth')->group(function () {
    Route::post('login', [client\auth\LoginController::class, 'action']);
    Route::post('register', [client\auth\RegisterController::class, 'action']);
});

Route::middleware('auth:sanctum')->group(function () {
    Route::prefix('profile')->group(function () {
        Route::post('/change-avatar', [client\profile\InfoController::class, 'change_avatar']);
        Route::post('/change-info', [client\profile\InfoController::class, 'change_info']);
        Route::post('/change-password', [client\profile\InfoController::class, 'change_password']);
        Route::post('/withdraw', [client\profile\WithdrawController::class, 'post']);
        Route::post('/ticket', [client\profile\TicketController::class, 'post']);
        Route::post('/upload', [client\profile\UploadController::class, 'post']);
        Route::prefix('product')->group(function () {
            Route::delete('/{id}/delete', [client\profile\UploadController::class, 'delete']);
            Route::post('/{id}/edit', [client\profile\product\EditController::class, 'post']);
        });
        Route::prefix('orders')->group(function () {
            Route::post('/{id}/review', [client\profile\ReviewController::class, 'action']);
        });
    });
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/profile/change-password', [\App\Http\Controllers\Client\Profile\InfoController::class, 'change_password']);
    });

    Route::prefix('store')->group(function () {
        Route::post('/{userId}/follow', [client\store\FollowController::class, 'follow']);
        Route::post('/{userId}/unfollow', [client\store\FollowController::class, 'unfollow']);
    });
});

Route::prefix('voucher')->group(function () {
    Route::post('/check', [client\voucher\CheckController::class, 'post']);
});


Route::prefix('product')->group(function () {

    Route::get('/{id}/reviews', [client\product\IndexController::class, 'loadMoreReviews']);

    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/{id}/report', [client\report\ProductController::class, 'post']);
        Route::post('/{id}/remove', [client\product\IndexController::class, 'remove'])->name('api.product.remove');
        Route::post('/{id}/save', [client\product\IndexController::class, 'save'])->name('api.product.save');
        Route::post('/{id}/buy', [client\product\IndexController::class, 'buy'])->name('api.product.buy');
    });
});

Route::prefix('store')->group(function () {
    Route::post('/{id}/report', [client\report\StoreController::class, 'post']);
});

Route::middleware('admin')->prefix('admin')->group(function () {
    Route::prefix('account')->group(function () {
        Route::post('/{id}/edit', [admin\account\ActionController::class, 'edit_post']);
        Route::delete('/{id}/delete', [admin\account\ActionController::class, 'delete']);
    });

    Route::prefix('voucher')->group(function () {
        Route::post('/add', [admin\voucher\AddController::class, 'post']);
        Route::post('/{id}/edit', [admin\voucher\ActionController::class, 'edit_post']);
        Route::delete('/{id}/delete', [admin\voucher\ActionController::class, 'delete']);
    });

    Route::prefix('notify')->group(function () {
        Route::post('/add', [admin\notify\ActionController::class, 'add_post']);
        Route::delete('/{id}/delete', [admin\notify\ActionController::class, 'delete']);
    });


    Route::prefix('bank')->group(function () {
        Route::post('/add', [admin\bank\AddController::class, 'post']);
        Route::post('/{id}/edit', [admin\bank\ActionController::class, 'edit_post']);
        Route::delete('/{id}/delete', [admin\bank\ActionController::class, 'delete']);
    });

    Route::prefix('withdraw')->group(function () {
        Route::post('/{id}/done', [admin\withdraw\ActionController::class, 'done']);
        Route::post('/{id}/cancel', [admin\withdraw\ActionController::class, 'cancel']);
    });

    Route::prefix('ticket')->group(function () {
        Route::post('/{id}/done', [admin\ticket\ActionController::class, 'done']);
    });

    Route::prefix('report')->group(function () {
        Route::post('/{id}/done', [admin\report\ActionController::class, 'done']);
    });

    Route::prefix('product')->group(function () {
        Route::post('/{id}/done', [admin\product\ActionController::class, 'done']);
        Route::post('/{id}/cancel', [admin\product\ActionController::class, 'cancel']);
        // Route::get('/{id}/details', [admin\product\ActionController::class, 'getDetails'])->name('admin.product.details');
    });

    Route::prefix('news')->group(function () {
        Route::post('/add', [admin\news\AddController::class, 'post']);
        Route::post('/{id}/edit', [admin\news\ActionController::class, 'edit_post']);
        Route::delete('/{id}/delete', [admin\news\ActionController::class, 'delete']);
    });

    Route::prefix('setting')->group(function () {
        Route::post('/general', [admin\setting\GeneralController::class, 'post']);
    });
});
// Route::post('/admin/news/upload-image', [\App\Http\Controllers\admin\news\NewsController::class, 'uploadImage']);
// Route::post('/chat', [GeminiChatController::class, 'chat']);

use App\Http\Controllers\TransactionController;
use App\Http\Controllers\WebhookController;

Route::post('/webhook/sepay', [WebhookController::class, 'sepay']);

// Admin xem tất cả giao dịch
Route::get('/transactions', [TransactionController::class, 'index'])->middleware('auth:api');

// User xem lịch sử của mình
Route::get('/transactions/me', [TransactionController::class, 'myTransactions'])->middleware('auth:api');