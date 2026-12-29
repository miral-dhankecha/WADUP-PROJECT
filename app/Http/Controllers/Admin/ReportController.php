<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\{MenuItem,Customer,StampLog,Order,OrderItem,ChargeSession,Complaint,Employee,Leave};
use Carbon\Carbon;
class ReportController extends Controller{
 public function categories(){$st=config('celestial.stations');$map=\App\Models\Category::pluck('station','name');
  $rows=collect(MenuItem::categories())->map(function($c)use($st,$map){$q=MenuItem::where('category',$c);
   return ['name'=>$c,'station'=>$st[$map[$c]],'total'=>(clone $q)->count(),'avail'=>(clone $q)->where('available',1)->count(),'avg'=>(int)round((clone $q)->avg('price'))];});
  return view('admin.categories',['rows'=>$rows]);}
 public function offers(){$start=Carbon::parse(config('celestial.program_start'));$need=Customer::needed();
  $phases=collect([3,5,7,10])->map(fn($n,$i)=>['n'=>$n,'from'=>$start->copy()->addMonths($i*3),'to'=>$i==3?null:$start->copy()->addMonths($i*3+3)->subDay(),'now'=>$n==$need]);
  return view('admin.offers',['phases'=>$phases,'need'=>$need,'ready'=>Customer::where('stamps','>=',$need)->get(),'stamps7'=>StampLog::whereDate('stamped_on','>=',today()->subDays(6))->count(),'cust'=>Customer::count(),'redeemed'=>(int)Customer::sum('redeemed'),'rate'=>config('celestial.rate')]);}
 public function reports(){
  $days=collect(range(6,0))->map(function($i){$d=today()->subDays($i);
   return ['d'=>$d,'orders'=>Order::whereDate('created_at',$d)->count(),'sales'=>(float)Order::whereDate('created_at',$d)->whereNotNull('paid_at')->sum('total'),
    'charge'=>(int)ChargeSession::whereDate('end_at',$d)->where('status','paid')->sum('amount'),'stamps'=>StampLog::whereDate('stamped_on',$d)->count()];});
  return view('admin.reports',['days'=>$days,'max'=>max(1,$days->max('sales')),
   'top'=>OrderItem::selectRaw('name,sum(qty) as q')->groupBy('name')->orderByDesc('q')->take(5)->get(),
   'byStation'=>OrderItem::selectRaw('station,sum(qty*price) as amt')->groupBy('station')->orderByDesc('amt')->get(),
   'pay'=>Order::whereNotNull('paid_at')->selectRaw('paid_via,count(*) as c,sum(total) as s')->groupBy('paid_via')->get(),
   'chargeAll'=>['sessions'=>ChargeSession::count(),'free'=>ChargeSession::whereNotNull('free_reason')->count(),'revenue'=>(int)ChargeSession::where('status','paid')->sum('amount')],
   'complaints'=>['open'=>Complaint::where('status','open')->count(),'resolved'=>Complaint::where('status','resolved')->count()],
   'staff'=>Employee::where('active',1)->orderBy('role')->get()->map(fn($e)=>['e'=>$e]+Leave::monthStats($e->emp_id))]);}}
