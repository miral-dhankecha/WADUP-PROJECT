<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
class Customer extends Model{public $timestamps=false;protected $guarded=[];protected $casts=['joined_on'=>'date','last_visit'=>'date'];
 public static function months():int{return (int)floor(max(0,Carbon::parse(config('celestial.program_start'))->diffInMonths(now(),false)));}
 public static function needed():int{$m=self::months();return $m<3?3:($m<6?5:($m<9?7:10));}}
