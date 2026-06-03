<?php

use App\Http\Controllers\ProjectsController;
use App\Http\Controllers\TasksController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn() => view('welcome'))->name('home');

 Route::prefix('projects')->group(function () {
    Route::controller(ProjectsController::class)->group(function () {
        Route::match(['get'], '/index', 'index')->name('projects.index');
        Route::match(['get'], '/create', 'create')->name('projects.create');
        Route::match(['post'], '/store', 'store')->name('projects.store');
        Route::match(['get'], '/edit/{project}', 'edit')->name('projects.edit');
        Route::match(['put', 'patch', 'post'], '/update/{project}', 'update')->name('projects.update');
        Route::match(['delete', 'post'], '/delete/{project}', 'delete')->name('projects.delete');
    });
});

Route::prefix('tasks')->group(function () {
    Route::controller(TasksController::class)->group(function () {
        Route::match(['get'], 'index', 'index')->name('tasks.index');
        Route::match(['get'], '/create', 'create')->name('tasks.create');
        Route::match(['post'], '/store', 'store')->name('tasks.store');
        Route::match(['get'], '/edit/{task}', 'edit')->name('tasks.edit');
        Route::match(['post'], '/reorder-priority', 'reorder')->name('tasks.reorder');
        Route::match(['put', 'patch', 'post'], '/update/{task}', 'update')->name('tasks.update');
        Route::match(['delete', 'post'], '/delete/{task}', 'delete')->name('tasks.delete');
    });
});
