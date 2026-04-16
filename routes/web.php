<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\LendingController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});

Auth::routes();

Route::get('dashboard', [DashboardController::class, 'index'])
    ->middleware('auth')
    ->name('dashboard');

Route::middleware(['auth'])->group(function () {

    Route::get('/items/export', [ItemController::class, 'export'])
        ->name('items.export')
        ->middleware('role:admin');

    Route::get('/items/{id}/lendings', [ItemController::class, 'lendingDetail'])
        ->name('items.lendings')
        ->middleware('role:admin');

    Route::post('/lendings/{id}/return', [ItemController::class, 'returnItem'])
        ->name('lendings.return')
        ->middleware('role:admin');

    Route::delete('/lendings/{id}', [ItemController::class, 'destroyLending'])
        ->name('lendings.destroy')
        ->middleware('role:admin');

    Route::resource('categories', CategoryController::class)
        ->middleware('role:admin');

    Route::resource('items', ItemController::class)
        ->middleware('role:admin,staff');

    Route::get('/users/export', [UserController::class, 'export'])->name('users.export')->middleware('role:admin');

    Route::resource('users', UserController::class)->middleware('role:admin');

    Route::get('/staff/export', [StaffController::class, 'export'])->name('staff.export')->middleware('role:admin');

    Route::get('/staff/edit', [StaffController::class, 'editProfile'])
        ->name('staff.edit.profile')
        ->middleware('role:staff');

    Route::put('/staff/update', [StaffController::class, 'updateProfile'])
        ->name('staff.update.profile')
        ->middleware('role:staff');

    Route::resource('staff', StaffController::class)->middleware('role:admin');

    Route::get('/staff/{id}/reset', [StaffController::class, 'showResetForm'])->name('staff.reset.form');
    Route::post('/staff/{id}/reset', [StaffController::class, 'resetPasswordManual'])->name('staff.reset.manual');

    Route::get('/lendings/export', [LendingController::class, 'export'])->name('lendings.export')->middleware('role:staff');

    Route::resource('lendings', LendingController::class)->middleware('role:staff');

    Route::post('/lending-detail/{id}/return', [LendingController::class, 'returnItem'])
        ->name('lending.detail.return');

    Route::delete('/lending-detail/{id}', [LendingController::class, 'destroyDetail'])
        ->name('lending.detail.destroy');

});


