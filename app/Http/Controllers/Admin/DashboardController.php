<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\{MenuItem,Customer,ChargeSession,Order,OrderItem,Leave,Attendance,Employee};
class DashboardController extends Controller{public function index(){
 $items=MenuItem::all();$today=Order::whereDate('created_at',today());
 return view('admin.dashboard',['total'=>$items->count(),'avail'=>$items->where('available',true)->count(),'cust'=>Customer::count(),'cs'=>ChargeSession::stats(),
  'ordersToday'=>(clone $today)->count(),'salesToday'=>(float)(clone $today)->whereNotNull('paid_at')->sum('total'),'team'=>Leave::teamToday(),
  'onLeave'=>Leave::with('employee')->where('status','approved')->whereDate('from_date','<=',today())->whereDate('to_date','>=',today())->get(),
  'pending'=>Leave::where('status','pending')->count(),'pendingList'=>Leave::with('employee')->where('status','pending')->orderBy('from_date')->take(5)->get(),'recentOrders'=>Order::with('items')->orderByDesc('id')->take(5)->get(),'checked'=>Attendance::with([])->whereDate('day',today())->pluck('emp_id'),'staff'=>Employee::where('active',1)->get(),
  'popular'=>OrderItem::selectRaw('name,sum(qty) as q')->groupBy('name')->orderByDesc('q')->take(5)->get(),
  'load'=>OrderItem::selectRaw('station,count(*) as c')->whereIn('status',['pending','preparing'])->groupBy('station')->pluck('c','station'),
  'cats'=>$items->groupBy('category')->map->count()]);}}
