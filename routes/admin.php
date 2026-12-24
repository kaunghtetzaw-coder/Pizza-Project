<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\IngredientController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::group(["prefix" => "admin", "middleware" => "adminMiddleware"], function () {
    Route::get("/dashboard", [AdminDashboardController::class, 'adminDashboard'])->name('admin#dashboard');

    Route::get('/salesReport',[AdminDashboardController::class,'salesReport'])->name('admin#salesReport');

    Route::group(["prefix" => "category"], function () {
        Route::get('list', [CategoryController::class, 'list'])->name('admin#categoryList');

        Route::post('create', [CategoryController::class, 'create'])->name('admin#categoryCreate');

        Route::delete('delete/{id}', [CategoryController::class, 'delete'])->name('admin#categoryDelete');

        Route::get('edit/{id}', [CategoryController::class, 'edit'])->name('admin#categoryEdit');

        Route::post('update/{id}', [CategoryController::class, 'update'])->name('admin#categoryUpadate');

    });

    Route::group(["prefix" => "product"], function () {
        Route::get('list', [ProductController::class, 'list'])->name('admin#productList');

        Route::get('/createPage', [ProductController::class, 'createPage'])->name('admin#createPage');

        Route::get('/getIngredients', [ProductController::class, 'getIngredients'])->name('admin#getIngredients');

        Route::post('/create', [ProductController::class, 'create'])->name('admin#createProduct');

        Route::delete('/delete/{id}', [ProductController::class, 'delete'])->name('admin#productDelete');

        Route::get('edit/{id}', [ProductController::class, 'edit'])->name('admin#productEdit');

        Route::post('update/{id}', [ProductController::class, 'update'])->name('admin#productUpdate');
    });

    Route::group(["prefix" => "ingredient"], function () {
        Route::get('list', [IngredientController::class, 'list'])->name('admin#ingredientList');

        Route::post('create', [IngredientController::class, 'create'])->name('admin#ingredientCreate');

        Route::delete('delete/{id}', [IngredientController::class, 'delete'])->name('admin#ingredientDelete');

        Route::get('edit/{id}', [IngredientController::class, 'edit'])->name('admin#ingredientEdit');

        Route::post('update/{id}', [IngredientController::class, 'update'])->name('admin#ingredientUpdate');
    });

    Route::group(["prefix" => "profile"], function () {
        Route::get("/edit", [ProfileController::class, "editadminPage"])->name("profile#editadminPage");

        Route::post("/edit", [ProfileController::class, "updateadmin"])->name("profile#updateadmin");

        Route::get("/password", [ProfileController::class, "passwordChangePage"])->name("profile#adminpasswordPage");

        Route::post("/password", [ProfileController::class, "passwordChange"])->name("profile#adminpassChange");

    });

    Route::group(["prefix" => "order"], function () {
        Route::get("/list/{state?}", [OrderController::class, "list"])->name("admin#orderList");

        Route::get('/detail/{orderCode}', [OrderController::class, 'detail'])->name('admin#orderDetail');

        Route::get("/reject", [OrderController::class, 'orderReject'])->name("admin#orderReject");

        Route::get("/accept", [OrderController::class, 'orderAccept'])->name("admin#orderAccept");

    });
    Route::group(["middleware" => ["superadminMiddleware"]], function () {

        Route::group(['prefix' => "payment"], function () {
            Route::get("/list", [PaymentController::class, 'list'])->name('payment#list');

            Route::post("/create", [PaymentController::class, 'create'])->name('payment#create');

            Route::delete('/delete/{id}', [PaymentController::class, 'delete'])->name('payment#delete');
        });

        Route::group(['prefix' => "account"], function () {
            Route::get("/createAdmin", [AdminController::class, 'createAdminPage'])->name("account#createAdminPage");

            Route::post("/createAdmin", [AdminController::class, "createAdmin"])->name("account#createAdmin");

            Route::get("{accountType}/List", [AdminController::class, "List"])->name("account#List");

            Route::get("/detail/{id}", [AdminController::class, "detail"])->name("account#detail");

            Route::delete("/delete/{id}", [AdminController::class, "delete"])->name("account#delete");
        });
    });
});
