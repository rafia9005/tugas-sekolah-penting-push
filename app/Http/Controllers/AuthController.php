<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    /**
     * Show the registration form.
     */
    public function showRegisterForm()
    {
        if (Auth::check()) {
            return redirect()->route("dashboard");
        }
        return view("auth.register");
    }

    /**
     * Handle user registration.
     */
    public function register(Request $request)
    {
        $request->validate([
            "name" => "required|string|max:255",
            "email" => "required|string|email|max:255|unique:users",
            "password" => "required|string|min:8|confirmed",
        ]);

        $user = User::create([
            "name" => $request->name,
            "email" => $request->email,
            "password" => Hash::make($request->password),
            "role" => "user", // Default role
        ]);

        Auth::login($user);

        return redirect()
            ->route("dashboard")
            ->with(
                "success",
                "Registration successful! Welcome " . $user->name,
            );
    }

    /**
     * Show the login form.
     */
    public function showLoginForm()
    {
        if (Auth::check()) {
            return redirect()->route("dashboard");
        }
        return view("auth.login");
    }

    /**
     * Handle user login.
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            "email" => "required|email",
            "password" => "required",
        ]);

        if (Auth::attempt($credentials, $request->filled("remember"))) {
            $request->session()->regenerate();

            return redirect()
                ->intended(route("dashboard"))
                ->with("success", "Welcome back, " . Auth::user()->name . "!");
        }

        throw ValidationException::withMessages([
            "email" => "The provided credentials do not match our records.",
        ]);
    }

    /**
     * Handle user logout.
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route("login")
            ->with("success", "You have been logged out successfully.");
    }

    /**
     * Show the dashboard (only for authenticated users).
     */
    public function dashboard()
    {
        return view("auth.dashboard");
    }
}
