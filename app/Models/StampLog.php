<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class StampLog extends Model{public $timestamps=false;protected $guarded=[];protected $casts=['stamped_on'=>'date'];}
