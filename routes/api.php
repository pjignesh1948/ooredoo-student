<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Laravel 11 route file for this project.
|
*/

Route::get('/test', function () {
    return response()->json([
        'status' => true,
        'message' => 'Laravel 11 API working',
    ]);
});

Route::middleware('auth:api')->get('/user', function (Request $request) {
    return $request->user();
});

// Route::namespace('App\Http\Controllers')->group(function () {
//     Route::get('remove_audio', 'Api\AudioController@index');
// });

