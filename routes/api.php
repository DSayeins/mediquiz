<?php

    use App\Http\Controllers\Api\Quiz\ApiQuizController;
    use Illuminate\Http\Request;
    use Illuminate\Support\Facades\Route;

    Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::prefix('quiz')->controller(ApiQuizController::class)->group(function () {
    Route::get('', 'index');
    Route::get('all', 'all');
});