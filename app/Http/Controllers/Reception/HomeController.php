<?php
namespace App\Http\Controllers\Reception;
use App\Http\Controllers\Controller;
use App\Models\{Order,ChargeSession,Customer,Leave};
class HomeController extends Controller{public function index(){
 return view('reception.home',['cs'=>ChargeSession::stats(),'open'=>Order::with('items')->where('status','!=','served')->orWhereNull('paid_at')->orderByDesc('id')->take(8)->get(),
  'active'=>ChargeSession::where('status','charging')->orderBy('start_at')->get(),'cust'=>Customer::count(),'team'=>Leave::teamToday()]);}}
