<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;

class SSOController extends Controller
{
    public function redirectToProvider()
    {
        if (request()->expectsJson()) {
            return response()->json([
                'redirect' => Socialite::driver('keycloak')->stateless()->redirect()->getTargetUrl(),
            ]);
        }
        return Socialite::driver('keycloak')->redirect();
    }

    public function handleProviderCallback()
    {
        $user = Socialite::driver('keycloak')->user();

        $user->token;
        // You can use the user information to log in or register the user in your application
        // For example:
        $authUser = User::firstOrCreate([
            'email' => $user->getEmail(),
        ], [
            'name' => $user->getName(),
            'password' => bcrypt(uniqid()),
            // other fields...
        ]);

        Auth::login($authUser, true);

        return redirect()->route('dashboard');
    }
}
