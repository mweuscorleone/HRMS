<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Carbon\Carbon;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {   $user = $request->user();
        $expire = Carbon::parse($user->expire_date_time)->isPast();

        if(!in_array($user->role->name, $roles)){
            return response()->json([
                'status'  => false,
                'message' => 'You don\'t have access, please contact system admin'
            ], 403);
        }

        if($expire){
            return response()->json([
                'message' => 'Account  expired, please contact system admin'
            ], 401);
        }
        return $next($request);
    }
}
