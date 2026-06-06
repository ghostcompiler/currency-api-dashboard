<?php

use App\Http\Controllers\ApiController;
use App\Http\Middleware\ApiMiddleware;

Route::get('/authorize', [ApiController::class, 'authorize']);

Route::controller(ApiController::class)->middleware(ApiMiddleware::class)->group(function () {
    Route::get('/', 'getCurrencies');
    Route::get('/all', 'allMerged');
    Route::get('/countries', 'countries');
    Route::get('/countries/{code}/states', 'states');
    Route::get('/states/{name}/cities', 'cities');
    Route::get('/{code}', 'getAllByDefaultCurrencyPassedInRequest');
    Route::post('/{from}/{to}', 'convertCurrency');
});
