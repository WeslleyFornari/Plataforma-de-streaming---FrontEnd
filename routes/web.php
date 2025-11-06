<?php

use App\Http\Controllers\FormularioController;
use App\Http\Controllers\AccountController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PodcastController;
use App\Http\Controllers\ProgramController;
use App\Http\Controllers\VideoProgressController;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/
use Laravel\Socialite\Facades\Socialite;

Auth::routes();

Route::get('/home', function () {
    return redirect()->route('home');
});

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('login/google', [App\Http\Controllers\Auth\LoginController::class, 'redirectToGoogle'])->name('login.google');
Route::get('login/google/callback', [App\Http\Controllers\Auth\LoginController::class, 'handleGoogleCallback']);

Route::name('account.')->prefix('account')->middleware(['auth'])->controller(AccountController::class)->group(function () {
    Route::get('/profile', 'profile')->name('profile');
    Route::get('/my_purchases', 'my_purchases')->name('my_purchases');
    Route::get('/alter_password', 'alter_password')->name('alter_password');
    Route::get('/history', 'history')->name('history');
    Route::put('/update', 'update')->name('update');
    Route::post('/updatePassword', 'updatePassword')->name('updatePassword');
    Route::post('/delete', 'delete')->name('delete');
});

Route::name('payment.')->middleware(['auth'])->prefix('payment')->controller(PaymentController::class)->group(function () {
    Route::get('data/{token?}', 'data')->name('data');
    Route::get('store/{id}/{type?}', 'store')->name('store');
    Route::match(['get', 'post'],'storeData/{id?}', 'storeData')->name('storeData');
    Route::post('/storeLogin', 'storeLogin')->name('storeLogin');
    Route::post('/SearchCoupon', 'SearchCoupon')->name('SearchCoupon');
    Route::get('cart/{token?}', 'cart')->name('cart');
    Route::get('resume/{token?}', 'resume')->name('resume');
    Route::get('finish/{id?}', 'finish')->name('finish');
    Route::get('UserTransaction/{id?}', 'UserTransaction')->name('UserTransaction');


    Route::get('/storeLogintransaction/{id?}', 'storeLogintransaction')->name('storeLogintransaction');
});

    Route::name('episode.')
        ->prefix('episode')
        ->middleware(['auth'])
        ->controller(ProgramController::class)
        ->group(function () {
            Route::get('/{slug}', 'index')->name('index');
            Route::get('/details/{slug}', 'getProgramDetails')->name('getProgramDetails');
            Route::get('/details/{slug}/video', 'getProgramVideo')->name('getProgramVideo');
    });
    Route::name('podcast.')
        ->prefix('podcast')
        ->controller(PodcastController::class)
        ->group(function () {
            Route::get('/{slug}', 'index')->name('index');
    });

    Route::name('progress.')
    ->prefix('progress')
    ->middleware(['auth'])
    ->controller(VideoProgressController::class)
    ->group(function () {
        Route::post('/save', 'saveProgress')->name('saveProgress');
        Route::get('/{episodeId}', 'getProgress')->name('getProgress');
        Route::post('/reset/{episodeId}', 'resetProgress')->name('resetProgress');
    });

Route::get('/pages/index', function () {
    return view('pages.index');
})->name('pages.index');


Route::get('/inicio', function () {
    return view('site.index');
})->name('site.index');


// ========== AUTH ROUTES ========== (PUBLIC)

Route::get('pages/auth/signin', function () {
    return view('pages.Auth.SignIn.SignIn');
});

Route::get('pages/auth/signup', function () {
    return view('pages.Auth.SingUp.SignUp');
});

Route::get('pages/auth/forgot_password', function () {
    return view('pages.Auth.Forgot.Forgot');
});

Route::get('pages/auth/reset_password', function () {
    return view('pages.Auth.Reset.Reset');
});



// ========== MY ACCOUNT ROUTES ========== (PROTECTED)

Route::get('pages/my_account/alter_password', function () {
    return view('pages.MyAccount.AlterPassword.AlterPassword');
});

Route::get('pages/my_account/history', function () {
    return view('pages.MyAccount.History.History');
});

Route::get('pages/my_account/my_purchases', function () {
    return view('pages.MyAccount.MyPurchases.MyPurchases');
});

Route::get('pages/my_account/profile', function () {
    return view('pages.MyAccount.Profile.Profile');
});


// ========== PROGRAM DETAILS ROUTES ========== (PUBLIC)

Route::get('pages/program_details', function () {
    return view('pages.ProgramDetails.ProgramDetails');
});

// ========== PROGRAM DETAILS ROUTES ========== (PROTECTED)

Route::get('pages/program_details_bought', function () {
    return view('pages.ProgramDetails.ProgramDetailsBought');
});


// ========== ? ROUTES ==========

// Route::get('/{folder}/{file}', function (Request $request, $folder, $file) {

//     return view($folder.'.'.$file);
// });


Route::name('formulario.')->prefix('formulario')->controller(FormularioController::class)->group(function () {

    Route::post('/feedback', 'feedback_store')->name('feedback_store');
    Route::post('/contact', 'contact_store')->name('contact_store');
}
);
