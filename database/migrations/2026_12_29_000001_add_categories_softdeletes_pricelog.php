<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\{Schema,DB};
return new class extends Migration{public function up():void{
 Schema::create('categories',function($t){$t->id();$t->string('name',30)->unique();$t->string('station',12);});
 foreach(config('celestial.category_station') as $n=>$s)DB::table('categories')->insert(['name'=>$n,'station'=>$s]);
 Schema::table('menu_items',function($t){$t->foreignId('category_id')->nullable()->constrained();$t->softDeletes();});
 foreach(DB::table('categories')->get() as $c)DB::table('menu_items')->where('category',$c->name)->update(['category_id'=>$c->id]);
 Schema::create('price_logs',function($t){$t->id();$t->string('item',100);$t->decimal('old_price',8,2);$t->decimal('new_price',8,2);$t->string('emp_id',20)->nullable();$t->timestamp('changed_at');});
}};
