<?php
namespace App\Http\Controllers\Reception;
use App\Http\Controllers\Controller;
use App\Models\Customer;
use Illuminate\Http\Request;
class LoyaltyController extends Controller{
 public function index(Request $r){$s=$r->q;return view('reception.loyalty',['need'=>Customer::needed(),'rows'=>Customer::when($s,fn($q)=>$q->where('name','like',"%$s%")->orWhere('phone','like',"%$s%"))->orderByDesc('id')->paginate(10)->withQueryString()]);}
 public function store(Request $r){$c=Customer::create($r->validate(['name'=>'required|max:80','phone'=>'required|digits:10|unique:customers,phone'],['phone.unique'=>'This phone number is already registered.'])+['joined_on'=>today()]);return back()->with('ok','Card created — print it from the list and hand it to the customer.');}
 public function stamp(Customer $customer){
  if($customer->last_visit&&$customer->last_visit->isToday())return back()->withErrors(['Stamp already given today.']);
  if($customer->stamps>=Customer::needed())return back()->withErrors(['Reward ready — redeem it first.']);
  $customer->update(['stamps'=>$customer->stamps+1,'last_visit'=>today()]);\App\Models\StampLog::create(['customer_id'=>$customer->id,'stamped_on'=>today()]);return back()->with('ok','Stamp added — also stamp the customer\'s paper card.');}
 public function redeem(Customer $customer){if($customer->stamps<Customer::needed())return back()->withErrors(['Not enough stamps yet.']);$customer->update(['stamps'=>0,'redeemed'=>$customer->redeemed+1]);return back()->with('ok','Reward redeemed! Give 1 free plate + free charging today.');}
 public function card(Customer $customer){return view('reception.card',['c'=>$customer,'need'=>Customer::needed()]);}
 public function destroy(Customer $customer){$customer->delete();return back();}}
