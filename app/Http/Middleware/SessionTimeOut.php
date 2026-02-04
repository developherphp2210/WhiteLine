<?php

namespace App\Http\Middleware;

use App\MyClass\MyLog;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class SessionTimeOut
{
    

    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
            
        if (now()->diffInMinutes(session('lastActivityTime')) >= (config('session.lifetime') - 1) ) {
            
            session()->forget('lastActivityTime');
            Auth::logout(); 
            $request->session()->invalidate(); 
            $request->session()->regenerateToken();
            return redirect('/accedi')->withErrors(['errors' => 'La tua sessione è scaduta!! Effettua di nuovo il Login']);           
       }       
        return $next($request);
    }
}
