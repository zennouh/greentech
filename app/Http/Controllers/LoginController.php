<?php

namespace App\Http\Controllers;

use App\Http\Requests\SignupRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;

class LoginController extends Controller
{
    public function loginForm()
    {
        return view("auth.login");
    }

    public function login(Request $request)
    {
        $credentials  = $request->only("email", "password");

        $result = Auth::attempt(
            $credentials,
            $request->filled("remember"),
        );

        if ($result) {
            $request->session()->regenerate();
            return redirect()->intended("/home");
        }

        return back()->withErrors([
            "login" => "One of Credentials is incorrect",
        ]);
    }
    public function signupForm(Request $request)
    {
        return view("auth.signup");
    }
    public function signup(SignupRequest $request)
    {
        $validated = $request->validated();

        $user = User::create($validated);

        $request->session()->regenerate();

        Auth::login($user);

        return redirect()->intended('/home');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return to_route("login.loginForm");
    }


    public function sendResetLinkForm()
    {
        return view("auth.forgetpassword");
    }

    public function sendResetLink(Request $request)
    {
        $request->validate([
            "email" => "required|email|exists:users,email"
        ]);

        $status = Password::sendResetLink( $request->only('email'));



        return $status === Password::RESET_LINK_SENT
            ? back()->with('status', __($status))
            : back()->withErrors(['email' => __($status)]);
    }
}
