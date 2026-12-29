<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class ChargeSession extends Model{public $timestamps=false;protected $guarded=[];protected $casts=['start_at'=>'datetime','end_at'=>'datetime'];
 public static function stats():array{return ['active'=>static::where('status','charging')->count(),'today'=>(int)static::whereDate('end_at',today())->where('status','paid')->sum('amount'),'unpaid'=>static::where('status','unpaid')->count(),'complaints'=>Complaint::where('status','open')->count()];}}
