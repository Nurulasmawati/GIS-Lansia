<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LansiaController;

/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/

// LOGIN
Route::get('/login', [AuthController::class, 'showLogin']);
Route::post('/login', [AuthController::class, 'login']);
Route::get('/logout', [AuthController::class, 'logout']);
Route::resource('lansia', LansiaController::class);
// ROOT
Route::get('/', function () {
    return redirect('/login');
});


/*
|--------------------------------------------------------------------------
| DASHBOARD (AMAN LOGIN)
|--------------------------------------------------------------------------
*/
Route::get('/dashboard', function () {
    if (!session('login')) {
        return redirect('/login');
    }

    return app(DashboardController::class)->index();
});


/*
|--------------------------------------------------------------------------
| LANSIA (CRUD + SEARCH + AMAN LOGIN)
|--------------------------------------------------------------------------
*/

Route::get('/lansia', function () {
    if (!session('login')) return redirect('/login');

    return app(LansiaController::class)->index(request());
});

Route::get('/lansia/create', function () {
    if (!session('login')) return redirect('/login');

    return app(LansiaController::class)->create();
});

Route::post('/lansia', function () {
    if (!session('login')) return redirect('/login');

    return app(LansiaController::class)->store(request());
});

Route::get('/lansia/{id}/edit', function ($id) {
    if (!session('login')) return redirect('/login');

    return app(LansiaController::class)->edit($id);
});

Route::put('/lansia/{id}', function ($id) {
    if (!session('login')) return redirect('/login');

    return app(LansiaController::class)->update(request(), $id);
});

Route::delete('/lansia/{id}', function ($id) {
    if (!session('login')) return redirect('/login');

    return app(LansiaController::class)->destroy($id);
});