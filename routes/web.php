<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MetricaController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Auth;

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



Route::middleware(['auth'])->group(function () {

    Route::get('/profile', [ProfileController::class, 'index'])->name('profile');

    Route::post('/profile/update', [ProfileController::class, 'updateProfile'])
        ->name('profile.update');

    Route::post('/profile/password', [ProfileController::class, 'updatePassword'])
        ->name('profile.password');

    Route::delete('/profile/avatar', [ProfileController::class, 'removeAvatar'])
        ->name('profile.avatar.remove');
        Route::post('/profile/platform', [ProfileController::class,'updatePlatform'])
    ->name('profile.platform');
});


Route::prefix('admin')
    ->middleware(['auth'])
    ->group(function () {

        Route::resource(
            'users',
            \App\Http\Controllers\Admin\UserController::class
        )->names('admin.users');

        Route::resource(
            'roles',
            \App\Http\Controllers\Admin\RoleController::class
        )->names('admin.roles');

        Route::resource(
            'permission-groups',
            \App\Http\Controllers\Admin\PermissionGroupController::class
        )->names('admin.permission-groups');

        Route::resource(
            'permissions',
            \App\Http\Controllers\Admin\PermissionController::class
        )->names('admin.permissions');
    });

Route::get('/', function () {

    if (auth()->check()) {
        return redirect('/index'); // or route('index')
    }

    return redirect('/login');
});


Auth::routes();
Route::group(['middleware' => 'auth'], function () {
    Route::get('/index', [MetricaController::class, 'index'])->name('index');
});
