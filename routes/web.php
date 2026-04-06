<?php

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LogController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\OsrmController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\TravelsController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PemesananController;
use App\Http\Controllers\PesananTiketController;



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

Route::get('/',[PublicController::class, 'index']);


Route::middleware('only_guest')->group(function () {
    Route::get('login', [AuthController::class, 'login'])->name('login');
    Route::post('login', [AuthController::class, 'authenticating']);
    Route::get('register', [AuthController::class, 'register']);
    Route::post('register', [AuthController::class, 'registerProcess']);
});

Route::middleware('auth')->group(function () {
    Route::get('logout',[AuthController::class, 'logout']);

    Route::middleware('only_client')->group(function () {
    Route::get('profile',[UserController::class, 'profile']);


    });
    Route::get('/pemesanan/create', [PesananTiketController::class, 'create'])->name('pemesanan.create');
Route::post('/pemesanan', [PesananTiketController::class, 'store'])->name('pemesanan.store');
Route::get('/get-harga/{travelId}', [PesananTiketController::class, 'getHarga']);



    Route::middleware('only_admin')->group(function () {
    Route::get('dashboard',[DashboardController::class, 'index']);
    Route::get('travels',[TravelsController::class, 'index']);
    Route::get('travel-tambahdata',[TravelsController::class, 'tambah']);
    Route::post('travel-tambahdata',[TravelsController::class, 'store']);
    Route::get('travel-edit/{slug}',[TravelsController::class, 'edit']);
    Route::post('travel-edit/{slug}',[TravelsController::class, 'update']);
    Route::get('travel-delete/{slug}',[TravelsController::class, 'delete']);
    Route::get('travel-destroy/{slug}',[TravelsController::class, 'destroy']);
    Route::get('travel-deleted',[TravelsController::class, 'deleted']);
    Route::get('travel-restore/{slug}',[TravelsController::class, 'restore']);


    Route::get('categories',[CategoryController::class, 'index']);
    Route::get('categories-tambahdata',[CategoryController::class, 'tambah']);
    Route::post('categories-tambahdata',[CategoryController::class, 'store']);
    Route::get('EDIT/{slug}',[CategoryController::class, 'edit']);
    Route::put('EDIT/{slug}',[CategoryController::class, 'update']);
    Route::get('delete/{slug}',[CategoryController::class, 'delete']);
    Route::get('categories-delete/{slug}', [CategoryController::class, 'destroy']);
    Route::get('categories-deleted', [CategoryController::class, 'deleted']);
    Route::get('restore/{slug}', [CategoryController::class, 'restore']);

    Route::get('user',[UserController::class, 'index']);
    Route::get('registered-users',[UserController::class, 'registeredUser']);
    Route::get('user-detail/{slug}',[UserController::class, 'show']);
    Route::post('user-approve/{slug}',[UserController::class, 'approve']);
    Route::get('user-delete/{slug}',[UserController::class, 'delete']);
    Route::get('user-destroy/{slug}',[UserController::class, 'destroy']);
    Route::get('user-deletes',[UserController::class, 'deletesr']);
    Route::get('user-restore/{slug}',[UserController::class, 'restore']);

    Route::get('travel-pemesanan',[PemesananController::class, 'index']);
    Route::post('travel-pemesanan',[PemesananController::class, 'store']);

    Route::get('log',[LogController::class, 'index']);

Route::get('/route', [OsrmController::class, 'getRoute']);



    });



});

