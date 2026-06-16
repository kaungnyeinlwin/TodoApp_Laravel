<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

use App\Models\User;

class AuthController extends Controller
{
    public function register(Request $request){
        $userData = $request->validate([
            'name' => ['required','min:5', 'max:20'],
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'min:8'],
        ]);

        // 1. Capture the created User instance into a variable
        $user = User::create([
            'name' => $userData['name'],
            'email' => $userData['email'],
            'email_verified_at' => now(),
            'password' => Hash::make($userData['password']),
        ]);

        // 2. Pass the Model instance instead of the raw array
        Auth::login($user);

        $request->session()->regenerate();

        return redirect()->route('home');
    }

    public function login(Request $request){
        $userData = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        // This works perfectly because attempt() handles raw validation arrays!
        if (Auth::attempt($userData)) {
            $request->session()->regenerate();
            return redirect()->route('home');
        }

        return redirect()->route('login')->with('error', 'Invalid credentials');
    }

    public function logout(Request $request){
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}