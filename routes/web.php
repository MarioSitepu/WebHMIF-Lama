<?php

use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AdminSpaces\AlumniController;
use App\Http\Controllers\AdminSpaces\Career1Controller;
use App\Http\Controllers\AdminSpaces\Career2Controller;
use App\Http\Controllers\AdminSpaces\ScholarshipController;
use App\Http\Controllers\AdminSpaces\SettingController;
use App\Http\Controllers\AdminSpaces\ArticleController;
use App\Http\Controllers\AdminSpaces\AccountController;
use App\Http\Controllers\AdminSpaces\JumbotronController;
use App\Http\Controllers\AdminSpaces\AboutController;
use App\Http\Controllers\AdminSpaces\ClubController;
use App\Http\Controllers\AdminSpaces\MinistryController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\CustomLoginController;
use App\Http\Controllers\CustomRegisterController;
use App\Http\Controllers\UserSpaces\AboutGeneralController;
use App\Http\Controllers\UserSpaces\AlumniGeneralController;
use App\Http\Controllers\UserSpaces\BerandaGeneralController;
use App\Http\Controllers\UserSpaces\CareerGeneralController;
use App\Http\Controllers\UserSpaces\MinistryGeneralController;
use App\Http\Controllers\UserSpaces\ScholarshipGeneralController;
use App\Http\Controllers\UserSpaces\ArticleGeneralController;
use App\Http\Controllers\UserSpaces\InternGeneralController;

date_default_timezone_set('Asia/Jakarta');

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', [BerandaGeneralController::class, 'index'])->name('beranda');

// Auth::routes();

Route::get('/career/{key?}', [CareerGeneralController::class, 'index'])->name('career');
Route::get('/career/detail/{id}', [CareerGeneralController::class, 'detail'])->name('detail_career');

Route::get('/beasiswa/{key?}', [ScholarshipGeneralController::class, 'index'])->name('scholarship');
Route::get('/beasiswa/detail/{id}', [ScholarshipGeneralController::class, 'detail'])->name('detail_scholarship');

Route::get('/magang-hmif', [InternGeneralController::class, 'index'])->name('magang-hmif');

Route::get('/teleportasi', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/teleportasi', [LoginController::class, 'login'])->name('login');


// Route::get('/alumni', [AlumniGeneralController::class, 'index'])->name('alumni');
// Route::get('/alumni/{id}', [AlumniGeneralController::class, 'detail'])->name('detail_alumni');

Route::get('/article', [ArticleGeneralController::class, 'index'])->name('article');
Route::get('/article/{id}', [ArticleGeneralController::class, 'detail'])->name('detail_article');

Route::get('/tentang', [AboutGeneralController::class, 'index'])->name('tentang');
Route::get('/kabinet', [MinistryGeneralController::class, 'index'])->name('kabinet');

// Route::get('/tambahAlien', [CustomRegisterController::class, 'RegistrationForm']);
// Route::get('/teleportasi', [CustomLoginController::class, 'LoginForm']);

Route::group(['middleware' => 'auth'], function(){
    Route::group(['middleware' => 'is_super'], function(){
        Route::resource('adminAbout', AboutController::class);
        Route::resource('adminJumbotron', JumbotronController::class);
        Route::resource('adminKabinet', MinistryController::class);
        Route::resource('adminSetting', SettingController::class);
        Route::get('/tambahAlien', [RegisterController::class, 'showRegistrationForm'])->name('register');
        Route::post('/tambahAlien', [RegisterController::class, 'register'])->name('register');
    });
    Route::get('/AdminDashboard', [AdminController::class, 'index'])->name('dashboard');
    Route::resource('adminArticle', ArticleController::class);
    Route::resource('adminCareer1', Career1Controller::class);
    Route::resource('adminCareer2', Career2Controller::class);
    Route::resource('adminClub', ClubController::class);
    Route::resource('adminManage', AccountController::class);
    Route::resource('adminScholarship', ScholarshipController::class);
    Route::post('/unteleport', [LoginController::class, 'logout'])->name('logout');
    Route::get('/unteleport', [LoginController::class, 'logout'])->name('logout');
});
