<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Holiday;
use Illuminate\Http\Request;
class HolidayController extends Controller{
 public function index(){return view('admin.holidays',['rows'=>Holiday::orderBy('hdate')->get()]);}
 public function store(Request $r){Holiday::create($r->validate(['name'=>'required|max:100','hdate'=>'required|date']));return back()->with('ok','Holiday added.');}
 public function destroy(Holiday $holiday){$holiday->delete();return back();}}
