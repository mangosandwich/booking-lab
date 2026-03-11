<?php

use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\Configuration\AccessRoleController;
use App\Http\Controllers\Configuration\AccessUserController;
use App\Http\Controllers\Configuration\MenuController;
use App\Http\Controllers\Configuration\PermissionController;
use App\Http\Controllers\Configuration\RoleController;
use App\Http\Controllers\Configuration\UserController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Referencies\LaboratoryController;
use App\Http\Controllers\Referencies\StudentController;
use App\Http\Controllers\Settings\ScheduleController;
use App\Http\Controllers\Settings\StudentBookingController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DashboardController::class, 'index'])->middleware(['auth', 'verified']);

Route::get('/dashboard', [DashboardController::class, 'index'])->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::group(['prefix' => 'configuration', 'as' => 'configuration.'], function () {
        Route::put('menu/sort', [MenuController::class, 'sort'])->name('menu.sort');
        Route::resource('menu', MenuController::class);
        Route::resource('roles', RoleController::class);
        Route::resource('permissions', PermissionController::class);
        Route::get('access-role/{role}/role', [AccessRoleController::class, 'getPermissionsByRole']);
        Route::resource('access-role', AccessRoleController::class)->except(['create', 'store', 'delete'])->parameters(['access-role' => 'role']);
        Route::get('access-user/{user}/user', [AccessUserController::class, 'getPermissionsByUser']);
        Route::resource('access-user', AccessUserController::class)->except(['create', 'store', 'delete'])->parameters(['access-user' => 'user']);
        Route::patch('/users/{user}/approve', [UserController::class, 'approve'])->name('users.approve');
        Route::resource('users', UserController::class);
    });

    Route::group(['prefix' => 'referencies', 'as' => 'referencies.'], function () {
        Route::get('/students/get-by-year/{year}', [StudentController::class, 'getStudentsByYear'])->name('student.getByYear');
        Route::get('students/sync', [StudentController::class, 'sync'])->name('students.sync');
        Route::post('students/sync', [StudentController::class, 'storeSync'])->name('students.storeSync');
        Route::resource('students', StudentController::class);
        Route::resource('laboratories', LaboratoryController::class);
    });

    Route::group(['prefix' => 'settings', 'as' => 'settings.'], function () {
        Route::resource('schedules', ScheduleController::class);
    });

    Route::prefix('booking-labs')->name('booking-labs.')->group(function () {
        Route::resource('student', BookingController::class)
            ->names('booking-student');
        Route::resource('manage-bookings', BookingController::class)
            ->names('manage-bookings');
    });
});

require __DIR__ . '/auth.php';
