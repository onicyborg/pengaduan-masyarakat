<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Laravel\Socialite\Facades\Socialite;

class GoogleLoginController extends Controller
{
    /**
     * Redirect the user to the Google authentication page.
     *
     * @return \Illuminate\Http\Response
     */
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    /**
     * Obtain the user information from Google.
     *
     * @return \Illuminate\Http\Response
     */
    public function handleGoogleCallback()
    {
        try {
            $googleUser = Socialite::driver('google')->user();

            $user = User::where('email', $googleUser->email)->first();

            if ($user) {
                Auth::login($user);
            } else {
                $role = Role::where('name', 'user')->first();
                if ($googleUser->email === 'admin@contoh.com') {
                    $role = Role::where('name', 'admin')->first();
                }

                $newUser = User::create([
                    'name' => $googleUser->name,
                    'email' => $googleUser->email,
                    'password' => Hash::make($googleUser->email),
                    'role_id' => $role->id,
                ]);

                Auth::login($newUser);

                $user = $newUser;
            }

            switch ($user->role->name) {
                case 'admin':
                    return redirect()->route('admin.dashboard');
                default:
                    return redirect()->route('home');
            }
        } catch (\Exception $e) {
            return redirect('/login')->withErrors('Something went wrong with Google login. Please try again.');
        }
    }
}
