<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
class StaffController extends Controller{
 public function index(){return view('admin.staff',['rows'=>Employee::orderBy('role')->orderBy('emp_id')->get()]);}
 public function store(Request $r){
  $d=$r->validate(['emp_id'=>'required|max:20|unique:employees,emp_id','name'=>'required|max:60','role'=>'required|in:admin,reception,chef','station'=>'nullable|required_if:role,chef|in:'.implode(',',array_keys(config('celestial.stations'))),'password'=>['required','regex:/^(?=.*[A-Za-z])(?=.*\d)(?=.*[@$!%*#?]).{6,}$/']],['password.regex'=>'Password needs a letter, a number and a special character (@ $ ! % * # ?), min 6.']);
  Employee::create(['emp_id'=>$d['emp_id'],'name'=>$d['name'],'role'=>$d['role'],'station'=>$d['role']=='chef'?$d['station']:null,'password'=>Hash::make($d['password']),'active'=>true]);
  return back()->with('ok','Staff member added.');}
 public function toggle(Employee $employee){if($employee->emp_id==session('emp'))return back()->withErrors(['You cannot deactivate your own account.']);$employee->update(['active'=>!$employee->active]);return back()->with('ok','Status updated.');}}
