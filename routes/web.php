<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\UserAuthController;
use App\Http\Controllers\Auth\AdminAuthController;

use App\Http\Controllers\HomeController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\Admin\AdminController;


/*
|--------------------------------------------------------------------------
| 一般ユーザー 認証系ルート
|--------------------------------------------------------------------------
*/
Route::get('/login', [UserAuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [UserAuthController::class, 'login']);
Route::post('/logout', [UserAuthController::class, 'logout'])->name('logout');

// 登録フォーム表示
Route::get('/register', [UserAuthController::class, 'showRegisterForm'])->name('register');

// 登録内容確認画面（POSTでフォーム内容送信）
Route::post('/registrationconfirm', [UserAuthController::class, 'confirm'])->name('registration.confirm');

// 本登録処理（確認画面のフォームからPOST）
Route::post('/register', [UserAuthController::class, 'register'])->name('register.post');

// 完了画面（直接アクセス防止したいならコントローラー経由にする）
Route::view('/registrationcomplete', 'registrationcomplete')->name('registration.complete');


/*
|--------------------------------------------------------------------------
| 一般ユーザー用ルート
|--------------------------------------------------------------------------
*/
// 誰でも見れる（未ログインでもOK）
// Route::get('/', [HomeController::class, 'index'])->name('home');
// Route::get('/items', [ItemController::class, 'index'])->name('items.index');
// Route::get('/items/{id}', [ItemController::class, 'show'])->name('items.show');

// トップページ
Route::get('/', [ItemController::class, 'index'])->name('index');

// 商品一覧ページ（ジャンル検索対応） 
Route::get('/itemlist', [ItemController::class, 'list'])->name('item.list');

// 商品詳細ページ 
Route::get('/item/{id}', [ItemController::class, 'show'])->name('item.show');

// ログイン必須
Route::middleware(['auth'])->group(function () {
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart', [CartController::class, 'store'])->name('cart.store');
    Route::delete('/cart/{id}', [CartController::class, 'destroy'])->name('cart.destroy');

    Route::post('/payment/checkout', [OrderController::class, 'checkout'])->name('payment.checkout');

    Route::get('/payment-complete', [OrderController::class, 'complete'])->name('order.complete');

   
});

/*
|--------------------------------------------------------------------------
| 管理者 認証系ルート
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->group(function () {
    // 未ログインでもアクセスできる
    Route::get('/login', [AdminAuthController::class, 'showLoginForm'])->name('admin.login');
    Route::post('/login', [AdminAuthController::class, 'login']);
    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');
});

/*
|--------------------------------------------------------------------------
| 管理者用ルート（ログイン必須）
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->middleware(['auth:admin'])->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('admin.index');

    // 商品管理
    Route::get('/items/create', [AdminController::class, 'createItem'])->name('admin.items.create');
    Route::post('/items', [AdminController::class, 'storeItem'])->name('admin.items.store');
    Route::get('/items/{item}/edit', [AdminController::class, 'editItem'])->name('admin.items.edit');
    Route::put('/items/{item}', [AdminController::class, 'updateItem'])->name('admin.items.update');
    Route::delete('/items/{item}', [AdminController::class, 'destroyItem'])->name('admin.items.destroy');

    // ユーザー管理
    Route::get('/users/create', [AdminController::class, 'createUser'])->name('admin.users.create'); // フォーム表示
    Route::post('/users', [AdminController::class, 'storeUser'])->name('admin.users.store'); // 新規追加処理
    Route::get('/users/{type}/{id}/edit', [AdminController::class, 'editUser'])->name('admin.users.edit');

    Route::put('/users/{id}', [AdminController::class, 'updateUser'])->name('admin.users.update'); // 更新処理

    // 売上管理（タブ用）
    Route::get('/sales', [AdminController::class, 'sales'])->name('admin.sales.index');
});
