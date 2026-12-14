<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use Illuminate\Support\Facades\Route;

Route::middleware("guest")->group(function(){
//show login & register form
Route::get("/",[AuthController::class,"register_form"])->name("show_register_form");
Route::get("/login",[AuthController::class,"login_form"])->name("show_login_form");

//register a user route
Route::post("/register",[AuthController::class,"register"])->name("register_user");
Route::post("/login",[AuthController::class,"login"])->name("login");

});

use App\Http\Controllers\DashboardController;
use Illuminate\Routing\RouteRegistrar;

Route::middleware('auth')->group(function () {

  Route::get("/dashboard",[DashboardController::class,"index"])->name("dashboard.index");


      // logout 
    Route::get("/logout", [AuthController::class, "logout"])->name("auth.logout");


//categories
Route::get("/categories",[CategoryController::class,"index"])->name("categories.index");
Route::get("categories/create",[CategoryController::class,"create"])->name("categories.create");
Route::post("/categories/store",[CategoryController::class,"store"])->name("categories.store");


//delete categories
Route::delete("/categories/destroy{id}",[CategoryController::class,"destroy"])->name("categories.destroy");

    
});