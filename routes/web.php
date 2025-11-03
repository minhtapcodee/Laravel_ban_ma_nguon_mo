<?php

use App\Http\Controllers\admin;
use App\Http\Controllers\client;
use Illuminate\Support\Facades\Route;
// use App\Http\Controllers\client\product\UploadController;

Route::controller(client\home\IndexController::class)->group(function () {
    Route::get('/', 'view')->name('home');
});

use Illuminate\Foundation\Auth\EmailVerificationRequest;


// Route hiển thị trang yêu cầu xác minh
Route::get('/email/verify', function () {
    return view('client.auth.verify-email');
})->middleware('auth')->name('verification.notice');

// Route để xử lý link xác minh trong email
Route::get('/email/verify/{id}/{hash}', function (EmailVerificationRequest $request) {
    $request->fulfill();
    return redirect('/'); // Xác minh thành công thì về home
})->middleware(['auth', 'signed'])->name('verification.verify');

// Route để gửi lại email xác minh
Route::post('/email/verification-notification', function (Illuminate\Http\Request $request) {
    $request->user()->sendEmailVerificationNotification();
    return back()->with('message', 'Liên kết xác minh đã được gửi!');
})->middleware(['auth', 'throttle:6,1'])->name('verification.send');

Route::prefix('api/search')->group(function () {
    Route::get('/filter', [client\search\ProductController::class, 'filter']);
});

Route::prefix('news')->group(function () {
    Route::get('/', [client\news\ListController::class, 'view'])->name('news.list');
    Route::get('search', [client\news\ListController::class, 'search'])->name('news.search');
    Route::get('{id}', [client\news\PostController::class, 'show'])->name('news.post');
});

// Route::get('auth', [auth\LoginController::class, 'view'])->name('login');

Route::middleware('guest')->prefix('auth')->group(function () {
    Route::get('login', [client\auth\LoginController::class, 'view'])->name('login');
    Route::get('register', [client\auth\RegisterController::class, 'view'])->name('register');
});

Route::middleware('auth')->group(function () {
    Route::prefix('profile')->group(function () {
        Route::get('info', [client\profile\InfoController::class, 'view'])->name('profile');
        Route::get('withdraw', [client\profile\WithdrawController::class, 'view'])->name('profile.withdraw');
        Route::get('ticket', [client\profile\TicketController::class, 'view'])->name('profile.ticket');
        Route::get('upload', [client\profile\UploadController::class, 'view'])->name('profile.upload');
        Route::get('/orders', [client\profile\OrdersController::class, 'view'])->name('profile.orders');
        Route::get('/notify', [client\profile\NotifyController::class, 'view'])->name('profile.notify');

        Route::prefix('product')->group(function () {
            Route::get('/list', [client\profile\product\ListController::class, 'view'])->name('profile.product.list');
            Route::get('/sell', [client\profile\product\ListController::class, 'sell'])->name('profile.product.sell');
            Route::get('/save', [client\profile\product\SaveController::class, 'view'])->name('profile.product.save');
            Route::get('/{id}/edit', [client\profile\product\EditController::class, 'view']);
        });
    });


    Route::prefix('payment')->group(function () {
        Route::get('/', [client\payment\IndexController::class, 'view'])->name('payment');
    });
    Route::any('logout', [client\auth\LoginController::class, 'destroy'])->name('logout');
});

Route::prefix('search')->group(function () {
    Route::get('/', [client\search\ProductController::class, 'view'])->name('search');
});

Route::prefix('product')->group(function () {
    Route::get('/{id}', [client\product\IndexController::class, 'view'])->name('product.show');
});
Route::prefix('store')->group(function () {
    Route::get('/{id}', [client\store\IndexController::class, 'view']);
});


Route::middleware('admin')->prefix('admin')->group(function () {

    Route::get('/', [admin\dashboards\IndexController::class, 'index'])->name('admin');
    Route::get('/dashboards', [admin\dashboards\IndexController::class, 'index'])->name('admin.dashboards');

    Route::prefix('setting')->group(function () {
        Route::get('/general', [admin\setting\GeneralController::class, 'view'])->name('admin.setting');
    });

    Route::prefix('account')->group(function () {
        Route::get('/{id}/edit', [admin\account\ActionController::class, 'edit']);
        Route::get('/member', [admin\account\MemberController::class, 'list'])->name('admin.account.member.list');
        Route::get('/admin', [admin\account\AdminController::class, 'list'])->name('admin.account.admin.list');
    });

    Route::prefix('notify')->group(function () {
        Route::get('/add', [admin\notify\ActionController::class, 'add_views'])->name('admin.notify.add');
        Route::get('/list', [admin\notify\ListController::class, 'views'])->name('admin.notify.list');
    });


    Route::prefix('bank')->group(function () {
        Route::get('/{id}/edit', [admin\bank\ActionController::class, 'edit']);
        Route::get('/add', [admin\bank\AddController::class, 'view'])->name('admin.bank.add');
        Route::get('/list', [admin\bank\ListController::class, 'view'])->name('admin.bank.list');
    });

    Route::prefix('withdraw')->group(function () {
        Route::get('/list/pending', [admin\withdraw\ListController::class, 'pending'])->name('admin.withdraw.pending');
        Route::get('/list/done', [admin\withdraw\ListController::class, 'done'])->name('admin.withdraw.done');
    });

    Route::prefix('report')->group(function () {
        Route::get('/list/pending', [admin\report\ListController::class, 'pending'])->name('admin.report.pending');
        Route::get('/list/done', [admin\report\ListController::class, 'done'])->name('admin.report.done');
    });

    Route::prefix('ticket')->group(function () {
        Route::get('/list/pending', [admin\ticket\ListController::class, 'pending'])->name('admin.ticket.pending');
        Route::get('/list/done', [admin\ticket\ListController::class, 'done'])->name('admin.ticket.done');
    });

    Route::prefix('news')->group(function () {
        Route::get('/list', [admin\news\ListController::class, 'view'])->name('admin.news.list');
        Route::get('/add', [admin\news\AddController::class, 'view'])->name('admin.news.add');
        Route::get('/{id}/edit', [admin\news\ActionController::class, 'edit']);
    });

    Route::prefix('voucher')->group(function () {
        Route::get('/{id}/edit', [admin\voucher\ActionController::class, 'edit']);
        Route::get('/add', [admin\voucher\AddController::class, 'view'])->name('admin.voucher.add');
        Route::get('/list', [admin\voucher\ListController::class, 'view'])->name('admin.voucher.list');
    });

    Route::prefix('product')->group(function () {
        Route::get('/all', [admin\product\ListController::class, 'all'])->name('admin.product.all');
        Route::get('/done', [admin\product\ListController::class, 'done'])->name('admin.product.done');
        Route::get('/pending', [admin\product\ListController::class, 'pending'])->name('admin.product.pending');
        Route::get('/cancel', [admin\product\ListController::class, 'cancel'])->name('admin.product.cancel');
    });
});

use App\Http\Controllers\Client\Product\UploadController;

Route::post('/upload-image', [UploadController::class, 'upload'])->name('upload.image');
Route::post('/api/profile/upload-avatar', [UploadController::class, 'uploadAvatar'])->name('profile.upload.avatar');
Route::middleware('auth')->group(function () {
    Route::post('/profile/change-password', [\App\Http\Controllers\Client\Profile\InfoController::class, 'change_password'])->name('profile.change-password');
});

use App\Http\Controllers\admin\news\AddController;
use App\Http\Controllers\admin\news\ListController;

Route::get('admin/news/add', [AddController::class, 'view'])->name('admin.news.add');
Route::post('admin/news/add', [AddController::class, 'post']);

// Route::get('admin/news/list', [ListController::class, 'index'])->name('admin.news.index');
Route::get('admin/news/list', [ListController::class, 'index'])->name('admin.news.list');

use App\Http\Controllers\client\chatbot\ChatController;

Route::get('/chatbot', function () {
    return view('client.chatbot.chat'); // Giao diện chat
});
Route::post('/chat', [ChatController::class, 'send']); // API POST gọi Gemin 

// Route::post('/upload-image', [UploadController::class, 'upload'])->name('upload.image');


// Route::middleware('guest')->group(function () {
//     Route::get('/callback/login-google', [auth\GoogleController::class, 'googleCallback']);
// });

// Route::middleware('auth')->group(function () {
//     Route::prefix('account')->group(function () {
//         Route::get('info', [account\setting\InfoController::class, 'index'])->name('account.info');

//         Route::prefix('setting')->group(function () {

//             Route::get('info', [account\setting\InfoController::class, 'setting'])->name('account.setting.info');
//             Route::post('info', [account\setting\InfoController::class, 'action']);

//             Route::get('address', [account\setting\AddressController::class, 'index'])->name('account.setting.address');
//             Route::post('address', [account\setting\AddressController::class, 'action']);
//             Route::post('address', [account\setting\AddressController::class, 'action']);
//             Route::post('address', [account\setting\AddressController::class, 'action']);

//             Route::put('address/edit', [account\setting\AddressController::class, 'update'])->name('account.setting.address.update');
//             Route::delete('address/{id}/delete', [account\setting\AddressController::class, 'destroy']);
//         });

//         Route::middleware('CheckStore')->group(function () {
//             Route::get('/store', [account\StoreController::class, 'index'])->name('account.store');
//             Route::post('/store', [account\StoreController::class, 'action']);
//         });

//         Route::prefix('security')->group(function () {
//             Route::get('change-password', [account\security\PassController::class, 'index'])->name('account.security.update.password');
//             Route::post('change-password', [account\security\PassController::class, 'action']);

//             Route::get('notification', [account\security\NotificationController::class, 'index'])->name('account.security.notification');
//             Route::post('notification', [account\security\NotificationController::class, 'action']);
//         });
//     });

//     Route::any('logout', [auth\LoginController::class, 'destroy'])->name('auth.logout');
// });

// Route::controller(cart\IndexController::class)->prefix('cart')->group(function () {
//     Route::get('/', 'index')->name('cart');
// });

// Route::controller(report\CreateController::class)->prefix('report')->group(function () {
//     Route::get('/create', 'index')->name('report.create');
// });

// Route::middleware('admin')->prefix('admin')->group(function () {

//     Route::get('/', [admin\IndexController::class, 'index'])->name('admin.index');

//     Route::get('/member', [admin\member\ListController::class, 'index'])->name('admin.member');
//     Route::put('/member/edit', [admin\member\EditController::class, 'action'])->name('admin.member.edit');
//     Route::delete('/member/{id}/delete', [admin\member\DeleteController::class, 'action']);

//     Route::get('/category/create', [admin\category\CreateController::class, 'index'])->name('admin.category.create');
//     Route::post('/category/create', [admin\category\CreateController::class, 'action']);

//     Route::put('/category/edit', [admin\category\EditController::class, 'action'])->name('admin.category.edit');
//     Route::delete('/category/{id}/delete', [admin\category\DeleteController::class, 'action'])->name('admin.category.delete');

//     Route::get('/category/list', [admin\category\ListController::class, 'index'])->name('admin.category.list');

//     Route::get('/maker/create', [admin\maker\CreateController::class, 'index'])->name('admin.maker.create');
//     Route::post('/maker/create', [admin\maker\CreateController::class, 'action']);

//     Route::put('/maker/edit', [admin\maker\EditController::class, 'action'])->name('admin.maker.edit');
//     Route::delete('/maker/{id}/delete', [admin\maker\DeleteController::class, 'action'])->name('admin.maker.delete');

//     Route::get('/maker/list', [admin\maker\ListController::class, 'index'])->name('admin.maker.list');

//     Route::get('/store/list/pending', [admin\store\ListController::class, 'index'])->name('admin.store.list.pending');
//     Route::post('/store/list/pending', [admin\store\ListController::class, 'action']);

// }); 
use App\Http\Controllers\GoogleController;

Route::get('/auth/google/redirect', [GoogleController::class, 'redirect'])->name('google.redirect');
Route::get('/auth/google/callback', [GoogleController::class, 'callback'])->name('google.callback');

use App\Http\Controllers\FacebookController;

Route::get('/auth/facebook/redirect', [FacebookController::class, 'redirect'])->name('facebook.redirect');
Route::get('/auth/facebook/callback', [FacebookController::class, 'callback'])->name('facebook.callback');

// use App\Http\Controllers\client\payment\IndexController;

// Route::post('/payment/create', [IndexController::class, 'createPayment'])->name('payment.create');
// Route::get('/payment/return', function () {
//     return 'Thanh toán thành công';
// })->name('payment.return');
// Route::get('/payment/cancel', function () {
//     return 'Đã hủy thanh toán';
// })->name('payment.cancel');

use App\Http\Controllers\admin\category\CategoryController;
use App\Http\Controllers\admin\category\TypeController;

Route::prefix('admin')->group(function () {
    Route::get('categories', [CategoryController::class, 'index'])->name('admin.categories.index');
    Route::get('types', [TypeController::class, 'index'])->name('admin.types.index');
});

use App\Http\Controllers\PaymentController;

Route::post('/payment/create', [PaymentController::class, 'create'])->name('payment.create');
Route::post('/payment/webhook', [PaymentController::class, 'webhook'])->name('payment.webhook'); // webhook từ PayOSrio
Route::get('/payment/success', function () {
    return view('payment.success');
})->name('payment.success');

Route::get('/payment/cancel', function () {
    return view('payment.cancel');
})->name('payment.cancel');

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

Route::post('/payment/sepay', function (Request $request) {
    $amount = $request->input('amount');

    $account = "106603181204";   // số TK
    $bank    = "ICB"; // VietinBank

    // Nếu user đã đăng nhập thì lấy email, chưa thì để guest
    $des = "SEVQR-" . (Auth::check() ? Auth::user()->email : 'guest');

    $qrUrl = "https://qr.sepay.vn/img?acc={$account}&bank={$bank}&amount={$amount}&des={$des}&template=compact";

    return view('client.payment.payment-qr', compact('qrUrl', 'amount', 'account', 'bank', 'des'));
})->name('payment.sepay');

use Illuminate\Support\Facades\Log;

Route::post('/webhook/sepay', function (Request $request) {
    Log::info('Webhook từ Sepay:', $request->all());

    return response()->json(['status' => 'ok']);
});

use App\Http\Controllers\admin\transactions\IndexController;

Route::prefix('admin')->middleware(['auth'])->group(function () {
    Route::get('/transaction', IndexController::class)->name('admin.transaction.index');
});
Route::prefix('admin')->middleware(['auth'])->group(function () {
    Route::get('/transactions/deposit', [\App\Http\Controllers\admin\transactions\IndexController::class, 'deposit'])
        ->name('admin.transaction.deposit');

    Route::get('/transactions/withdraw', [\App\Http\Controllers\admin\transactions\IndexController::class, 'withdraw'])
        ->name('admin.transaction.withdraw');
});

use App\Http\Controllers\admin\DashboardController;

Route::prefix('admin/dashboard')->group(function () {
    Route::get('/transactions', [DashboardController::class, 'transactionSummary']);
    Route::get('/transactions/pie', [DashboardController::class, 'transactionPie']); // <-- thêm cái này
    Route::get('/admin/top-products', [DashboardController::class, 'topProducts'])->name('admin.topProducts');
    Route::get('/admin/dashboard/product-type-stats', [DashboardController::class, 'productTypeStats'])->name('admin.productTypeStats');
    Route::get('/admin/user-growth', [App\Http\Controllers\admin\DashboardController::class, 'userGrowth'])
        ->name('admin.userGrowth');
    Route::get('/admin/recent-transactions', [DashboardController::class, 'recentTransactions'])
        ->name('admin.recent-transactions');
});
