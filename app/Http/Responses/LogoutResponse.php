<?php

namespace App\Http\Responses;

use Inertia\Inertia;
use Laravel\Fortify\Fortify;
use Laravel\Fortify\Http\Responses\LogoutResponse as FortifyLogoutResponse;

class LogoutResponse extends FortifyLogoutResponse
{
    public function toResponse($request)
    {
        if ($request->header('X-Inertia')) {
            return Inertia::location(Fortify::redirects('logout', '/'));
        }

        return parent::toResponse($request);
    }
}
