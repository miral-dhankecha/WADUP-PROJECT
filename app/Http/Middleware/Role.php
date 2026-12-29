<?php
namespace App\Http\Middleware;
use Closure;
use App\Models\Employee;
class Role{public function handle($request,Closure $next,string ...$roles){
 if(!session('emp'))return redirect('/login');
 if($roles&&!in_array(session('role'),$roles))return redirect(Employee::home(session('role')))->withErrors(['You do not have access to that page.']);
 return $next($request);}}
