<?php

use App\Http\Controllers\Web\Backend\Category\CategoryController;
use App\Http\Controllers\Web\Backend\Faq\FaqController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Web\Backend\DashboardController;
use App\Http\Controllers\Web\Backend\Currriculum\CurriculumController;
use App\Http\Controllers\Web\Backend\ClassManagement\ClassManagementController;
use App\Http\Controllers\Web\Backend\ConflictWithColleague\ConflictWithColleagueController;
use App\Http\Controllers\Web\Backend\GradeTeach\GradeTeachController;
use App\Http\Controllers\Web\Backend\ManageStress\ManageStressController;
use App\Http\Controllers\Web\Backend\WorkLifeBalance\WorkLifeBalanceController;
use App\Http\Controllers\Web\Backend\ParentCommunication\ParentCommunicationController;

Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');


Route::controller(CurriculumController::class)->prefix('curriculum/')->name('admin.curriculum.')->group(function () {
    Route::get('/', 'index')->name('index');
    Route::get('/create', 'create')->name('create');
    Route::post('/store', 'store')->name('store');
    Route::get('/{id}/edit', 'edit')->name('edit');
    Route::put('/{id}/update', 'update')->name('update');
    Route::delete('/{id}/destroy', 'destroy')->name('destroy');
    Route::get('/{id}/status', 'statusChange')->name('status');
});

Route::controller(ClassManagementController::class)->prefix('class_management/')->name('admin.class_management.')->group(function () {
    Route::get('/', 'index')->name('index');
    Route::get('/create', 'create')->name('create');
    Route::post('/store', 'store')->name('store');
    Route::get('/{id}/edit', 'edit')->name('edit');
    Route::put('/{id}/update', 'update')->name('update');
    Route::delete('/{id}/destroy', 'destroy')->name('destroy');
    Route::get('/{id}/status', 'statusChange')->name('status');
});
Route::controller(ParentCommunicationController::class)->prefix('parent_communication/')->name('admin.parent_communication.')->group(function () {
    Route::get('/', 'index')->name('index');
    Route::get('/create', 'create')->name('create');
    Route::post('/store', 'store')->name('store');
    Route::get('/{id}/edit', 'edit')->name('edit');
    Route::put('/{id}/update', 'update')->name('update');
    Route::delete('/{id}/destroy', 'destroy')->name('destroy');
    Route::get('/{id}/status', 'statusChange')->name('status');
});
Route::controller(WorkLifeBalanceController::class)->prefix('work_life_balance/')->name('admin.work_life_balance.')->group(function () {
    Route::get('/', 'index')->name('index');
    Route::get('/create', 'create')->name('create');
    Route::post('/store', 'store')->name('store');
    Route::get('/{id}/edit', 'edit')->name('edit');
    Route::put('/{id}/update', 'update')->name('update');
    Route::delete('/{id}/destroy', 'destroy')->name('destroy');
    Route::get('/{id}/status', 'statusChange')->name('status');
});
Route::controller(ManageStressController::class)->prefix('manage_stress/')->name('admin.manage_stress.')->group(function () {
    Route::get('/', 'index')->name('index');
    Route::get('/create', 'create')->name('create');
    Route::post('/store', 'store')->name('store');
    Route::get('/{id}/edit', 'edit')->name('edit');
    Route::put('/{id}/update', 'update')->name('update');
    Route::delete('/{id}/destroy', 'destroy')->name('destroy');
    Route::get('/{id}/status', 'statusChange')->name('status');
});
Route::controller(ConflictWithColleagueController::class)->prefix('conflict_with_coleague/')->name('admin.conflict_with_coleague.')->group(function () {
    Route::get('/', 'index')->name('index');
    Route::get('/create', 'create')->name('create');
    Route::post('/store', 'store')->name('store');
    Route::get('/{id}/edit', 'edit')->name('edit');
    Route::put('/{id}/update', 'update')->name('update');
    Route::delete('/{id}/destroy', 'destroy')->name('destroy');
    Route::get('/{id}/status', 'statusChange')->name('status');
});

Route::controller(GradeTeachController::class)->prefix('grade_teach/')->name('admin.grade_teach.')->group(function () {
    Route::get('/', 'index')->name('index');
    Route::get('/create', 'create')->name('create');
    Route::post('/store', 'store')->name('store');
    Route::get('/{id}/edit', 'edit')->name('edit');
    Route::put('/{id}/update', 'update')->name('update');
    Route::delete('/{id}/destroy', 'destroy')->name('destroy');
    Route::get('/{id}/status', 'statusChange')->name('status');
});
Route::controller(FaqController::class)->prefix('faq/')->name('admin.faq.')->group(function () {
    Route::get('/', 'index')->name('index');
    Route::get('/create', 'create')->name('create');
    Route::post('/store', 'store')->name('store');
    Route::get('/{id}/edit', 'edit')->name('edit');
    Route::put('/{id}/update', 'update')->name('update');
    Route::delete('/{id}/destroy', 'destroy')->name('destroy');
    Route::get('/{id}/status', 'statusChange')->name('status');
});

Route::controller(CategoryController::class)->prefix('category/')->name('admin.category.')->group(function () {
    Route::get('/', 'index')->name('index');
    Route::get('/create', 'create')->name('create');
    Route::post('/store', 'store')->name('store');
    Route::get('/{id}/edit', 'edit')->name('edit');
    Route::put('/{id}/update', 'update')->name('update');
    Route::delete('/{id}/destroy', 'destroy')->name('destroy');
    Route::get('/{id}/status', 'statusChange')->name('status');
});


