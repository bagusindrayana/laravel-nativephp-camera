<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class GuestLoginController extends Controller
{
    public function login(Request $request)
    {
        // Cari atau buat user guest
        $guestUser = User::firstOrCreate(
            ['email' => 'guest@example.com'],
            [
                'name' => 'Guest User',
                'password' => bcrypt(Str::random(32)), // Password random yang tidak akan digunakan
                'email_verified_at' => now(),
            ]
        );

        // Login sebagai guest
        Auth::login($guestUser, false); // false = tidak remember

        return redirect()->intended(config('fortify.home', '/dashboard'));
    }
}
