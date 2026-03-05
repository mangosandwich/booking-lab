<?php

use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\Configuration\AccessRoleController;
use App\Http\Controllers\Configuration\AccessUserController;
use App\Http\Controllers\Configuration\MenuController;
use App\Http\Controllers\Configuration\PermissionController;
use App\Http\Controllers\Configuration\RoleController;
use App\Http\Controllers\Configuration\UserController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FormConfigController;
use App\Http\Controllers\GenogramController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PatientController;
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
        Route::resource('users', UserController::class);
    });

    // Route::get('/patients/forms', [PatientController::class, 'createPatient'])->name('patients.createForm');
    // Route::post('/patients/forms/{formId}', [PatientController::class, 'storePatient'])->name('patients.storePatient');
    // Route::post('/patients/forms/sub-data/{formId}', [PatientController::class, 'storePatientSubData'])->name('patients.storePatientSubData');
    // Route::delete('/patients/forms/{formId}/sub-data/{id}', [PatientController::class, 'deletePatientSubData'])->name('patients.deletePatientSubData');
    // Route::get('/patients/{id}/documents', [PatientController::class, 'documents']);
    // Route::resource('patients', PatientController::class);
    
    // Route::get('/form-config/{formId}/item/{configId}', [FormConfigController::class, 'createFormConfigItem'])->name('form-config.createFormConfigItem');
    // Route::post('/form-config/{formId}/item/{configId}', [FormConfigController::class, 'storeFormConfigItem'])->name('form-config.storeFormConfigItem');
    // Route::delete('/form-config/forms/{formId}/sub-data/{id}', [FormConfigController::class, 'deleteConfigForm'])->name('form-config.deleteConfigForm');

    // Route::get('/form-config/create/config/{formId}', [FormConfigController::class, 'createFormConfig'])->name('form-config.createConfig');
    // Route::post('/form-config/create/config', [FormConfigController::class, 'storeFormConfig'])->name('form-config.storeConfig');

    // Route::get('/form-config/edit/{formId}/config/{configId}', [FormConfigController::class, 'editFormConfig'])->name('form-config.editFormConfig');
    // Route::post('/form-config/edit/config', [FormConfigController::class, 'updateFormConfig'])->name('form-config.updateFormConfig');

    // Route::get('/form-config/create/{id}', [FormConfigController::class, 'show'])->name('form-config.showConfig');
    // Route::get('/form-config/{module}/preview', [FormConfigController::class, 'previewForm'])->name('form-config.previewForm');
    // // Route::get('/form-config/{id}/documents', [FormConfigController::class, 'documents']);

    // Route::get('/form-config/{id}/form-definition', [FormConfigController::class, 'showFormDefinition'])->name('form-config.showFormDefinition');
    // Route::resource('form-config', FormConfigController::class);

    // Route::get('/genogram', [GenogramController::class, 'index'])->name('genogram.index');

// Route untuk halaman (Blade)
    Route::get('/attendances', [AttendanceController::class, 'pageIndex']);

    // Route untuk API CRUD
    Route::prefix('api')->group(function () {
        Route::get('/attendances', [AttendanceController::class, 'index']);
        Route::post('/attendances', [AttendanceController::class, 'store']);
        Route::get('/attendances/{id}', [AttendanceController::class, 'show']);
        Route::put('/attendances/{id}', [AttendanceController::class, 'update']);
        Route::delete('/attendances/{id}', [AttendanceController::class, 'destroy']);
    });
});

require __DIR__ . '/auth.php';
