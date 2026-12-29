<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Holiday extends Model{public $timestamps=false;protected $guarded=[];protected $casts=['hdate'=>'date'];
 public static function status():string{if(now()->dayOfWeekIso==2)return 'Closed today (Tuesday)';$h=static::whereDate('hdate',today())->first();return $h?'Closed today ('.$h->name.')':'Open today · 9:00 AM – 12:00 AM';}
 public static function isClosed($d):bool{$d=\Carbon\Carbon::parse($d);return $d->dayOfWeekIso==2||static::whereDate('hdate',$d)->exists();}}
