<?php

use Illuminate\Support\Facades\Route;

//register
use App\Http\Controllers\RegisterControlle;
use App\Http\Controllers\loginController;
use App\Http\Controllers\UserController;
//use App\Http\Controllers\VideoController;


use App\Http\Controllers\VideoController;
//capchat
use App\Http\Controllers\CaptchatController;
use App\Http\Controllers\CaptchaController;



Route::get('/', function () {
    return view('index');
});




//register
Route::get('/register', [RegisterControlle::class, 'showRegister'])->name('register');
Route::post('/register_post', [RegisterControlle::class, 'registed'])->name('registed');

//login
Route::get('/login', [RegisterControlle::class, 'showLogin'])->name('login');
Route::post('/login', [RegisterControlle::class, 'login'])->name('login.post');

//forget
Route::get('/forget', [RegisterControlle::class, 'forget'])->name('forget');
Route::post('/forgeted', [RegisterControlle::class, 'forgeted'])->name('forget.post');
Route::get('reset/{token}', [RegisterControlle::class, 'res_tok']);
Route::post('reset_post/{token}', [RegisterControlle::class, 'reset_post']);
// 1234567



// videos
    Route::get('/videos', [VideoController::class, 'VideoIndex'])->name('videos.index');
    Route::post('/videos/{video}', [VideoController::class, 'show'])->name('videos.show');
    



//dashboard
Route::middleware(['auth'])->group(function () {
    Route::get('user/dashboard', [UserController::class, 'dashboard'])->name('dashboard.post');
    
    Route::get('/upload', [VideoController::class, 'create'])->name('upload');
    Route::post('/upload_po', [VideoController::class, 'store'])->name('create.post');
    
    
    //profile
    Route::get('/index', [UserController::class, 'index']);
    
    Route::get('/profile', [UserController::class, 'profile'
    ])->name('profile');
    
    
   // Route::get('/dashboard', [loginController::class, 'dashboard']);
    
    
    Route::post('/logout', [RegisterControlle::class, 'logout'])->name('logout');
    
});




Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    Route::get('admin/dashboard', [UserController::class, 'ind'])->name('admin.dashboard');
    Route::get('users', [UserController::class, 'usersd'])->name('users');
    Route::get('videos', [UserController::class, 'video_s'])->name('video_s');




});


























/**

Route::get('/register', [RegisterControlle::class, 'register']);
Route::post('/registered', [RegisterControlle::class, 'registed'])->name('registered');



Route::get('/login', [RegisterControlle::class, 'login']);
Route::post('/postlogin', [RegisterControlle::class, 'logined'])->name('logined');
// ->middleware('throttle:5,1');
// هذا يمنع أكثر من 5 محاولات خلال دقيقة واحدة
// أمن

Route::get('/forget', [RegisterControlle::class, 'forget']);
Route::post('/forget_post', [RegisterControlle::class, 'forgeted'])->name('forgeted');


**/
/**Route::group(['middleware' => 'auth'], function () {
    Route::get('/dashboard', 'RegisterControlle');
    Route::post('/post_layout', 'RegisterControlle');
});
**/

/**

Route::get('/dashboard', [RegisterControlle::class, 'dashboard'])->middleware('auth')->name('dashboard');

Route::post('/logout', [RegisterControlle::class, 'logout'])->name('logout');

**/






Route::get('/form', [CaptchatController::class, 'showForm'])->name('form.show');
Route::post('/form', [CaptchatController::class, 'submitForm'])->name('form.submit');






Route::get('/captcha', [CaptchaController::class, 'showCaptcha']);
Route::post('/captcha', [CaptchaController::class, 'verifyCaptcha']);
