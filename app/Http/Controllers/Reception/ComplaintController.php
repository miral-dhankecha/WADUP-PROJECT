<?php
namespace App\Http\Controllers\Reception;
use App\Http\Controllers\Controller;
use App\Models\{Complaint,ChargeSession};
use Illuminate\Http\Request;
class ComplaintController extends Controller{
 public function index(){return view('reception.complaints',['rows'=>Complaint::orderByRaw("status='open' desc")->orderByDesc('id')->paginate(6),'recent'=>ChargeSession::orderByDesc('id')->take(30)->get()]);}
 public function store(Request $r){Complaint::create($r->validate(['token'=>'nullable|max:12','name'=>'required|max:80','phone'=>'required|digits:10','device'=>'required|max:120','details'=>'required'])+['logged_by'=>session('emp')]);
  return back()->with('ok','Complaint logged. Please check CCTV with the customer and update the record.');}
 public function update(Request $r,Complaint $complaint){$d=$r->validate(['cctv_notes'=>'nullable|max:1000','status'=>'required|in:open,resolved']);$complaint->update($d+['cctv_checked'=>$r->boolean('cctv_checked')]);return back()->with('ok','Complaint updated.');}}
