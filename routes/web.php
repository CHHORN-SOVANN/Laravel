<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TeacherController;


Route::get('/', function () {
    return view('welcome');
});
Route::get('/category/list_category', function () {
    return view('category.listcategory');
});
Route::get('/category/add_category', function () {
    return view('category.addcategory');
});

Route::prefix('/')->group(function(){
    Route::get('/product/show', [TeacherController::class, 'show']);
    Route::get('/post', [TeacherController::class, 'post']);
    Route::get('/home/index', [TeacherController::class, 'index']);
});
