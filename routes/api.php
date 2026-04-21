<?php

use App\Http\Controllers\Api\v1\CategoryController;
use App\Http\Controllers\Api\v1\ProductController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

//Route::get('/user', function (Request $request) {
//    return $request->user();
//})->middleware('auth:sanctum');


Route::group(['prefix' => 'v1'], function () {

    /********** ПРОДУКТЫ **********/
    Route::group(['prefix' => 'products'], function () {
        Route::get('/', [ProductController::class, 'index']);                   /* Список продуктов */
        Route::post('/', [ProductController::class, 'store']);                  /* Создать продукт */
        Route::delete('{product}', [ProductController::class, 'destroy']);      /* Удалить продукт */
        Route::patch('{product}', [ProductController::class, 'update']);        /* Изменить данные продукта */
    });

    /********** КАТЕГОРИИ **********/
    Route::group(['prefix' => 'categories'], function () {
        Route::get('/', [CategoryController::class, 'index']);                  /* Список категорий продуктов */
        Route::post('/', [CategoryController::class, 'store']);                 /* Создать категорию */
        Route::patch('{category}', [CategoryController::class, 'update']);    /* Изменить данные категории */
        Route::delete('{category}', [CategoryController::class, 'destroy']);    /* Удалить категорию */
    });

});

