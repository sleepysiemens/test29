<?php

use App\Http\Controllers\API\CarManufacturersController;
use App\Http\Controllers\API\CarModelsController;
use App\Http\Controllers\API\CarsController;
use Illuminate\Support\Facades\Route;

Route::group(['prefix' => '/v1'], function () {
    Route::group(['prefix' => '/car_manufacturers'], function () {
        Route::get('/get', [CarManufacturersController::class, 'get'])->name('api.v1.car_manufacturers.get');
    });

    Route::group(['prefix' => '/car_models'], function () {
        Route::get('/get', [CarModelsController::class, 'get'])->name('api.v1.car_models.get');
    });

    Route::group(['prefix' => '/cars', 'middleware' => 'verify_api_login'], function () {
        Route::get('/get', [CarsController::class, 'get'])->name('api.v1.cars.get');
        #CRUD
        Route::put('/create', [CarsController::class, 'create'])->name('api.v1.cars.create');
        Route::post('/delete', [CarsController::class, 'delete'])->middleware('can_access_car')->name('api.v1.cars.delete');
        Route::patch('/update', [CarsController::class, 'update'])->middleware('can_access_car')->name('api.v1.cars.update');
        Route::get('/view', [CarsController::class, 'view'])->middleware('can_access_car')->name('api.v1.cars.view');
    });
});

