<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;
use Illuminate\Http\Request;

class Authenticate extends Middleware
{
    protected function redirectTo(Request $request): ?string
    {
        // API jangan redirect ke login page → cukup return null
        if (! $request->expectsJson()) {
            return null;
        }

        return null;
    }
}