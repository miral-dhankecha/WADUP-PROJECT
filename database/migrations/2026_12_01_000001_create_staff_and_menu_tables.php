<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration{
 public function up():void{
  Schema::create('employees',function(Blueprint $t){$t->id();$t->string('emp_id',20)->unique();$t->string('name',60);$t->string('role',12);$t->string('station',12)->nullable();$t->string('phone',15)->nullable();$t->string('password');$t->boolean('active')->default(true);});
  Schema::create('menu_items',function(Blueprint $t){$t->id();$t->string('name',100);$t->string('category',30);$t->string('station',12);$t->text('description');$t->decimal('price',8,2);$t->boolean('available')->default(true);$t->string('emoji',10)->default('🍽️');$t->string('image')->nullable();});
  Schema::create('holidays',function(Blueprint $t){$t->id();$t->string('name',100);$t->date('hdate');});
 }
 public function down():void{foreach(['holidays','menu_items','employees'] as $x)Schema::dropIfExists($x);}};
