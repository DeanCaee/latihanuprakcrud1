<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\MemberController;
use use App\Http\Controllers\SupplierController;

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

Route::get('/', function () {
    return view('welcome');
});

Route::get ('/books', [BookController::class, 'index'])->name('books.index');
Route::get ('/books/create', [BookController::class, 'create'])->name('books.create');
Route::post ('/books', [BookController::class, 'store'])->name('books.store');
Route::get ('/books/{id}/edit', [BookController::class, 'edit'])->name('books.edit');
Route::put ('/books/{id}', [BookController::class, 'update'])->name('books.update');
Route::delete ('/books/{id}', [BookController::class, 'destroy'])->name('books.destroy');

Route::get ('/announcements', [AnnouncementController::class, 'index'])->name('announcements.index');
Route::get ('/announcements/create', [AnnouncementController::class, 'create'])->name('announcements.create');
Route::post ('/announcements', [AnnouncementController::class, 'store'])->name('announcements.store');
Route::get ('/announcements/{id}/edit', [AnnouncementController::class, 'edit'])->name('announcements.edit');
Route::put ('/announcements/{id}', [AnnouncementController::class, 'update'])->name('announcements.update');
Route::delete ('/announcements/{id}', [AnnouncementController::class, 'destroy'])->name('announcements.destroy');

Route::get ('/members', [MemberController::class, 'index'])->name('members.index');
Route::get ('/members/create', [MemberController::class, 'create'])->name('members.create');
Route::post ('/members', [MemberController::class, 'store'])->name('members.store');
Route::get ('/members/{id}/edit', [MemberController::class, 'edit'])->name('members.edit');
Route::put ('/members/{id}', [MemberController::class, 'update'])->name('members.update');
Route::delete ('/members/{id}', [MemberController::class, 'destroy'])->name('members.destroy');

Route::get ('/suppliers', [SupplierController::class, 'index'])->name('suppliers.index');
Route::get ('/suppliers/create', [SupplierController::class, 'create'])->name('suppliers.create');
Route::post ('/suppliers', [SupplierController::class, 'store'])->name('suppliers.store');
Route::get ('/suppliers/{id}/edit', [SupplierController::class, 'edit'])->name('suppliers.edit');
Route::put ('/suppliers/{id}', [SupplierController::class, 'update'])->name('suppliers.update');
Route::delete ('/suppliers/{id}', [SupplierController::class, 'destroy'])->name('suppliers.destroy');
