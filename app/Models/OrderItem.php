<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class OrderItem extends Model{public $timestamps=false;protected $guarded=[];protected $casts=['started_at'=>'datetime','ready_at'=>'datetime'];
 public function order(){return $this->belongsTo(Order::class);}}
