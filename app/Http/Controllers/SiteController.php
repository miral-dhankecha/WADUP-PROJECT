<?php
namespace App\Http\Controllers;
use App\Models\{MenuItem,Holiday};
class SiteController extends Controller{public function index(){
 $cats=MenuItem::categories();
 $items=MenuItem::all()->sortBy(fn($i)=>sprintf('%02d',array_search($i->category,$cats)).$i->name)->values();
 return view('site.index',['items'=>$items,'hol'=>Holiday::whereDate('hdate','>=',today())->orderBy('hdate')->take(6)->get()]);}}
