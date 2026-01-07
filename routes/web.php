<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SensorsController;
use App\Http\Controllers\SensorController;
use App\Models\Sensors;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get("/register", [AuthController::class, "showRegisterForm"])->name(
    "register",
);
Route::post("/register", [AuthController::class, "register"]);
Route::get("/login", [AuthController::class, "showLoginForm"])->name("login");
Route::post("/login", [AuthController::class, "login"]);
Route::post("/logout", [AuthController::class, "logout"])->name("logout");

Route::middleware("auth")->group(function () {
    Route::get("/dashboard", [AuthController::class, "dashboard"])->name(
        "dashboard",
    );

    Route::get("/profile", [ProfileController::class, "show"])->name(
        "profile.show",
    );
    Route::put("/profile", [ProfileController::class, "update"])->name(
        "profile.update",
    );
    Route::put("/profile/password", [
        ProfileController::class,
        "updatePassword",
    ])->name("profile.password");
});

Route::middleware(["auth", "admin"])->group(function () {
    Route::resource("sensors", SensorController::class);
    Route::delete("sensors", [
        \App\Http\Controllers\SensorController::class,
        "destroyAll",
    ])->name("sensors.destroyAll");
});

Route::get("/", function () {
    return view("welcome");
});
