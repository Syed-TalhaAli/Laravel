<?php

use App\Http\Controllers\CategoryController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\UsersController;


Route::prefix("dashboard")->group(function () {

    Route::get("/", function () {
        return view("admin.layout.masterLayout");
    });

    Route::prefix("products")->group(function () {
        Route::resource("products", ProductController::class);
    });

    Route::prefix("categories")->group(function () {
        Route::resource("categories", CategoryController::class);
    });


    Route::prefix("users")->group(function () {
        Route::get("/create", function () {
            return view("admin.users.create");
        })->name("users.create");
        Route::get("/all/users", [UsersController::class, "index"])->name("users.index");
        Route::delete("/deleteUser/{id}", [UsersController::class, "deleteUser"])->name("users.delete");
    });

    Route::prefix("orders")->group(function () {
        Route::get("/all/orders", function () {
            return view("admin.orders.orders");
        })->name("order.index");

        Route::get("/view", function () {
            return view("admin.orders.view");
        })->name("orders.view");
    });

    Route::prefix("reports")->group(function () {
        Route::get("/all/reports", function () {
            return view("admin.reports.reports");
        })->name("reports.index");
    });

    Route::prefix("settings")->group(function () {
        Route::get("/general/settings", function () {
            return view("admin.settings.general-settings");
        })->name("settings.general");
        Route::get("/banner/settings", function () {
            return view("admin.settings.banner-settings");
        })->name("settings.banner");
    });
});
