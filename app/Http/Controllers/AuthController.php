<?php
namespace App\Http\Controllers;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Hash,Mail,Log};
class AuthController extends Controller{
 const ADMIN_MAIL='miral.dhankecha127111@marwadiuniversity.ac.in';
 public function login(Request $r){
  if(session('emp')&&!$r->isMethod('post'))return redirect(Employee::home(session('role')));
  if($r->isMethod('post')){$u=Employee::where('emp_id',trim($r->emp_id))->first();
   if($u&&$u->active&&Hash::check($r->password,$u->password)){session(['emp'=>$u->emp_id,'role'=>$u->role,'name'=>$u->name,'station'=>$u->station]);return redirect(Employee::home($u->role));}
   return back()->withErrors(['Invalid Employee ID or password (or the account is inactive).'])->withInput();}
  return view('auth.login');}
 public function forgot(Request $r){
  if($r->isMethod('post')){$r->validate(['emp_id'=>'required|exists:employees,emp_id']);
   $link=\Illuminate\Support\Facades\URL::temporarySignedRoute('reset',now()->addMinutes(15),['emp'=>$r->emp_id]);
   try{Mail::raw("Password reset link (15 min): $link",fn($m)=>$m->to(self::ADMIN_MAIL)->subject('Password Reset'));}catch(\Throwable $e){Log::warning($e->getMessage());}
   return back()->with('ok','Reset link sent to the admin email.');}
  return view('auth.forgot');}
 public function reset(Request $r,string $emp){
  if($r->isMethod('post')){$r->validate(['new'=>['required','confirmed','regex:/^(?=.*[A-Za-z])(?=.*\d)(?=.*[@$!%*#?]).{6,}$/']]);
   Employee::where('emp_id',$emp)->update(['password'=>Hash::make($r->new)]);return redirect('/login')->with('ok','Password changed. Please login.');}
  return view('auth.reset');}
 public function logout(){session()->flush();return redirect('/login');}}
