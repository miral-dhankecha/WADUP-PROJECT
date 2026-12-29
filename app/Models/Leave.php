<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
class Leave extends Model{protected $guarded=[];protected $casts=['from_date'=>'date','to_date'=>'date','decided_at'=>'datetime'];
 public function employee(){return $this->belongsTo(Employee::class,'emp_id','emp_id');}
 /** working days = days the restaurant is open (not Tuesday, not a holiday) */
 public static function workingDays($from,$to):array{$out=[];$hol=Holiday::pluck('hdate')->map(fn($d)=>$d->toDateString())->all();
  for($d=Carbon::parse($from)->startOfDay();$d->lte(Carbon::parse($to));$d->addDay()){if($d->dayOfWeekIso!=2&&!in_array($d->toDateString(),$hol))$out[]=$d->toDateString();}return $out;}
 /** max people allowed on leave on one day = 25% of active staff (at least 1) */
 public static function dailyCap():int{return max(1,(int)floor(Employee::where('active',1)->count()*config('celestial.leave_cap')/100));}
 /** first working date in range where the cap is already full, or null */
 public static function fullDate($from,$to,$ignore=null):?string{$cap=self::dailyCap();
  foreach(self::workingDays($from,$to) as $d){$n=static::where('status','approved')->when($ignore,fn($q)=>$q->where('id','!=',$ignore))->whereDate('from_date','<=',$d)->whereDate('to_date','>=',$d)->count();if($n>=$cap)return $d;}return null;}
 public static function teamToday():array{$total=Employee::where('active',1)->count();$off=static::where('status','approved')->whereDate('from_date','<=',today())->whereDate('to_date','>=',today())->count();
  return ['total'=>$total,'off'=>$off,'present'=>$total-$off,'pct'=>$total?round(($total-$off)/$total*100):100,'cap'=>self::dailyCap()];}
 public static function monthStats(string $emp):array{$s=now()->startOfMonth();$e=now()->endOfMonth();$work=count(self::workingDays($s,$e));$used=0;
  foreach(static::where('emp_id',$emp)->where('status','approved')->whereDate('to_date','>=',$s)->whereDate('from_date','<=',$e)->get() as $l){$used+=count(self::workingDays(max($l->from_date,$s),min($l->to_date,$e)));}
  return ['work'=>$work,'used'=>$used,'pct'=>$work?round(($work-$used)/$work*100):100];}
 /** next N days: who is on leave, cap and attendance % (closed days are skipped) */
 public static function planner(int $days=14):array{$cap=self::dailyCap();$total=Employee::where('active',1)->count();$out=[];
  for($i=0;$i<$days;$i++){$d=today()->addDays($i);$closed=Holiday::isClosed($d);
   $names=$closed?[]:static::with('employee')->where('status','approved')->whereDate('from_date','<=',$d)->whereDate('to_date','>=',$d)->get()->map(fn($l)=>$l->employee?->name)->filter()->values()->all();
   $on=count($names);$out[]=['date'=>$d,'closed'=>$closed,'on'=>$on,'cap'=>$cap,'att'=>$total?(int)round(($total-$on)/$total*100):100,'names'=>$names];}
  return $out;}
 public static function pendingCount():int{return static::where('status','pending')->count();}
 /** month grid for the calendar widget (Mon-first). $month = 'YYYY-MM' or null for this month */
 public static function calendar(?string $month=null):array{
  $m=($month&&preg_match('/^\d{4}-(0[1-9]|1[0-2])$/',$month))?Carbon::parse($month.'-01')->startOfDay():today()->copy()->startOfMonth();
  $cap=self::dailyCap();$hol=Holiday::pluck('hdate')->map(fn($d)=>$d->toDateString())->all();
  $leaves=static::with('employee')->where('status','approved')->whereDate('from_date','<=',$m->copy()->endOfMonth())->whereDate('to_date','>=',$m)->get();
  $cells=[];for($i=1;$i<$m->dayOfWeekIso;$i++)$cells[]=null;
  for($d=1;$d<=$m->daysInMonth;$d++){$date=$m->copy()->day($d);$closed=$date->dayOfWeekIso==2||in_array($date->toDateString(),$hol);
   $names=$closed?[]:$leaves->filter(fn($l)=>$l->from_date->lte($date)&&$l->to_date->gte($date))->map(fn($l)=>$l->employee?->name)->filter()->values()->all();
   $cells[]=['d'=>$d,'closed'=>$closed,'on'=>count($names),'names'=>$names,'today'=>$date->isToday(),'full'=>!$closed&&count($names)>=$cap];}
  return ['month'=>$m,'cells'=>$cells,'cap'=>$cap];}}
