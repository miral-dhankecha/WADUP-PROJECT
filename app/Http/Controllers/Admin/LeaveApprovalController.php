<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Leave;
class LeaveApprovalController extends Controller{
 public function index(){return view('admin.leaves',['pending'=>Leave::with('employee')->where('status','pending')->orderBy('from_date')->get(),'history'=>Leave::with('employee')->where('status','!=','pending')->orderByDesc('id')->paginate(8),'team'=>Leave::teamToday(),'planner'=>Leave::planner(),'cal'=>Leave::calendar(request('m'))]);}
 public function approve(Leave $leave){
  if($leave->status!='pending')return back();
  if($d=Leave::fullDate($leave->from_date,$leave->to_date,$leave->id))return back()->withErrors(['Cannot approve: on '.\Carbon\Carbon::parse($d)->format('d M Y').' the limit of '.Leave::dailyCap().' people on leave (25% of staff) is already full. 75% attendance is compulsory.']);
  $leave->update(['status'=>'approved','decided_by'=>session('emp'),'decided_at'=>now()]);return back()->with('ok','Leave approved.');}
 public function reject(Leave $leave){if($leave->status=='pending')$leave->update(['status'=>'rejected','decided_by'=>session('emp'),'decided_at'=>now()]);return back()->with('ok','Leave rejected.');}}
