<?php

use App\Http\Controllers\ListingController;
use App\Http\Controllers\usercontroller;
use App\Http\Controllers\UserController as ControllersUserController;
use Illuminate\Support\Facades\Route;
use App\Models\Listing;

                // All Listings..
Route::get('/', [ListingController::class, 'index']);


                // Show create form..
Route::get('/listings/create',[ListingController::class,'create'])->middleware('auth');


                // Store Listing Data
Route::post('/listings', [ListingController::class,'store'])->middleware('auth'); 


                // Show Edit Form
Route::get('listings/{listing}/edit',
[ListingController::class, 'edit'])->middleware('auth');


                // Updating Listing
Route::put('/listings/{listing}',[ListingController::class,'update'])->middleware('auth');


                // Deleting Listing
Route::delete('/listings/{listing}',[ListingController::class,'destroy'])->middleware('auth');


             // Manage Listing
Route::get('/listings/manage', [ListingController::class, 'manage']);      // Manage Listing


                // Single Listing..
Route::get('/listings/{listing}', [ListingController::class,'show']);


                // Show Register/Create Form
Route::get('/register',[UserController::class,'create'])->middleware('guest');                 // Middleware


                // Create New User
Route::post('/users', [usercontroller::class,'store']);


              // Log User Out
Route::post('/logout', [usercontroller::class,'logout'])->middleware('auth');


             // Show Login Form
Route::get('/login',[usercontroller::class,'login'])->name('login')->middleware('guest');        // Middleware


             // Log in User
Route::post('/users/authenticate',[usercontroller::class,'authenticate']); 