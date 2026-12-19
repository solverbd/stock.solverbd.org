<?php

namespace App\Http\Middleware;

use Closure;
use Auth;

class UserStatus
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        if (Auth::user()->status == 1 ) {
            return $next($request);
        }else{
            Auth::guard()->logout();
            $request->session()->flush();
            $request->session()->regenerate();
            return redirect()->guest(route( 'login' ));
        }
        return $next($request);
    }
}
