<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\FinesController;
use App\Http\Controllers\API\BookController;
use App\Http\Controllers\API\BorrowingController;
use App\Http\Controllers\API\ControllerRegister;
use App\Http\Controllers\API\ControllerLogin;
use App\Http\Controllers\API\MemberController;
use App\Http\Controllers\API\AuthorController;
use App\Http\Controllers\API\CategoryController;
use App\Http\Controllers\API\PublisherController;
use App\Http\Controllers\API\ProfileController;
use App\Http\Controllers\API\ListToBorrowingController;
use App\Http\Controllers\API\UserController;
use App\Http\Controllers\API\BorrowedAndHistroyController;
use App\Http\Controllers\API\BorrowReportController;
use App\Http\Controllers\API\DashboardController;
use App\Http\Controllers\API\ReturnBooksController;

Route::middleware('auth:sanctum')->prefix('v1')->group(function () {

    Route::get('/profile', [ProfileController::class, 'profile']);
    Route::put('/profile', [ProfileController::class, 'updateProfile']);
    Route::put('/profile/password', [ProfileController::class, 'changePassword']);

});
Route::middleware('auth:sanctum')->prefix('v1/borrowings')->group(function () {
    Route::get('/borrowed', [BorrowedAndHistroyController::class, 'Borrowed']);
    Route::get('/history', [BorrowedAndHistroyController::class, 'history']);
});

Route::middleware('auth:sanctum')
    ->prefix('v1/users')
    ->group(function () {

        Route::post('{id}/unblock', [UserController::class, 'unblocked']);
        Route::post('{id}/block', [UserController::class, 'blocked']);
    });
Route::prefix('v1/fines')->group(function () {
    Route::get('/', [FinesController::class, 'index']);
    Route::get('/{id}', [FinesController::class, 'show']);
    Route::post('/pay/{id}', [FinesController::class, 'payFine']);
    Route::post('/', [FinesController::class, 'store']);
});

Route::prefix('v1/books')->group(function () {
    Route::post('/', [BookController::class, 'store']);
    Route::get('/', [BookController::class, 'index']);
    Route::get('/{id}', [BookController::class, 'show']);
    Route::put('/{id}', [BookController::class, 'update']);
    Route::delete('/{id}', [BookController::class, 'destroy']);
    Route::get('/filter-books', [BookController::class, 'listAllBooks']);
});
Route::prefix('v1/members')->group(function(){
    Route::post('/', [MemberController::class, 'store']);
    Route::get('/', [MemberController::class, 'index']);
    Route::get('/{id}', [MemberController::class, 'show']);
    Route::put('/{id}', [MemberController::class, 'update']);
    Route::delete('/{id}', [MemberController::class, 'destroy']);
});
Route::prefix('v1/authors')->group(function(){
    Route::post('/', [AuthorController::class, 'store']);
    Route::get('/', [AuthorController::class, 'index']);
    Route::get('/{id}', [AuthorController::class, 'show']);
    Route::put('/{id}', [AuthorController::class, 'update']);
    Route::delete('/{id}', [AuthorController::class, 'destroy']);
});
Route::prefix('v1/categories')->group(function(){
    Route::post('/', [CategoryController::class, 'store']);
    Route::get('/', [CategoryController::class, 'index']);
    Route::get('/{id}', [CategoryController::class, 'show']);
    Route::put('/{id}', [CategoryController::class, 'update']);
    Route::delete('/{id}', [CategoryController::class, 'destroy']);
});
Route::prefix('v1/borrowings')->group(function(){
    Route::post('/', [BorrowingController::class, 'store']);
    Route::get('/', [BorrowingController::class, 'index']);
    Route::get('/{id}', [BorrowingController::class, 'show']);
    Route::put('/{id}', [BorrowingController::class, 'update']);
    Route::delete('/{id}', [BorrowingController::class, 'destroy']);
});
Route::prefix('v1/publishers')->group(function(){
    Route::post('/', [PublisherController::class, 'insert']);
    Route::get('/', [PublisherController::class, 'index']);
    Route::get('/{id}', [PublisherController::class, 'show']);
    Route::put('/{id}', [PublisherController::class, 'update']);
    Route::delete('/{id}', [PublisherController::class, 'destroy']);
});
Route::prefix('v1/list-to-borrowings')->group(function(){
    Route::get('/', [ListToBorrowingController::class, 'index']);

});
Route::prefix('v1/dashboard')->group(function(){
    Route::get('/', [DashboardController::class, 'index']);
    Route::get('/last-six-months', [DashboardController::class, 'LastSixMonths']);
});

Route::prefix('v1')->group(function () {
    Route::post('/borrow-books', [BorrowingController::class, 'borrowBooks']);
    Route::get('/borrowings', [BorrowingController::class, 'index']);
});
Route::prefix('v1/report')->group(function () {
    Route::get('/', [BorrowReportController::class, 'report']);
});
Route::prefix('v1/return-books')->group(function () {
    Route::put('/{id}', [ReturnBooksController::class, 'returnBook']);
    Route::get('/', [ReturnBooksController::class, 'index']);
});
Route::get('v1/filter-books/{id}', [BookController::class, 'getBookById']);
Route::post('/auth/register', [ControllerRegister::class, 'register']);
Route::post('/auth/login', [ControllerLogin::class, 'login']);
Route::get('/users/{idOrName?}', [UserController::class, 'show']);


