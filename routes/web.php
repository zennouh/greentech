<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\PhotoController;
use App\Http\Controllers\ProductCategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Middleware\MyAuth;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Route;












Route::controller(LoginController::class)
    ->group(
        function () {

            Route::get("/login", "loginForm")
                ->name("login.loginForm");

            Route::post("/login", "login")
                ->name("login.login");

            Route::get("/signup", "signupForm")
                ->name("signup.signupForm");

            Route::post("/signup", "signup")
                ->name("signup.signup");

            Route::post("/logout", "logout")
                ->name("logout.logout");

            Route::get("/forgetpassword", "sendResetLinkForm")
                ->name("forgetpassword");

            Route::post("/forgetpassword", "sendResetLink")
                ->name("forgetpassword.sendResetLink");
        },
    );


Route::get(
    '/reset-password/{token}',
    function ($token) {
        return view(
            'auth.reset-password',
            [
                'token' => $token,
                'email' => request('email'),
            ],
        );
    },
)->name('password.reset');

Route::post(
    '/reset-password',
    function () {
        $status = Password::reset(
            request()->only('email', 'password', 'password_confirmation', 'token'),
            function ($user, $password) {
                $user->password = bcrypt($password);
                $user->save();
            }
        );

        return $status === Password::PASSWORD_RESET
            ? redirect()->route('login.loginForm')->with('status', __($status))
            : back()->withErrors(['email' => __($status)]);
    },
)->name('password.update');



Route::middleware(MyAuth::class)->group(
    function () {

        Route::get(
            "/home",
            [HomeController::class, "home"]
        )->name("home");

        Route::resource("categories", CategoryController::class)
            ->missing(
                function () {
                    return redirect()->route("home"); // just for now
                },
            );

        Route::get('/products/export', [ProductController::class, 'export'])->name('products.export');
        Route::resource("products", ProductController::class)
            ->missing(
                function () {
                    return redirect()->route("home"); // just for now
                },
            );

        Route::resource("categories.products", ProductCategoryController::class);
        Route::resource("users", \App\Http\Controllers\UserController::class);
        Route::resource("roles", \App\Http\Controllers\RoleController::class);
        Route::get('roles/{role}/permissions', [\App\Http\Controllers\RoleController::class, 'showPermissions'])->name('roles.permissions');
        Route::resource("permissions", \App\Http\Controllers\PermissionController::class);
        Route::get('profile', [\App\Http\Controllers\ProfileController::class, 'show'])->name('profile');
    },
);


Route::fallback(
    function () {
        return redirect("/home"); // 
    },
);

