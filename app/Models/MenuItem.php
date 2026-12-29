<?php
namespace App\Models;
use Illuminate\Database\Eloquent\{Model,SoftDeletes};
use Illuminate\Support\Facades\DB;
class MenuItem extends Model{use SoftDeletes;public $timestamps=false;protected $guarded=[];protected $casts=['available'=>'boolean','price'=>'float'];
 protected static function booted():void{
  static::saving(function($m){$c=Category::where('name',$m->category)->first();$m->category_id=$c?->id;$m->station=$c?->station??'snacks';});
  static::updating(function($m){if($m->isDirty('price'))DB::table('price_logs')->insert(['item'=>$m->name,'old_price'=>$m->getOriginal('price'),'new_price'=>$m->price,'emp_id'=>session('emp'),'changed_at'=>now()]);});}
 public static function categories():array{return Category::orderBy('id')->pluck('name')->all();}}
