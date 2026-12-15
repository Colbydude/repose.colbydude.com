<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Response;

class LoginController extends Controller
{
    /**
     * Redirect the user to the Discord authentication page.
     */
    public function redirectToProvider(): Response
    {
        return Socialite::driver('discord')->redirect();
    }

    /**
     * Obtain the user information from Discord.
     */
    public function handleProviderCallback(): RedirectResponse
    {
        $discordUser = Socialite::driver('discord')->user();

        $user = User::updateOrCreate([
            'discord_id' => $discordUser->getId(),
        ], [
            'username' => $discordUser->getNickname(),
            'email' => $discordUser->getEmail(),
            'discord_id' => $discordUser->getId(),
            'avatar' => $discordUser->getAvatar(),
        ]);

        Auth::login($user);

        return redirect(route('home'));
    }
}
