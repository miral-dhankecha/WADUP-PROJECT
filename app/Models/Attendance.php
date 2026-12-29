<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Attendance extends Model{public $timestamps=false;protected $guarded=[];protected $casts=['day'=>'date','checked_in_at'=>'datetime'];
 public static function todayFor(string $emp):bool{return static::where('emp_id',$emp)->whereDate('day',today())->exists();}}
