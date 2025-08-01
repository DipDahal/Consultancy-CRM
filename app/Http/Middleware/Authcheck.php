<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\User;

class Authcheck
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)

    {
        if(session()->has('LoggedIn') && session()->has('agency') && session()->has('session_id')){

            $user = User::where('userName', '=', session('LoggedIn'))->where('agencyId', '=', session('agency'))->first();
            if($user->session_id != session('session_id')){
                return redirect('Agency/'.session('agency').'/login')->with('fail','Another user is Logged In.');
            }
        }
        if(!session()->has('LoggedIn') && ($request->path() !='Agency/register' && $request->path() !='Agency/{id}/login'  && $request->path() !='Agency/login' && $request->path() !='verifyToken/{token}/{id}'  && $request->path() !='Agency/Activation/{id}' && $request->path() !='/Agency/{id}/Forgot')){
            return redirect('Agency/login')->with('status','You must be logged in');
        }

        if(session()->has('LoggedIn') && ($request->path() =='Agency/register' && $request->path() =='Agency/{id}/login'  && $request->path() =='Agency/login' && $request->path() =='verifyToken/{token}/{id}'  && $request->path() =='Agency/Activation/{id}' && $request->path() !='/Agency/{id}/Forgot')){

            return back();
        }

        return $next($request)->header('Cache-Control','no-cache, no-store, max-age=0, must-revalidate')
        ->header('Pragma','no-cache')
        ->header('Expires','Sat 01 Jan 1990 00:00:00 GMT');

    }

}
