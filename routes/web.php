<?php

use App\Http\Controllers\Contain_controller;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Register_controller;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/
Route::get('/registerform', [Register_controller::class, 'registerform'])->name('registerform');
Route::post('/insertregister', [Register_controller::class, 'add'])->name('insertregister');
Route::get('/listing', [Register_controller::class, 'list'])->name('listing');
Route::get('/editing/{id}', [Register_controller::class, 'edit'])->name('editing');
Route::post('/updating', [Register_controller::class, 'update'])->name('updating');
Route::get('/deleting/{id}', [Register_controller::class, 'deleteww'])->name('deleting');






Route::get('/', [Contain_controller::class, 'index']);
Route::post('/insertcontain', [Contain_controller::class, 'add'])->name('insertcontain');
