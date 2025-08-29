<?php

use App\Http\Controllers\Admin\EditorController;
use App\Http\Controllers\Admin\MenuController;
use Illuminate\Support\Facades\Route;

Route::prefix('admin')
    ->name('admin.')
    ->group(function () {
        // Route::middleware('guest')->group(function () {
        //     Route::get('login', [AuthenticatedSessionController::class, 'create'])
        //         ->name('login');
    
        //     Route::post('login', [AuthenticatedSessionController::class, 'store'])
        //         ->name('login');
        // });
    

        Route::middleware('auth')->group(function () {
            // Route::get('', function () {
            //     return view('admin.dashboard');
            // });
    
            Route::post('upload', [EditorController::class, 'upload'])
                ->name('ckeditor.upload');

            Route::resource('menu', MenuController::class);
            // Route::resource('post', AdminPostController::class);
            // Route::resource('post-type', AdminPostTypeController::class);
    
            // Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])
            //     ->name('logout');
        });


        Route::group(['middleware' => config('menu.middleware')], function () {
            $path = rtrim(config('menu.route_path'));

            // Routes for menus
            Route::post($path . '/menus/create', [MenuController::class, 'createMenu'])
                ->name('menus.create');
            Route::post($path . '/menus/update', [MenuController::class, 'updateMenu'])
                ->name('menus.update');
            Route::post($path . '/menus/delete', [MenuController::class, 'deleteMenu'])
                ->name('menus.delete');

            // Routes for menu items
            Route::post($path . '/menu-items/create', [MenuController::class, 'addMenuItem'])
                ->name('menus.items.create');
            Route::post($path . '/menu-items/update', [MenuController::class, 'updateMenuItem'])
                ->name('menus.items.update');
            Route::post($path . '/menu-items/delete', [MenuController::class, 'deleteMenuItem'])
                ->name('menus.items.delete');
        });

    });