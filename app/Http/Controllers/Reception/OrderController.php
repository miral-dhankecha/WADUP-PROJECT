<?php
namespace App\Http\Controllers\Reception;
use App\Http\Controllers\Controller;
use App\Models\{MenuItem,Order,OrderItem};
use Illuminate\Http\Request;
class OrderController extends Controller{
 public function pos(){return view('reception.pos',['items'=>MenuItem::where('available',true)->orderBy('category')->orderBy('name')->get(),'tax'=>config('celestial.tax')]);}
 public function store(Request $r){
  $d=$r->validate(['table_no'=>'required|max:10','qty'=>'required|array','qty.*'=>'integer|min:0|max:50']);
  $q=array_filter($d['qty']);$list=MenuItem::where('available',true)->findMany(array_keys($q));
  if($list->isEmpty())return back()->withErrors(['Add at least one item.'])->withInput();
  $sub=round($list->sum(fn($i)=>$i->price*$q[$i->id]),2);$tax=round($sub*config('celestial.tax')/100,2);
  $o=Order::create(['table_no'=>$d['table_no'],'subtotal'=>$sub,'tax'=>$tax,'total'=>$sub+$tax,'created_by'=>session('emp')]);
  foreach($list as $i)$o->items()->create(['menu_item_id'=>$i->id,'name'=>$i->name,'station'=>$i->station,'qty'=>$q[$i->id],'price'=>$i->price]);
  return redirect('reception/orders')->with('ok',"Order #{$o->id} sent to the kitchen stations — table {$o->table_no}.");}
 public function index(){return view('reception.orders',['orders'=>Order::with('items')->orderByDesc('id')->paginate(9)]);}
 public function serve(Order $order){$order->items()->where('status','ready')->update(['status'=>'served']);$order->refreshStatus();return back()->with('ok',"Order #{$order->id} marked served.");}
 public function pay(Request $r,Order $order){$r->validate(['via'=>'required|in:Cash,Card,UPI']);$order->update(['paid_via'=>$r->via,'paid_at'=>now()]);return back()->with('ok',"Order #{$order->id} paid via {$r->via}.");}}
