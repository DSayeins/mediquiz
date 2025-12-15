<?php

    use App\Http\Controllers\Web\Admin\Choice\AdminChoiceController;
    use App\Http\Controllers\Web\Admin\Home\AdminHomeController;
    use App\Http\Controllers\Web\Admin\Questions\AdminQuestionController;
    use App\Http\Controllers\Web\Admin\Quiz\AdminQuizController;
    use App\Http\Controllers\Web\Auth\LoginController;
    use Illuminate\Support\Facades\Route;

    Route::prefix('')->name('auth.')->controller(LoginController::class)->middleware('guest')->group(function () {
        Route::get('', 'index')->name('login');
        Route::post('authenticate', 'authenticate')->name('authenticate');
    });

    Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
        Route::get('', AdminHomeController::class)->name('index');

        Route::prefix('quizzes')->name('quizzes.')->controller(AdminQuizController::class)->group(function () {
            Route::get('', 'index')->name('index');
            Route::get('create', 'create')->name('create');
            Route::post('store', 'store')->name('store');

            Route::prefix('{quiz}')->group(function () {
                Route::get('edit', 'edit')->name('edit');
                Route::put('update', 'update')->name('update');
                Route::delete('destroy', 'destroy')->name('destroy');
            });
        });

        Route::name('question.')->controller(AdminQuestionController::class)->group(function () {
            Route::prefix('quiz/{quiz}/question')->group(function (){
                Route::get('', 'index')->name('index');
                Route::get('create', 'create')->name('create');
                Route::post('store', 'store')->name('store');
            });

            Route::prefix('question/{question}')->group(function (){
                Route::get('edit', 'edit')->name('edit');
                Route::put('update', 'update')->name('update');
                Route::delete('delete', 'delete')->name('delete');
            });
        });

        Route::name('choice.')->controller(AdminChoiceController::class)->group(function () {
            Route::prefix('question/{question}/choice')->group(function (){
                Route::get('', 'index')->name('index');
                Route::get('create', 'create')->name('create');
                Route::post('store', 'store')->name('store');
            });

            Route::prefix('choice/{choice}')->group(function (){
                Route::get('edit', 'edit')->name('edit');
                Route::put('update', 'update')->name('update');
                Route::delete('delete', 'delete')->name('delete');
            });
        });
    });