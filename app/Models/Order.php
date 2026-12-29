<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Order extends Model{protected $guarded=[];protected $casts=['paid_at'=>'datetime'];
 public function items(){return $this->hasMany(OrderItem::class);}
 public function refreshStatus():void{$s=$this->items()->pluck('status');
  $st=$s->every(fn($x)=>$x=='served')?'served':($s->every(fn($x)=>in_array($x,['ready','served']))?'ready':($s->contains(fn($x)=>$x!='pending')?'preparing':'new'));$this->update(['status'=>$st]);}}
