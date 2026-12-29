<?php
namespace App\Http\Controllers\Reception;
use App\Http\Controllers\Controller;
use App\Models\{ChargeSession,Customer};
use Illuminate\Http\Request;
class ChargingController extends Controller{
 public function index(){return view('reception.charging',['rate'=>config('celestial.rate'),'active'=>ChargeSession::where('status','charging')->orderBy('start_at')->get(),'done'=>ChargeSession::where('status','!=','charging')->orderByDesc('id')->paginate(8)]);}
 public function start(Request $r){
  $d=$r->validate(['name'=>'required|max:80','phone'=>'required|digits:10','device'=>'required|max:120','item'=>'required|in:Charger,Power bank','table_no'=>'nullable|max:10']);$free=null;
  if(!ChargeSession::where('phone',$d['phone'])->exists())$free='First visit';
  elseif($r->boolean('use_reward')){$c=Customer::where('phone',$d['phone'])->first();
   if(!$c||$c->stamps<Customer::needed())return back()->withErrors(['No completed stamp card found for this phone number.'])->withInput();
   $c->update(['stamps'=>0,'redeemed'=>$c->redeemed+1]);$free='Stamp reward';}
  $s=ChargeSession::create($d+['start_at'=>now(),'status'=>'charging','free_reason'=>$free,'handed_by'=>session('emp')]);$s->update(['token'=>'CD-'.str_pad($s->id,4,'0',STR_PAD_LEFT)]);
  return back()->with('ok',"Token {$s->token} issued to {$s->name}".($free?" — FREE ($free)":' — ₹'.config('celestial.rate').'/hour'));}
 public function finish(ChargeSession $charge){
  if($charge->status!='charging')return back();$h=max(1,(int)ceil($charge->start_at->diffInMinutes(now())/60));$amt=$charge->free_reason?0:$h*config('celestial.rate');
  $charge->update(['end_at'=>now(),'amount'=>$amt,'status'=>$amt?'unpaid':'paid','paid_via'=>$amt?null:'Free']);
  return back()->with('ok',$amt?"Collect ₹$amt ($h hour) from {$charge->name} — token {$charge->token}":"Returned. No charge ({$charge->free_reason}).");}
 public function pay(Request $r,ChargeSession $charge){$r->validate(['via'=>'required|in:Cash,UPI']);$charge->update(['status'=>'paid','paid_via'=>$r->via]);return back()->with('ok','Payment recorded.');}}
