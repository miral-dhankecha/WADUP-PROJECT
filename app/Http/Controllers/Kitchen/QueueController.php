<?php
namespace App\Http\Controllers\Kitchen;
use App\Http\Controllers\Controller;
use App\Models\OrderItem;
use Illuminate\Http\Request;
class QueueController extends Controller{
 private function station(Request $r):string{$st=array_keys(config('celestial.stations'));return session('role')=='chef'?session('station'):(in_array($r->station,$st)?$r->station:$st[0]);}
 public function index(Request $r){$s=$this->station($r);
  $items=OrderItem::with('order')->where('station',$s)->whereIn('status',['pending','preparing','ready'])->orderBy('id')->get();
  return view('kitchen.queue',['station'=>$s,'name'=>config('celestial.stations')[$s],'pending'=>$items->where('status','pending'),'preparing'=>$items->where('status','preparing'),'ready'=>$items->where('status','ready'),
   'doneToday'=>OrderItem::where('station',$s)->where('status','served')->whereDate('ready_at',today())->count()]);}
 public function update(Request $r,OrderItem $item,string $action){
  if(session('role')=='chef'&&$item->station!=session('station'))return back()->withErrors(['This dish belongs to another kitchen station.']);
  if($action=='start'&&$item->status=='pending')$item->update(['status'=>'preparing','started_at'=>now()]);
  elseif($action=='ready'&&in_array($item->status,['pending','preparing']))$item->update(['status'=>'ready','ready_at'=>now()]);
  $item->order->refreshStatus();return back();}}
