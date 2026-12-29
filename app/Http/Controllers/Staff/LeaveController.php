<?php
namespace App\Http\Controllers\Staff;
use App\Http\Controllers\Controller;
use App\Models\{Leave,Attendance};
use Illuminate\Http\Request;
class LeaveController extends Controller{
 public function index(){$me=session('emp');return view('staff.leave',['planner'=>Leave::planner(),'cal'=>Leave::calendar(request('m')),'rows'=>Leave::where('emp_id',$me)->orderByDesc('id')->paginate(6),'stats'=>Leave::monthStats($me),'team'=>Leave::teamToday(),
  'upcoming'=>Leave::with('employee')->where('status','approved')->whereDate('to_date','>=',today())->orderBy('from_date')->take(10)->get()]);}
 public function store(Request $r){
  $d=$r->validate(['from_date'=>'required|date|after_or_equal:today','to_date'=>'required|date|after_or_equal:from_date','type'=>'required|in:Casual,Sick,Emergency','reason'=>'required|max:300']);
  $days=count(Leave::workingDays($d['from_date'],$d['to_date']));
  if(!$days)return back()->withErrors(['Those dates are already closed days (Tuesday / holiday) — no leave needed.'])->withInput();
  if(Leave::where('emp_id',session('emp'))->whereIn('status',['pending','approved'])->whereDate('from_date','<=',$d['to_date'])->whereDate('to_date','>=',$d['from_date'])->exists())return back()->withErrors(['You already have a leave request for these dates.'])->withInput();
  if($x=Leave::fullDate($d['from_date'],$d['to_date']))return back()->withErrors(['On '.\Carbon\Carbon::parse($x)->format('d M Y').' the limit of '.Leave::dailyCap().' people on leave (25% of staff) is already full — please choose other dates. 75% attendance is compulsory.'])->withInput();
  $auto=session('role')=='admin';
  Leave::create($d+['emp_id'=>session('emp'),'days'=>$days,'status'=>$auto?'approved':'pending','decided_by'=>$auto?session('emp'):null,'decided_at'=>$auto?now():null]);
  return back()->with('ok',$auto?'Leave recorded (admin leave is auto-approved within the 25% limit).':'Leave request sent to admin for approval.');}
 public function cancel(Leave $leave){if($leave->emp_id==session('emp')&&$leave->status=='pending')$leave->delete();return back()->with('ok','Request cancelled.');}
 public function checkin(){Attendance::firstOrCreate(['emp_id'=>session('emp'),'day'=>today()->toDateString()],['checked_in_at'=>now()]);return back()->with('ok','Checked in for today. Have a great shift!');}}
