<?php
namespace App\Http\Middleware;
use App\Enums\UserRole;
use Closure;
use Illuminate\Http\Request;
class EnsureRole
{
    public function handle(Request $request,Closure $next,string ...$roles)
    {
        abort_unless($request->user() && in_array($request->user()->role->value,$roles,true),
        403,'Insufficient permissions');
        
        return $next($request);
    }
}
