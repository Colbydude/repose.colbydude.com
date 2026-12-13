<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureDiscordAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        $discordId = $request->user()->discord_id;
        $adminDiscordIds = config('services.discord.admin_ids', []);

        abort_if(! in_array($discordId, $adminDiscordIds), 403);

        return $next($request);
    }
}
