<?php
namespace App\Http\Middleware;

use App\Models\Employee;
use Closure;

class ApiToken
{
    public function handle($request, Closure $next)
    {
        $bearer = $request->bearerToken();
        $employee = $bearer ? Employee::where('api_token', $bearer)->first() : null;
        if (! $employee || ! $employee->active || $employee->role !== 'admin') {
            return response()->json(['message' => 'A valid admin API token is required.'], 401);
        }
        $request->attributes->set('api_employee', $employee);
        return $next($request);
    }
}
