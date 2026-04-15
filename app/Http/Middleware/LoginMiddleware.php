<?php
namespace App\Http\Middleware;
use Closure;
use Illuminate\Http\Request;
class LoginMiddleware
{
public function handle($request, Closure $next)
{
    if (!session()->has('login')) {
        return redirect('/login');
    }

    return $next($request);
}
}
