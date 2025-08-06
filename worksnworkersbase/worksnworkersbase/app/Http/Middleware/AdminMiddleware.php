<?php

namespace App\Http\Middleware;

use App\Helpers\AuthorizedUserRolesHelper;
use Closure;
use Illuminate\Support\Facades\Auth;

class AdminMiddleware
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
        $currentUserRole = 'guest';

        if(!Auth::guest()){
            $currentUserRole = Auth::user()->role->slug;

            $authorizedUserRoles = AuthorizedUserRolesHelper::getAuthorizedUserRoles();

            if(!in_array($currentUserRole, $authorizedUserRoles)){
                abort('403');
            }
        }else{
            return redirect()->guest('admin/login');
        }

        return $next($request);
    }
}
