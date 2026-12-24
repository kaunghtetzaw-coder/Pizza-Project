<?php

use App\Http\Controllers\CartController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\RatingController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\UserProfileController;
use Illuminate\Support\Facades\Route;

Route::group(["middleware" => "roleCheckMiddleware"], function () {
    Route::get('/', [UserController::class, 'userHome'])->name('user#home');

    Route::get('/menu', [UserController::class, 'userMenu'])->name('user#menu');

    Route::group(["prefix" => "user", "middleware" => "userMiddleware"], function () {

        Route::get('/contactPage', [ContactController::class, 'contactPage'])->name('user#contactPage');

        Route::post('/contact', [ContactController::class, 'contact'])->name('user#contact');

        Route::get("/detail/{product}", [UserController::class, "productDetail"])->name("user#productDetail");

        Route::post('rating', [RatingController::class, 'rating'])->name('user#rating');

        Route::post('addCart', [CartController::class, 'addCart'])->name('user#addCart');

        Route::group(["prefix" => "cart"], function () {

            Route::get("/list", [CartController::class, "list"])->name("user#cartList");

            Route::post("/checkOut", [CartController::class, "checkOut"])->name("user#checkOut");

            Route::post('/cart/updateQuantity', [CartController::class, 'updateQuantity'])->name('user#updateCartQuantity');

            Route::delete("/delete/{id}", [CartController::class, "delete"])->name('user#cartDelete');

            Route::get("/payment/{order}", [CartController::class, 'payment'])->name('user#payment');

            Route::post("/paymentPost",[CartController::class,"paymentPost"])->name("user#paymentPost");

            Route::get('orderList',[CartController::class,"orderList"])->name('user#orderList');

        });

        Route::group(["prefix" => "profile"], function () {
            Route::get("/edit", [UserProfileController::class, "editUserPage"])->name("profile#editUserPage");

            Route::post("/edit", [UserProfileController::class, "updateUser"])->name("profile#updateUser");

            Route::get("/password", [UserProfileController::class, "passwordPage"])->name("profile#passwordPage");

            Route::post("/password", [UserProfileController::class, "passChange"])->name("profile#passChange");

        });
    });
});
