<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Employee extends Model{public $timestamps=false;protected $guarded=[];protected $casts=['active'=>'boolean'];
 public function label():string{return match($this->role){'admin'=>'Admin','reception'=>'Reception','chef'=>'Chef · '.(config('celestial.stations')[$this->station]??''),default=>$this->role};}
 public static function home(?string $role):string{return match($role){'admin'=>'/admin','reception'=>'/reception','chef'=>'/kitchen',default=>'/login'};}}
