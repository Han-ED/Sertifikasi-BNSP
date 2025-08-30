<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Public\BeritaController;
use App\Http\Controllers\Public\KegiatanController;
use App\Http\Controllers\Public\KontakController;
use Illuminate\Http\Request;
use Illuminate\Contracts\Http\Kernel;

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


Route::group(['prefix' => 'contact', 'as' => 'contact.'], function () {
    Route::get('page', [KontakController::class, 'view'])->name('page');
    Route::get('get', [KontakController::class, 'index'])->name('get');
    Route::post('store', [KontakController::class, 'store'])->name('store');
    Route::post('update{kegiatan}', [KontakController::class, 'update'])->name('update');
    Route::get('delete{kegiatan}', [KontakController::class, 'destroy'])->name('delete');
});

Route::group(['prefix' => 'auth', 'as' => 'auth.'], function () {
    Route::get('/login', [AuthController::class, 'login'])->name('login');
    Route::post('/signIn', [AuthController::class, 'signIn'])->name('signIn');
    Route::get('/logout', [AuthController::class, 'logout'])->name('logout');
});

Route::group(['prefix' => 'berita', 'as' => 'berita.'], function () {
    Route::get('page', [BeritaController::class, 'view'])->name('page');
    Route::get('create', [BeritaController::class, 'create'])->name('create');
    Route::get('get', [BeritaController::class, 'index'])->name('get');
    Route::post('store', [BeritaController::class, 'store'])->name('store');
    Route::post('update{berita}', [BeritaController::class, 'update'])->name('update');
    Route::delete('delete{berita}', [BeritaController::class, 'delete'])->name('delete');
});

Route::group(['prefix' => 'kegiatan', 'as' => 'kegiatan.'], function () {
    Route::get('page', [KegiatanController::class, 'view'])->name('page');
    Route::get('get', [KegiatanController::class, 'index'])->name('get');
    Route::post('store', [KegiatanController::class, 'store'])->name('store');
    Route::post('update{kegiatan}', [KegiatanController::class, 'update'])->name('update');
    Route::get('delete{kegiatan}', [KegiatanController::class, 'delete'])->name('delete');
});

Route::get('/', function () {
    return view('public.dashboard');
})->name('dashboard');

Route::get('/about', function () {
    return view('public.about');
})->name('about');

Route::get('/home', function () {
    return view('public.home');
})->name('home');

Route::get('/aktifitas', function () {
    return view('public.activities');
})->name('aktifitas');

Route::get('/contact', function () {
    return view('public.contact');
})->name('contact');

Route::get('/adminPage', function () {
    return view('admin.dashboard');
})->name('adminPage');
