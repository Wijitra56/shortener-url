<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\LinkUserContoller;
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

Route::get('/', function () {
    return redirect()->route('loginForm');
});

Route::get('/login', [AuthController::class, 'loginForm'])->middleware('guest')->name('loginForm');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::get('/register', [AuthController::class, 'registerForm'])->middleware('guest')->name('registerForm');
Route::post('/register', [AuthController::class, 'register'])->name('register.submit');
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');
Route::get('/shared-profile', function () {
    return view('page/profile/index');
});

Route::middleware('auth')->group(function () {
    Route::get('/links', [LinkUserContoller::class, 'index'])->name('links.index');
    Route::get('/links/create', [LinkUserContoller::class, 'create'])->name('links.create');
    Route::get('/links/{id}/detailuser', [LinkUserContoller::class, 'detailUser'])->name('links.detailUser');
    Route::post('/links/store', [LinkUserContoller::class, 'store'])->name('links.store');
    Route::get('/links/{id}/edit', [LinkUserContoller::class, 'edit'])->name('links.edit');
    Route::post('/links/{id}/update', [LinkUserContoller::class, 'update'])->name('links.update');
    Route::delete('/links/{id}/destroy', [LinkUserContoller::class, 'destroy'])->name('links.destroy');
});

Route::get('/{code}', [LinkUserContoller::class, 'redirectShortUrl'])
    ->where('code', '[A-Za-z0-9]+');
