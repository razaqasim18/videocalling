<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\MessageController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Admin\PackageController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\ImageController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\FriendController;
use App\Http\Controllers\PurchaseController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Events\CallEnded;
use App\Events\IncomingCall;
use App\Models\User;
use Illuminate\Support\Facades\Log;

use Illuminate\Support\Facades\Broadcast;

Route::get('/', function () {
    return to_route('login');
});



Route::get("/check", function () {
    broadcast(new IncomingCall(
        2,
        3,
        "aklsdmklasmdklmas"
    ))->toOthers();
});

Auth::routes();


Route::middleware(['auth:web'])->group(function () {
    // Language switch
    Route::get('index/{locale}', [HomeController::class, 'lang'])->name('language.switch');
    Route::get('/home', [HomeController::class, 'index'])->name('dashboard');


    Route::prefix("package")->as("package.")->group(function () {
        Route::get('/', [PurchaseController::class, 'index'])->name('index');
        Route::get('/purchase/{id}', [PurchaseController::class, 'purchase'])->name('purchase');
    });

    Route::prefix('friends')->as('friends.')->group(function () {
        Route::get('/', [FriendController::class, 'index'])->name('index');
        // Start a new call (generates a new channel)
        Route::get('/call/{id}', [FriendController::class, 'call'])->name('call.start');
        // Join an existing call
        Route::get('/calling/{id}/{channelname}', [FriendController::class, 'videoCall'])
            ->name('call.join');


        Route::get('/callend/{callerid}/{declinerid}', function ($callerid, $declinerid) {
            $tonotify = \App\Models\User::findOrFail($callerid);
            $decliner = \App\Models\User::findOrFail($declinerid);

            broadcast(new CallEnded($tonotify, $decliner))->toOthers();

            return response()->json(['status' => 'ok']);
        })->name('friends.call.notjoined');
    });




    Route::prefix('profile')->as('profile.')->group(function () {
        Route::get('/', [ProfileController::class, 'index'])->name('index');
        Route::post('update', [ProfileController::class, 'update'])->name('update');
    });

    // Admin
    Route::middleware(['auth', 'admin'])->prefix('admin')->as('admin.')->group(function () {

        // Dashboard/Home
        Route::get('/home', [AdminController::class, 'index'])->name('dashboard');

        // Users routes
        Route::prefix('user')->as('user.')->group(function () {
            Route::get('/', [UserController::class, 'index'])->name('index');
            Route::get('/{id}', [UserController::class, 'edit'])->name('edit');
            Route::post('/update/{id}', [UserController::class, 'update'])->name('update');
            Route::post('/block', [UserController::class, 'block'])->name('block');
            Route::post('/unblock', [UserController::class, 'unblock'])->name('unblock');
        });

        // Messages routes
        Route::prefix('messages')->as('messages.')->group(function () {
            Route::get('/', [MessageController::class, 'index'])->name('index');
            Route::get('/detail/{id}', [MessageController::class, 'detail'])->name('detail');
        });

        //User Images routes
        Route::prefix('images')->as('images.')->group(function () {
            Route::get('/', [ImageController::class, 'index'])->name('index');
            Route::post('/remove', [ImageController::class, 'remove'])->name('remove');
        });

        //Report User  routes
        Route::prefix('report')->as('report.')->group(function () {
            Route::get('/', [ReportController::class, 'index'])->name('index');
            Route::delete('/delete/{id}', [ReportController::class, 'delete'])->name('delete');
            Route::post('/block', [ReportController::class, 'block'])->name('block');
        });

        // Package routes
        Route::prefix('package')->as('package.')->group(function () {
            Route::get('/', [PackageController::class, 'index'])->name('index');
            Route::get('/add', [PackageController::class, 'add'])->name('add');
            Route::post('/insert', [PackageController::class, 'insert'])->name('insert');
            Route::get('edit/{id}', [PackageController::class, 'edit'])->name('edit');
            Route::post('/update/{id}', [PackageController::class, 'update'])->name('update');
            Route::delete('/delete/{id}', [PackageController::class, 'delete'])->name('delete');
        });
    });
});

// Broadcast::routes(['middleware' => ['auth:web']]);
